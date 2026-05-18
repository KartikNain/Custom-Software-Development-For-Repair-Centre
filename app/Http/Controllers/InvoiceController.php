<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoices;
use App\Models\CustomerItemsList;
use Carbon\Carbon;



use XeroAPI\XeroPHP\Api\AccountingApi;
use XeroAPI\XeroPHP\Models\Accounting\Invoice;
use XeroAPI\XeroPHP\Models\Accounting\LineItem;
use XeroAPI\XeroPHP\Models\Accounting\Contact;
use XeroAPI\XeroPHP\Configuration;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\DB;
use League\OAuth2\Client\Provider\GenericProvider;



class InvoiceController extends Controller
{
    //
    public function saveInvoice(Request $request)
    {
        $CustomerItemsList = CustomerItemsList::findOrFail($request->itemId);
    
        $request->validate([
            'invoice' => 'required|file|mimes:pdf',
            'client_name' => 'required|string'
        ]);
    
        // Save PDF
        $file = $request->file('invoice');
        $filename = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('invoices'), $filename);
    
        $CustomerItemsList->update([
            'client_name' => $request->client_name,
            'invoice' => 'invoices/'.$filename,
            'invoice_status' => 'generated'
        ]);
        
        
    
        // SYNC TO XERO (IMPORTANT)
        $xeroInvoiceId = $this->syncInvoiceToXero($CustomerItemsList);
    
        return response()->json([
            'success' => true,
            'message' => 'Invoice synced to Xero (Draft)',
            'xero_invoice_id' => $xeroInvoiceId
        ]);
    }



    public function getInvoices()
    {
        $query = CustomerItemsList::query();
    
        $from = request('from_date') ? Carbon::parse(request('from_date'))->startOfDay() : null;
        $to = request('to_date') ? Carbon::parse(request('to_date'))->endOfDay() : null;
    
        if ($from && $to) {
            $query->whereBetween('updated_at', [$from, $to]);
        } elseif ($from) {
            $query->where('updated_at', '>=', $from);
        } elseif ($to) {
            $query->where('updated_at', '<=', $to);
        }
    
        $data = $query
        ->whereNotNull('invoice')
        ->orderBy('updated_at', 'desc')
        ->paginate(2)
        ->withQueryString();
    
        if (request()->ajax()) {
            return view('pages.invoices', compact('data'));
        }
    
        return view('layout.app', [
            'content' => view('pages.invoices', compact('data'))
        ]);
    }
    
    
    // delete Invoice 
    
    public function deleteInvoices(Request $request)
    {
        $ids = $request->ids;

        if (!$ids || !is_array($ids)) {
            return response()->json(['success' => false]);
        }
    
        $items = CustomerItemsList::whereIn('id', $ids)->get();
    
        foreach ($items as $item) {
    
            // Delete PDF file
            if ($item->invoice && file_exists(public_path($item->invoice))) {
                unlink(public_path($item->invoice));
            }
    
            // Clear invoice-related fields
            $item->update([
                'invoice' => null,
                'invoice_status' => null, // or 'pending'
            ]);
        }
    
        return response()->json([
            'success' => true,
            'message' => 'Invoices deleted successfully'
        ]);
    }
    

    private function syncInvoiceToXero($customer)
    {
        $accessToken = $this->refreshXeroTokenIfNeeded();
    
        $tokenData = DB::table('xero_tokens')->first();
        
        $config = \XeroAPI\XeroPHP\Configuration::getDefaultConfiguration()
            ->setAccessToken($accessToken);
    
        $apiInstance = new \XeroAPI\XeroPHP\Api\AccountingApi(
            new \GuzzleHttp\Client(),
            $config
        );
    
        // CONTACT
        $contact = new \XeroAPI\XeroPHP\Models\Accounting\Contact([
            'name' => $customer->client_name ?: '',
            'email_address' => $customer->client_email ?? null
        ]);
    
        // ITEMS DATA
        $itemsData = is_array($customer->itemsData)
            ? $customer->itemsData
            : json_decode($customer->itemsData, true);
    
        $lineItems = [];
    
        foreach ($itemsData as $row) {
                
            if (
                empty($row['description']) ||
                strtoupper(trim($row['description'])) === 'DESCRIPTION'
            ) {
                continue;
            }
    
            $quantity = isset($row['quantity']) && is_numeric($row['quantity'])
                ? (int)$row['quantity']
                : 1;
    
            // price 0 if missing
            $price = !empty($row['price'])
                ? (float) str_replace(['£', ','], '', $row['price'])
                : 0.00;
    
            $lineItems[] = new \XeroAPI\XeroPHP\Models\Accounting\LineItem([
                // remove item_code completely
                'item_code'   => $row['code'], 
                'description' => $row['description'],
                'quantity'    => $quantity,
                'unit_amount' => $price,
                'account_code'=> '200' // make sure this exists in Xero
            ]);
        }
    
        if (empty($lineItems)) {
            throw new \Exception('No valid invoice items found for Xero');
        }
    
        // INVOICE
        $invoice = new \XeroAPI\XeroPHP\Models\Accounting\Invoice([
            'type'         => 'ACCREC',
            'contact'      => $contact,
            'line_items'   => $lineItems,
            'status'       => 'DRAFT',
            'date'         => now()->toDateString(),
            'due_date'     => now()->addDays(7)->toDateString(),
            'currency_code'=> 'GBP',
            'reference'    =>  $customer->purchase_order_number
        ]);
    
        try {
            $result = $apiInstance->createInvoices(
                $tokenData->tenant_id,
                new \XeroAPI\XeroPHP\Models\Accounting\Invoices([
                    'invoices' => [$invoice]
                ])
            );
    
            return $result->getInvoices()[0]->getInvoiceId();
    
        } catch (\XeroAPI\XeroPHP\ApiException $e) {
            dd(json_decode($e->getResponseBody(), true));
        }
    }



    private function refreshXeroTokenIfNeeded()
    {
        $tokenData = DB::table('xero_tokens')->first();
    
        $provider = new GenericProvider([
            'clientId'     => config('services.xero.client_id'),
            'clientSecret' => config('services.xero.client_secret'),
            'redirectUri'  => config('services.xero.redirect'),
            'urlAuthorize' => 'https://login.xero.com/identity/connect/authorize',
            'urlAccessToken' => 'https://identity.xero.com/connect/token',
            'urlResourceOwnerDetails' => ''
        ]);
    
        try {
            $newToken = $provider->getAccessToken('refresh_token', [
                'refresh_token' => $tokenData->refresh_token
            ]);
    
            DB::table('xero_tokens')->update([
                'access_token'  => $newToken->getToken(),
                'refresh_token' => $newToken->getRefreshToken(),
                'updated_at'    => now()
            ]);
    
            return $newToken->getToken();
    
        } catch (\Exception $e) {
            throw new \Exception('Xero token refresh failed: ' . $e->getMessage());
        }
    }
    
    
}
