<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
{
    return view('admin.dashboard'); 
}

public function showMessages()
{
    $messages = \App\Models\ContactFormEntry::all();
    
    return view('admin.messages', compact('messages'));
}

}
