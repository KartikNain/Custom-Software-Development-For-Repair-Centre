<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ItemListController;
use App\Http\Controllers\SelectedListItemController;
use App\Http\Controllers\CustomerItemsListController;
use App\Http\Controllers\depotController;
use App\Http\Controllers\MailController;
use App\Mail\CustomerMail;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\RepairController;
use App\Http\Controllers\ExcelImportController;
use App\Http\Controllers\ScrapController;
use App\Http\Controllers\InvoiceController;

use App\Http\Controllers\XeroController;
use App\Http\Controllers\ErpagEmailController;
use App\Http\Controllers\UserJobsController;
use App\Http\Controllers\dashboardController;





Route::get('/login', function(){
	return view('Auth.login');
});

Route::get('/register', function(){
	return view('Auth.registred');
});

//user register
Route::post('user-register', [AuthController::class, 'register_user'])->name('user-register');

// Route::get('/', function () {
//     if (request()->ajax()) {
//         return view('dashboard');
//     }

//     return view('layout.app', [
//         'content' => view('dashboard')
//     ]);
// })->name('home');
Route::get('/', [dashboardController::class, 'get_dashboard_customerItemList'])
     ->name('home');


// user login
Route::post('user-login', [AuthController::class, 'login_user'])->name('user-login');

//user logout
Route::post('/logout', [AuthController::class, 'logout'])->name('user-logout');

//Item List page
Route::get('/Items', [ItemListController::class, 'get_ItemList'])->name('items.list');

//list item insert
Route::post('/itemlist/import', [ItemListController::class, 'importExcel'])->name('itemlist.import');

// fetch ItemList table data
// Route::get('/ItemList/fetch', [ItemListController::class, 'get_ItemList'])->name('ItemList.fetch');


// insert selected row data
Route::post('/save-selected-rows', [SelectedListItemController::class, 'saveSelectedRows'])->name('save.selected.rows');

// Get Selected Item List
// Route::get('/GetSelectedItemList', [SelectedListItemController::class, 'GetSelectedItemList'])->name('get.selected.item');


//scrap items
Route::get('/scrapItem', [SelectedListItemController::class, 'GetScrapItem'])->name('scrapItem.list');


// edit profile
Route::get('/editProfile', function(){
    return view('pages.EditProfile');
})->name('editProfile');

//edit profile data
Route::post('/editProfileData', [AuthController::class, 'profileUpdate'])->name('editProfileData');

// users list page
Route::get('/usersList', function(){
    return view('pages.usersList');
})->name('usersList');


// update tag status
Route::post('/updateTagStatus', [ItemListController::class, 'UpdateTagStatus'])->name('TagStatus');


// Add repair Item page
Route::get('/AddRepairItem', function(){
    return view('pages.Customer.AddRepairItem');
})->name('AddRepairItem');

// CustomerItemList page
Route::get('/Jobs', [CustomerItemsListController::class, 'customer_items'])->name('Jobs');


//uploade customers item list
Route::post('/uploadeItemList', [CustomerItemsListController::class, 'uploade_item_list'])->name('uploadeItemList');

// update tag status
Route::post('/ItemTagStatus', [CustomerItemsListController::class, 'UpdateTagStatus'])->name('ItemTagStatus');

// send mail to customer for aprove
Route::post('/sendMail', [MailController::class, 'sendMailToCustomer'])->name('sendMail');

// This route will open the page when clicks the link in email
Route::get('/repair-details', [RepairController::class, 'showRepairDetails'])->name('repair.details');

// update the customer response on email approvel message
Route::post('/customerResponse', [CustomerItemsListController::class, 'update_aprovel_status'])->name('customerResponse');

//import-excel sheet
Route::post('/excel-import', [ExcelImportController::class, 'importExelFile'])->name('excel.import');

// get row id from mail data
Route::get('/getRowId', [RepairController::class, 'getRowId'])->name('getRowId');

// Add customer item list by admin
Route::post('addCustomersItem', [CustomerItemsListController::class, 'addCustomersItem'])->name('addCustomersItem');


// addUser page
Route::get('/addUser', function () {
    if (request()->ajax()) {
        return view('pages.addUsers');
    }

    return view('layout.app', [
        'content' => view('pages.addUsers')
    ]);
})->name('addUser');

Route::post('submitUsers', [AuthController::class, 'addUserByadmin'])->name('submitUsers');

// Get Users list
Route::get('/CustomersList', [AuthController::class, 'GetUsersList'])->name('CustomersList');

// Update Customers
Route::post('/updateCustomer', [AuthController::class, 'updateCustomer'])->name('updateCustomer');

// Delete Customers
Route::post('/deleteCustomer', [AuthController::class, 'deleteCustomer'])->name('deleteCustomer');

// Add Item In List By form
Route::post('AddItemInList', [ItemListController::class, 'AddItemInList'])->name('AddItemInList');

// Update Items
Route::post('/updateItem', [ItemListController::class, 'updateItem'])->name('updateItem');

// Delete Items
Route::post('/deleteItem', [ItemListController::class, 'deleteItem'])->name('deleteItem');

//addDepot page 
// Route::get('/depots', function () {
//     return view('pages.addDepots');
// })->name('depots');
Route::get('/depots', [depotController::class, 'fetchAllData'])->name('depots');


// Uploade depot List
Route::post('/uploadedepotList', [depotController::class, 'uploadedepotList'])->name('uploadedepotList');

// Update depots 
Route::post('/updateDepot', [depotController::class, 'updateDepot'])->name('updateDepot');

// Delete depots
Route::post('deleteDepot', [depotController::class, 'deleteDepots'])->name('deleteDepot');

// open Speedy Uploade item page 
// Route::get('/UploadeJobs', function(){
//   return view('pages.Customer.UploadeJobs'); 
// })->name('SpeedyUploadeJobs');

