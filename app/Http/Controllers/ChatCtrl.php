<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Chat;

class ChatCtrl extends Controller
{
    public function show($id)
    {
        $chat = Chat::findOrFail($id);
        return response()->json($chat);
}
}