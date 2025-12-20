<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AdminController extends Controller
{
    /**
     * Dashboard administrateur monopage avec toutes les actions
     */
    public function dashboard(Request $request)
    { 
        return view('admin.dashboard');
    }

}
