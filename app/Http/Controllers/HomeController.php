<?php

namespace App\Http\Controllers;

use App\Models\Wisata;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredWisatas = Wisata::take(4)->get();
        $latestkuliners = Kuliner::orderBy('published_date', 'desc')->take(3)->get();
        $popularWisatas = Wisata::inRandomOrder()->take(6)->get();
        
        return view('home', compact('featuredWisatas', 'latestKuliners', 'popularWisatas'));
    }
}