<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index() {
        $user = auth()->user();
        if($user->role === 'admin'){
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('user.dashboard');
    }

    public function admin(){
        return view('admin.dashboard');
    }

    public function user(){
        return view('user.dashboard');
    }
}
