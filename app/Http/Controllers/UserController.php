<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function register(Request $request)
    {
        // Handle the registration logic here
        
        $incomingData=$request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'password' => 'required|string|min:8',
        ]);
        $incomingData['password'] = bcrypt($incomingData['password']); 
        User::create($incomingData);
        return 'hehe from controller bro';
    }
}
