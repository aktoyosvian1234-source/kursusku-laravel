<?php

namespace App\Http\Controllers;

use App\Models\Course;

class HomeController extends Controller
{
    public function index()
    {
        $siteName = 'KursusKu';

        // Mengambil seluruh kursus yang dibuka untuk pendaftaran
        $featured = Course::where('status', 'open')
            ->latest()
            ->get();

        return view('home', compact('siteName', 'featured'));
    }
}
