<?php

namespace App\Http\Controllers;

use App\Models\Wisata;
use Illuminate\Http\Request;

class WisataController extends Controller
{
    public function index()
    {
        $wisatas = Wisata::paginate(12);
        $continents = Wisata::select('continent')->distinct()->get();
        
        return view('wisatas.index', compact('wisatas', 'continents'));
    }

    public function show($slug)
    {
        $wisata = Wisata::where('slug', $slug)->firstOrFail();
        $relatedWisatas = Wisata::where('continent', $wisata->continent)
            ->where('id', '!=', $wisata->id)
            ->take(3)
            ->get();
            
        return view('wisatas.show', compact('wisata', 'relatedWisatas'));
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        $wisata = Wisata::where('name', 'like', "%$query%")
            ->orWhere('country', 'like', "%$query%")
            ->orWhere('description', 'like', "%$query%")
            ->paginate(12);
            
        return view('wisatas.index', compact('wisatas'));
    }
}