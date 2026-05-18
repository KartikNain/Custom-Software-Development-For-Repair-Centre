<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CustomerMail extends Mailable
{
    use Queueable, SerializesModels;
    public $customerEmail;
    public $data;

    public function __construct($customerEmail,$data,$customerName)
    {   $this->customerEmail= $customerEmail;
        $this->data = $data;
        $this->customerName = $customerName;
    }

    public function build()
    {
        $encodedData = base64_encode(json_encode($this->data));
        $repairLink = url('/repair-details?data=' . $encodedData.'&email='.$this->customerEmail.'&name='.$this->customerName);

        return $this->subject('Repair Details')
            ->view('emails.repair_link')
            ->with([
                'repairLink' => $repairLink,
                'customerName' => $this->data['customer_name'] ?? 'Customer',
            ]);
    }
}
