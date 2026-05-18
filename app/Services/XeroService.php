<?php

namespace App\Services;

use XeroPHP\Remote\OAuth2\Client\Provider\Xero as XeroProvider;
use XeroPHP\Models\Accounting\Invoice;
use XeroPHP\Models\Accounting\Contact;
use League\OAuth2\Client\Token\AccessToken;

class XeroService
{
    protected $provider;
    protected $accessToken;

    public function __construct()
    {
        $this->provider = new XeroProvider([
            'clientId' => config('services.xero.client_id'),
            'clientSecret' => config('services.xero.client_secret'),
            'redirectUri' => config('services.xero.redirect_uri'),
        ]);

        $token = session('xero_access_token');
        $refreshToken = session('xero_refresh_token');

        $this->accessToken = new AccessToken([
            'access_token' => $token,
            'refresh_token' => $refreshToken,
            'expires' => session('xero_expires')
        ]);
    }

    public function createInvoice($data)
    {
        $xeroTenantId = session('xero_tenant_id'); // connection call required first

        // Contact check
        $contacts = $this->provider->load(Contact::class, $this->accessToken)
                                   ->where('Name', $data['client_name'])
                                   ->execute();

        if(count($contacts) > 0){
            $contact = $contacts[0];
        } else {
            $contact = new Contact($this->provider, $this->accessToken);
            $contact->setName($data['client_name'])
                    ->setEmailAddress($data['client_email'])
                    ->save();
        }

        // Invoice create
        $invoice = new Invoice($this->provider, $this->accessToken);
        $invoice->setType('ACCREC')
                ->setContact($contact)
                ->setDate(new \DateTime())
                ->setDueDate((new \DateTime())->modify('+7 days'))
                ->setStatus('DRAFT');

        foreach($data['items'] as $item){
            $invoice->addLineItem([
                'Description' => $item['description'],
                'Quantity'    => $item['quantity'] ?? 1,
                'UnitAmount'  => $item['amount'],
                'AccountCode' => '200'
            ]);
        }

        $invoice->save();

        return $invoice->getInvoiceNumber();
    }
}
