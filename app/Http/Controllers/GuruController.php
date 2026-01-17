<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guru;  

class GuruController extends Controller
{
    
    public function index()
    {
        $guru = Guru::all();           
        

        return view('admin.guru.index', compact('guru'));
    }

   
    public function create()
    {
        return view('admin.guru.create');
    }

   
    public function store(Request $request)
    {
        
    }

    
    public function edit($id)
    {
        $guru = Guru::findOrFail($id);
        return view('admin.guru.edit', compact('guru'));
    }

    
    public function dashboard()
    {
        
        return redirect()->route('admin.guru.index');
    }
}