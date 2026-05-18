<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\erpag_emails;
use App\Models\salesOrder_emails;
use App\Models\setTimeShedule;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\invoiced_target;

class ErpagEmailController extends Controller
{
    public function upload(Request $request)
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
        $record = erpag_emails::first();
    
        if ($record) {
            //VERWRITE column data
            $record->update([
                'email_ids' => json_encode($emails)
            ]);
        } else {
            //Create only if table is empty
            erpag_emails::create([
                'email_ids' => json_encode($emails)
            ]);
        }
    
        return response()->json([
            'status'  => true,
            'message' => 'Email list replaced successfully',
            'total'   => count($emails)
        ]);
    }
    
    
    
    // uploade email list for the sales orders
    public function uploadEmails(Request $request)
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
        $record = salesOrder_emails::first();
    
        if ($record) {
            //VERWRITE column data
            $record->update([
                'email_ids' => json_encode($emails)
            ]);
        } else {
            //Create only if table is empty
            salesOrder_emails::create([
                'email_ids' => json_encode($emails)
            ]);
        }
    
        return response()->json([
            'status'  => true,
            'message' => 'Email list replaced successfully',
            'total'   => count($emails)
        ]);
    }
    
    
    
    function emailAddresses(){
        
        $emailAddresses = erpag_emails::all();
        if (request()->ajax()) {
            return view('pages.Erpag_Reports.addEmails_erpag', compact('emailAddresses'));
        }
        return view('layout.app', [
            'content' => view('pages.Erpag_Reports.addEmails_erpag', compact('emailAddresses'))
        ]);
        
    }
    
    // diaplay page for add email addresses for send details sales orders reports
    
    public function salesOrderEmailsPage(Request $request)
    {
        $salesOrder_emails = salesOrder_emails::all();
    
        if ($request->ajax()) {
            // AJAX call — return partial view
            return view('pages.Erpag_Reports.salesOrder_emails', compact('salesOrder_emails'));
        }
    
        // Hard reload — return full layout with content
        return view('layout.app', [
            'content' => view('pages.Erpag_Reports.salesOrder_emails', compact('salesOrder_emails'))
        ]);
    }
    
    
    
    //edit table data
    public function update(Request $request)
    {
        // Laravel-style validation
        $validated = $request->validate([
            'id'        => 'required|exists:erpag_emails,id',
            'old_email' => 'required|email',
            'new_email' => 'required|email'
        ]);
    
        // Fetch record
        $record = erpag_emails::findOrFail($validated['id']);
    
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
    
    
    // Edit email addresses for sales orders 
    
    //edit table data
    public function salesorder_updateEmail(Request $request)
    {
        // Laravel-style validation
        $validated = $request->validate([
            'id'        => 'required|exists:erpag_emails,id',
            'old_email' => 'required|email',
            'new_email' => 'required|email'
        ]);
    
        // Fetch record
        $record = salesOrder_emails::findOrFail($validated['id']);
    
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
    
    
    // delete row 
    
    // Delete Items 
    public function deleteEmailAddress(Request $request)
    {           
        try {

            if (empty($request->id) || empty($request->email)) {
                throw new \Exception("Email and record ID are required.");
            }
    
            $record = erpag_emails::find($request->id);
    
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
    
    
    
    // delete email addresses for erpag sales orders
    
    public function salesorder_deleteEmail(Request $request)
    {           
        try {

            if (empty($request->id) || empty($request->email)) {
                throw new \Exception("Email and record ID are required.");
            }
    
            $record = salesOrder_emails::find($request->id);
    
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
    
    
    
    function addEmailAddress(Request $request)
    {
        // dd($request->all());
        $validated = $request->validate([
            'emails'   => 'required|array|min:1',
            'emails.*' => 'required|email'
        ]);
    
        // Normalize emails
        $incomingEmails = array_values(array_unique(array_map(function ($email) {
            return strtolower(trim($email));
        }, $validated['emails'])));
    
        $record = erpag_emails::first();
    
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
                'email_ids' => $finalEmails
            ]);
        } else {
            erpag_emails::create([
                'email_ids' => $finalEmails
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
    
    
    function salesOrder_addEmail(Request $request){
        
        // dd($request->all());
        $validated = $request->validate([
            'emails'   => 'required|array|min:1',
            'emails.*' => 'required|email'
        ]);
    
        // Normalize emails
        $incomingEmails = array_values(array_unique(array_map(function ($email) {
            return strtolower(trim($email));
        }, $validated['emails'])));
    
        $record = salesOrder_emails::first();
    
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
                'email_ids' => $finalEmails
            ]);
        } else {
            salesOrder_emails::create([
                'email_ids' => $finalEmails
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

    
    
    // insert script's run time
    
    // 
    
    public function insertShedule(Request $request)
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
    
    
    // Get Schedule Time
    public function getSheduleTime()
    {
        $sheduledTime  = setTimeShedule::where('type', 'sales_report')->get();
        $sheduledTime2 = setTimeShedule::where('type', 'sales_order')->get();
        $sheduled_locationTarget = setTimeShedule::where('type', 'location_target')->get();
    
        if (request()->ajax()) {
            return view('pages.setErpagReportTime', compact('sheduledTime', 'sheduledTime2', 'sheduled_locationTarget'));
        }
    
        return view('layout.app', [
            'content' => view('pages.setErpagReportTime', compact('sheduledTime', 'sheduledTime2', 'sheduled_locationTarget'))
        ]);
    }
    
    
    // set invoiced target value
    
    public function invoicedTarget(Request $request)
    {
        $request->validate([
            'target_value' => 'required|numeric|min:1'
        ]);
    
        $target = invoiced_target::updateOrCreate(
            ['id' => 1], // single record
            ['target_value' => $request->target_value]
        );
    
        return response()->json([
            'status' => true,
            'message' => 'Target saved successfully',
            'data' => $target
        ]);
    }
    
    
    // Sales Report Checked Emails Delete 
    
    public function salesreport_deleteSelectedEmail(Request $request)
    {
        $emails = $request->ids;
        
        if (!$emails || !is_array($emails)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid request data'
            ]);
        }
        
        $records = erpag_emails::all();
    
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
    
    
    public function salesOrders_deleteSelectedEmail(Request $request)
    {
        $emails = $request->ids;
        
        if (!$emails || !is_array($emails)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid request data'
            ]);
        }
        
        $records = salesOrder_emails::all();
    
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
