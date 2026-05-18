<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // registerd new user
    public function register_user(request $request){

        $validator = Validator::make($request->all(), [
            'username'        => 'required|string|max:255',
            'email'           => 'required|email|unique:users,email',
            'password'        => 'required|min:6',
            'ConfirmPassword' => 'required|same:password',
        ], [
            'ConfirmPassword.same' => 'Password and Confirm Password must match.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        //Create user
        $user = User::create([
            'name'     => $request->username,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role' => "user",
        ]);

        $user = User::where('email', $request->email)->first();
        Auth::login($user);

        return response()->json([
            'status'  => true,
            'message' => 'User registered successfully!',
            'data'    => $user,
        ]);
    }



    // for login registred users
    public function login_user(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.',
            ], 404);
        }
        if (!Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid password.',
            ], 401);
        }
        Auth::login($user);
        return response()->json([
            'status' => true,
            'data' => $user,
            'message' => 'Login successful!'
        ]);
    }


    // logout Auth users
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'status' => true,
            'message' => 'Logged out successfully!'
        ]);
    }


    //update profile
    public function profileUpdate(Request $request)
        {
            $user = Auth::user();
        
            $request->validate([
                'username' => 'required',
                'password' => 'nullable|string|min:6',
            ]);
        
            $data = [
                'name' => $request->input('username'),
                'email' => $request->input('email')
            ];
        
            if ($request->filled('password')) {
                $data['password'] = Hash::make($request->password);
            }
        
            $user->update($data);
        
            return response()->json([
                'status' => true,
                'message' => 'Profile updated successfully!',
                'data' => $user->only(['id', 'name', 'email', 'role'])
            ]);
        }
        
        
    
        public function addUserByadmin(Request $request) {
            
            
            if($request->userRole !== 'customer'){
                $validator = Validator::make($request->all(), [
                    
                'name'        => 'required|string|max:255',
                'email'           => 'required|email|unique:users,email',
                'password'        => 'required|min:6',
                'ConfirmPassword' => 'required|same:password',
                'userRole' => 'required',
                ], [
                    'ConfirmPassword.same' => 'Password and Confirm Password must match.',
                ]);
            }
            
            if($request->userRole == 'customer'){
                $validator = Validator::make($request->all(), [
                'name'        => 'required|string|max:255',
                'email'           => 'required|email|unique:users,email',
                'userRole' => 'required',
                ]);
            }
    
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'errors' => $validator->errors(),
                ], 422);
            }
            
            $password = $request->userRole === 'customer' ? null : Hash::make($request->password);
            //Create user
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => $password,
                'role' => $request->userRole,
                'address' => $request->address,
            ]);
            return response()->json([
                'status'  => true,
                'message' => 'User registered successfully!',
                'data'    => $user,
            ]);
        
            
        }
        
        
        // Get all customers
        
        public function GetUsersList(){
            $CustomersList = User::where('role', 'customer')->get();
            if (request()->ajax()) {
                return view('pages.usersList', compact('CustomersList'));
            }
            return view('layout.app', [
                'content' => view('pages.usersList', compact('CustomersList'))
            ]);
        }
        
        
        // Update Customers 
        
        public function updateCustomer(Request $request)
        {
            // Validate input
            $validated = $request->validate([
                'id'      => 'required|exists:users,id',
                'name'    => 'required|string|max:255',
                'email'   => 'required|email|max:255|unique:users,email,' . $request->id,
                'address' => 'required|string|max:255',
            ]);
        
            // Update record
            $customer = User::findOrFail($request->id);
            $customer->update($validated);
        
            return response()->json([
                'status'  => 'success',
                'message' => 'Customer updated successfully!',
            ]);
        }
    
        public function deleteCustomer(Request $request)
        {           
            // Update record
            $customer = User::findOrFail($request->id);
            $customer->delete();
        
            return response()->json([
                'status'  => 'success',
                'message' => 'Customer Delete successfully!',
            ]);
        }


    
    
}





