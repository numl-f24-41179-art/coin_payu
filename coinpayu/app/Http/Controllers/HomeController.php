<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index() { return view('pages.home'); }
public function howItWorks() { return view('pages.how-it-works'); }
public function plans() { return view('pages.plans'); }
public function faq() { return view('pages.faq'); }
}
