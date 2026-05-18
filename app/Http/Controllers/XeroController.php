<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use League\OAuth2\Client\Provider\GenericProvider;
use Illuminate\Support\Facades\DB;
use GuzzleHttp\Client;
use App\Models\xero_location_targets;
use Illuminate\Support\Facades\Validator;
use App\Models\xeroLocationTargetEmails;
use App\Models\setTimeShedule;

use Maatwebsite\Excel\Facades\Excel;

class XeroController extends Controller
{
    public function connect()
    {
        $provider = new \League\OAuth2\Client\Provider\GenericProvider([
            'clientId'     => config('services.xero.client_id'),
            'clientSecret' => config('services.xero.client_secret'),
            'redirectUri'  => config('services.xero.redirect'),
            'urlAuthorize' => 'https://login.xero.com/identity/connect/authorize',
            'urlAccessToken' => 'https://identity.xero.com/connect/token',
            'urlResourceOwnerDetails' => ''
        ]);
    
        $authUrl = $provider->getAuthorizationUrl([
            'scope' => 'offline_access accounting.contacts accounting.transactions',
            'audience' => 'https://api.xero.com',
            'response_type' => 'code'
        ]);
    
        session(['oauth2state' => $provider->getState()]);
    
        return redirect($authUrl);
    }




    public function callback(Request $request)
    {
        if (!$request->has('code')) {
            return response()->json([
                'error' => 'Authorization code missing. Please reconnect Xero.'
            ], 400);
        }
    
        $provider = new \League\OAuth2\Client\Provider\GenericProvider([
            'clientId'     => config('services.xero.client_id'),
            'clientSecret' => config('services.xero.client_secret'),
            'redirectUri'  => config('services.xero.redirect'),
            'urlAuthorize' => 'https://login.xero.com/identity/connect/authorize',
            'urlAccessToken' => 'https://identity.xero.com/connect/token',
            'urlResourceOwnerDetails' => ''
        ]);
    
        try {
            // Exchange code for token
            $token = $provider->getAccessToken('authorization_code', [
                'code' => $request->code
            ]);
    
            // Get tenant ID
            $client = new \GuzzleHttp\Client();
            $response = $client->get('https://api.xero.com/connections', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $token->getToken(),
                    'Accept' => 'application/json'
                ]
            ]);
    
            $tenants = json_decode($response->getBody(), true);
    
            // Save token
            \DB::table('xero_tokens')->updateOrInsert(
                ['id' => 1],
                [
                    'access_token' => $token->getToken(),
                    'refresh_token' => $token->getRefreshToken(),
                    'tenant_id' => $tenants[0]['tenantId'],
                    'updated_at' => now()
                ]
            );
    
            // VERY IMPORTANT RETURN
            return response()->json([
                'success' => true,
                'message' => 'Xero Connected Successfully'
            ]);
    
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    
    // create location target data 
    
