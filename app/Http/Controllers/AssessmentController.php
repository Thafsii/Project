<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AssessmentController extends Controller
{
public function index()
{
    return view('welcome');
}

public function reg()
{
    return view('register');

}
public function login()
{
    return view('login');
}
// User Dashboard
 

// Exam Page
public function exam()
{
    return view('exam');
}

// Result Page (optional for now)
public function result()
{
    return view('result');
}
public function submit(Request $request)
    {
        // 1. Get submitted answers
        $answers = json_decode($request->input('answers'), true);

        // 2. Temporary check (VERY IMPORTANT for testing)
        dd($answers);
    }
public function instructions()
{
    return view('instruct');
}
}