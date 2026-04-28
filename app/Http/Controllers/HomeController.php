<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Letter;
use App\Models\Message;
use App\Models\ReferenceDepartment;

class HomeController extends Controller
{
    public function index()
    {
        $total_letter = Letter::count();
        $total_message = Message::count();
        $total_ref_department = ReferenceDepartment::count();

        $total_in_letter = Letter::where('type','in')->count();
        $total_out_letter = Letter::where('type','out')->count();

        $latest_letters = Letter::latest()->take(10)->get();
        // dd($latest_letters);
        // dd($total_in_letter);

        return view('home', [
            'total_letter' => $total_letter,
            'total_ref_department' => $total_ref_department,
            'total_message' => $total_message,
            'total_in_letter' =>$total_in_letter,
            'total_out_letter' =>$total_out_letter,
            'latest_letters' =>$latest_letters
        ]);
    }
}
