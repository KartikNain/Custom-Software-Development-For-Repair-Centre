<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\CustomerItemsList;
use App\Models\ItemList;
use App\Models\Invoices;
use App\Models\User;
use App\Models\erpag_emails;
use App\Models\setTimeShedule;
use App\Models\invoiced_target;


class dashboardController extends Controller
{
    //
    // get customersItemList's all data $request -
    public function get_dashboard_customerItemList()
    {
        $allItems = CustomerItemsList::all();
        $allItemsPriceLIst = ItemList::all();
        $invoices = Invoices::all();
        $users = User::all();
        $erpag_emails = erpag_emails::all();
        $setTimeShedule = setTimeShedule::all();
        $invoicedTarget = invoiced_target::all();
    
        if (request()->ajax()) {
            return view('dashboard', compact('allItems', 'allItemsPriceLIst', 'invoices', 'users', 'erpag_emails', 'setTimeShedule', 'invoicedTarget'));
        }
        return view('layout.app', [
            'content' => view('dashboard', compact('allItems', 'allItemsPriceLIst', 'invoices', 'users', 'erpag_emails', 'setTimeShedule', 'invoicedTarget'))
        ]);
    }
    
    
}
