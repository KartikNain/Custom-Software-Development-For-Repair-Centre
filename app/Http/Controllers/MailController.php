<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\CustomerMail;

class MailController extends Controller
{
    
     
    public function sendMailToCustomer(Request $request)
    {
        $data = $request->input('data');
        $customerEmail = $request->input('customerEmail');
        $customerName = $request->input('customerName');
       

        Mail::to($customerEmail)->send(new CustomerMail($customerEmail, $data, $customerName));

        return response()->json([
            'success' => true,
            'message' => 'Mail sent successfully to ' . $customerEmail
        ]);
    }
}

