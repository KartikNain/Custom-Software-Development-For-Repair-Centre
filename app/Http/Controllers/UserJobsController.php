<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CustomerItemsList;

class UserJobsController extends Controller
{
    
    public function deleteJobsList_by_users(Request $request)
    {
        $ids = $request->ids;
    
        // Validate IDs
        if (!$ids || !is_array($ids)) {
            return response()->json(['success' => false]);
        }
        $jobs = CustomerItemsList::whereIn('id', $ids)->get();
    
        foreach ($jobs as $job) {
    
            // Permanently delete row
            $job->delete(); 
        }
    
        return response()->json([
            'success' => true,
            'message' => 'Selected rows deleted successfully'
        ]);
    }
    
}
