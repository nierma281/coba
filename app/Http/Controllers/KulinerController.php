<?php

namespace App\Http\Controllers;

use App\Models\Kuliner;
use Illuminate\Http\Request;

class KulinerController extends Controller
{
    public function index()
    {
        $kuliners = Kuliner::orderBy('published_date', 'desc')->paginate(9);
        $categories = Kuliner::select('category')->distinct()->get();
        
        return view('kuliners.index', compact('kuliners', 'categories'));
    }
}