<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginCtrl extends Controller
{
    public function index(Request $request)
    {

        return response()->json(['status' => 'ok']);
}
}