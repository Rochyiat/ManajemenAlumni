<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicVerificationController extends Controller
{
    public function verify(string $code): View
    {
        return view('public-verification.index', compact('code'));
    }
}