    public function createLocationTarget(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'location' => 'required|string|max:255',
            'target' => 'required|numeric|min:0',
            'account_codes' => 'required|array|min:1',
            'account_codes.*' => 'required|string|max:50',
        ]);
    
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }
    
        $location = xero_location_targets::create([
            'location' => $request->location,
            'target' => $request->target,
            'account_code' => json_encode($request->account_codes)
        ]);
    
        return response()->json([
            'status' => true,
            'message' => 'Location target created successfully'
        ]);
    }
    // xero get location target updated_at
    
    public function getLocationTargets(Request $request)
    {
        $data = xero_location_targets::latest()->get();
        return response()->json([
            'status' => true,
            'data' => $data
        ]);
    }
    
    
    // update location target data 
    
    public function updateLocationTarget(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:xero_location_targets,id',
            'location' => 'required|string|max:255',
            'target' => 'required|numeric',
            'account_code' => 'nullable|string'
        ]);
    
        $record = xero_location_targets::findOrFail($request->id);
    
        // Convert comma string to JSON
        $accountCodes = $request->account_code
            ? json_encode(array_map('trim', explode(',', $request->account_code)))
            : null;
    
        $record->update([
            'location' => $request->location,
            'target' => $request->target,
            'account_code' => $accountCodes
        ]);
    
        return response()->json([
            'success' => true,
            'message' => 'Updated successfully'
        ]);
    }
    
    public function deleteLocationTarget(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:xero_location_targets,id'
        ]);
    
        $record = xero_location_targets::find($request->id);
    
        if (!$record) {
            return response()->json([
                'success' => false,
                'message' => 'Record not found'
            ], 404);
        }
    
        $record->delete();
    
        return response()->json([
            'success' => true,
            'message' => 'Deleted successfully'
        ]);
    }
    
    
   function locationTargetEmails(Request $request)
    {
        $emailAddresses = xeroLocationTargetEmails::all();
    
        if ($request->ajax()) {
            return view('pages.Xero.locationTargetEmails', compact('emailAddresses'));
        }
    
        return view('layout.app', [
            'content' => view('pages.Xero.locationTargetEmails',compact('emailAddresses'))
        ]);
    }
    
    
    // Add email addresses for location target report
    
    function locationTargetAddEmails(Request $request){
        
        // dd($request->all());
        $validated = $request->validate([
            'emails'   => 'required|array|min:1',
            'emails.*' => 'required|email'
        ]);
    
        // Normalize emails
        $incomingEmails = array_values(array_unique(array_map(function ($email) {
            return strtolower(trim($email));
        }, $validated['emails'])));
    
        $record = xeroLocationTargetEmails::first();
    
        $existingEmails = [];
    
        if ($record) {
            $existingEmails = is_array($record->email_ids)
                ? $record->email_ids
                : json_decode($record->email_ids, true);
    
            if (!is_array($existingEmails)) {
                $existingEmails = [];
            }
        }
    
        // Find duplicates
        $duplicateEmails = array_values(array_intersect($incomingEmails, $existingEmails));
    
        // Find new emails only
        $newEmails = array_values(array_diff($incomingEmails, $existingEmails));
    
        // Merge final emails
        $finalEmails = array_values(array_unique(array_merge($existingEmails, $newEmails)));
    
        if ($record) {
            $record->update([
                'email_ids' => json_encode($finalEmails)
            ]);
        } else {
            xeroLocationTargetEmails::create([
                'email_ids' => json_encode($finalEmails)
            ]);
        }
    
        return response()->json([
            'status'            => true,
            'message'           => 'Email processing completed',
            'added_count'       => count($newEmails),
            'duplicate_count'   => count($duplicateEmails),
            'added_emails'      => $newEmails,
            'duplicate_emails'  => $duplicateEmails,
            'total_emails'      => count($finalEmails),
        ]);
    }
    
    
    // uploade email addresses sheet for location target 
    
    public function locationTargetUploadeEmails(Request $request)
    {
        $request->validate([
            'emailList' => 'required|file|mimes:xlsx,xls'
        ]);
    
        // Read ONLY first sheet
        $sheet = Excel::toArray([], $request->file('emailList'))[0];
    
        $emails = [];
    
        foreach ($sheet as $rowIndex => $row) {
    
            // Skip header row
            if ($rowIndex === 0) continue;
    
            // Read ONLY column A
            if (isset($row[0])) {
                $email = strtolower(trim($row[0]));
    
                if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $emails[] = $email;
                }
            }
        }
    
        // Remove duplicates
        $emails = array_values(array_unique($emails));
    
        if (empty($emails)) {
            return response()->json([
                'status' => false,
                'message' => 'No valid email found in sheet'
            ], 422);
        }
    
        //Get existing row (ANY id)
        $record = xeroLocationTargetEmails::first();
    
        if ($record) {
            //VERWRITE column data
            $record->update([
                'email_ids' => json_encode($emails)
            ]);
        } else {
            //Create only if table is empty
            xeroLocationTargetEmails::create([
                'email_ids' => json_encode($emails)
            ]);
        }
    
        return response()->json([
            'status'  => true,
            'message' => 'Email list replaced successfully',
            'total'   => count($emails)
        ]);
    }
    
    
    public function locationTarget_UpdateEmails(Request $request)
    {
        // dd($request->all());
        // Laravel-style validation
        $validated = $request->validate([
            'id'        => 'required|exists:xeroLocationTargetEmails,id',
            'old_email' => 'required|email',
            'new_email' => 'required|email'
        ]);
        
        
    
        // Fetch record
        $record = xeroLocationTargetEmails::findOrFail($validated['id']);
    
        // Decode emails
        $emails = is_array($record->email_ids)
            ? $record->email_ids
            : json_decode($record->email_ids, true);
    
        if (!is_array($emails)) {
            abort(422, 'Invalid email data format.');
        }
    
        // Find email index
        $index = array_search($validated['old_email'], $emails);
    
        if ($index === false) {
            abort(422, 'Email not found.');
        }
    
        // Update email
        $emails[$index] = $validated['new_email'];
    
        $record->update([
            'email_ids' => array_values($emails)
        ]);
    
        return response()->json([
            'status'  => 'success',
            'message' => 'Email updated successfully!'
        ]);
    }
    
    
    public function locationTarget_DeleteEmails(Request $request){
        try {

            if (empty($request->id) || empty($request->email)) {
                throw new \Exception("Email and record ID are required.");
            }
    
            $record = xeroLocationTargetEmails::find($request->id);
    
            if (!$record) {
                throw new \Exception("Record not found.");
            }
    
            $emails = is_array($record->email_ids)
                ? $record->email_ids
                : json_decode($record->email_ids, true);
    
            if (!is_array($emails)) {
                throw new \Exception("Invalid email data.");
            }
    
            // Remove email
            $emails = array_values(
                array_filter($emails, fn($e) => $e !== $request->email)
            );
    
            $record->update([
                'email_ids' => $emails
            ]);
    
            return response()->json([
                'success' => true,
                'message' => 'Email deleted successfully.'
            ]);
    
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error'   => $e->getMessage()
            ], 200);
        }
    }
    
    
    
    public function insert_XLT_Shedule(Request $request)
    {
        $type = $request->input('type');
    
        setTimeShedule::updateOrCreate(
            ['type' => $type], // condition
            [
                'minuts'  => $request->minute,
                'hours'   => $request->hour,
                'day'     => $request->day,
                'month'   => $request->month,
                'weekday' => $request->weekday,
            ]
        );
    
        return response()->json([
            'status'  => true,
            'message' => 'Schedule saved successfully.'
        ]);
    }
    
    
    
    //
    
    public function locationTarget_deleteSelectedEmail(Request $request)
    {
        $emails = $request->ids;
        
        if (!$emails || !is_array($emails)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid request data'
            ]);
        }
        
        $records = xeroLocationTargetEmails::all();
    
        foreach ($records as $record) {
    
            $emailList = is_array($record->email_ids)
                ? $record->email_ids
                : json_decode($record->email_ids, true);
    
            if (!is_array($emailList)) {
                continue;
            }
    
            // Remove selected emails from array
            $updatedEmails = array_values(array_diff($emailList, $emails));
    
            // If all emails removed → delete whole row
            if (empty($updatedEmails)) {
                $record->delete();
            } else {
                $record->email_ids = json_encode($updatedEmails);
                $record->save();
            }
        }
    
        return response()->json([
            'success' => true,
            'message' => 'Selected emails deleted successfully'
        ]);
    }
    
    

}