Route::get('/UploadeJobs', [depotController::class, 'speedyUploadJobs'])->name('SpeedyUploadeJobs');


// Update Scrap items 
Route::post('/scrapUpdate', [ScrapController::class, 'scrapUpdate'])->name('scrapUpdate');

// Delete Scrap
Route::post('deleteScrap', [ScrapController::class, 'deleteScrap'])->name('deleteScrap');

// save invoice 
Route::post('/saveInvoice', [InvoiceController::class, 'saveInvoice'])->name('saveInvoice');

// load Invoices pages and get invoices
Route::get('/invoices', [InvoiceController::class, 'getInvoices'])->name('invoices');

// delete invoices
Route::post('/deleteInvoice', [InvoiceController::class, 'deleteInvoices'])->name('invoices.deleteInvoice');

// Xero OAuth2
Route::get('/xero/connect', [XeroController::class, 'connect'])->name('xero.connect');
Route::get('/xero/callback', [XeroController::class, 'callback'])->name('xero.callback');


// Add repair Item page
Route::get('/sendErpagSalesReports', function(){
    return view('pages.ERPAG.report');
})->name('sendErpagSalesReports');


// Uploade Eamil List page for Erpag sendErpagSalesReports

Route::prefix('erpagEmails')->name('erpagEmails.')->group(function () {

    Route::get('/', [ErpagEmailController::class, 'emailAddresses'])
        ->name('index');
    Route::get('/salesOrder_emails', [ErpagEmailController::class, 'salesOrderEmailsPage'])
        ->name('salesOrder_emails');

    Route::post('/', [ErpagEmailController::class, 'upload'])
        ->name('upload');
        
    Route::post('/update', [ErpagEmailController::class, 'update'])
        ->name('update');
        
    Route::post('/delete', [ErpagEmailController::class, 'deleteEmailAddress'])->name('delete');
    
    Route::post('/addEmails', [ErpagEmailController::class, 'addEmailAddress'])->name('addEmails');
    
    Route::post('/salesOrder_emails', [ErpagEmailController::class, 'uploadEmails'])->name('uploadEmails');
    Route::post('/salesOrder_addEmail', [ErpagEmailController::class, 'salesOrder_addEmail'])
        ->name('salesOrder_addEmail');
    
    Route::post('/salesorder_updateEmail', [ErpagEmailController::class, 'salesorder_updateEmail'])
        ->name('salesorder_updateEmail');
        
    Route::post('/salesorder_deleteEmail', [ErpagEmailController::class, 'salesorder_deleteEmail'])->name('salesorder_deleteEmail');
    
    Route::post('/deleteCheckedRows', [ErpagEmailController::class, 'salesreport_deleteSelectedEmail'])->name('salesReport_CheckedEmails');
    
    Route::post('/deleteSalesOrderCheckedRows', [ErpagEmailController::class, 'salesOrders_deleteSelectedEmail'])->name('salesOrders_CheckedEmails');
    
});
    
    Route::post('/set-time', [ErpagEmailController::class, 'insertShedule'])->name("insertShedule");
    // Set Time
    Route::get('set-time', [ErpagEmailController::class, 'getSheduleTime'])->name('setTime');
    
    // display the Erpag items summary
    Route::get('get-summary', function(){
        return view('pages.erpagItemSummary');
    })->name('summaryErpagSalesReports');
    
    //set invoiced Target
    Route::post('invoiced-target', [ErpagEmailController::class, 'invoicedTarget'])->name('invoicedTarget');
    

// get speedy item's list on speedy dashboard

Route::get('speedy-items', [CustomerItemsListController::class, 'speedyListItem'])->name('speedy.items');

Route::post('deleteSpeedy-jobs', [UserJobsController::class, 'deleteJobsList_by_users'])->name('deleteSpeedyJobs');


Route::prefix('xeroLocationTargets')->name('xeroLocationTargets.')->group(function () {
    Route::get('/', function () {
        if (request()->ajax()) {
            return view('pages.Xero.xeroLocationTarget');
        }
    
        return view('layout.app', [
            'content' => view('pages.Xero.xeroLocationTarget')
        ]);
    })->name('xeroLocationTarget');
    
    Route::post('/create', [XeroController::class, 'createLocationTarget', ])->name('create');
    Route::get('/list', [XeroController::class, 'getLocationTargets'])->name('list');
    
    Route::post('/xero-location-targets/update', [XeroController::class, 'updateLocationTarget'])
    ->name('update');
    Route::post('/xero-location-targets/delete', [XeroController::class, 'deleteLocationTarget'])
    ->name('delete');
    
    Route::get('/locationTargetEmails', [XeroController::class, 'locationTargetEmails'])
        ->name('emails');
        
    Route::post('/locationTargetAddEmails', [XeroController::class, 'locationTargetAddEmails'])
        ->name('addEmails');
    
    Route::post('/locationTargetUploadeEmails', [XeroController::class, 'locationTargetUploadeEmails'])
        ->name('upload');
        
    Route::post('/locationTarget_UpdateEmails', [XeroController::class, 'locationTarget_UpdateEmails'])
        ->name('updateEmailAddress');
        
    Route::post('/locationTarget_DeleteEmails', [XeroController::class, 'locationTarget_DeleteEmails'])
        ->name('deleteEmailAddress');
    
    // Xero Loaction Target Shedule -
    
    Route::post('/locationTarget_setTime', [XeroController::class, 'insert_XLT_Shedule'])->name("insert_XLT_Shedule");
    
    Route::post('/locationTarget_deleteSelectedEmail', [XeroController::class, 'locationTarget_deleteSelectedEmail'])->name('locationTarget_CheckedEmails');
    
    
});





