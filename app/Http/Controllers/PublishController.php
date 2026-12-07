<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PublishController extends Controller
{
    //
    public function index(){
        if (Auth::check() && ! Auth::user()->hasVerifiedEmail()) {
            return redirect()->route('verification.notice');
        }

        return view('pages.publish');
    }
}
