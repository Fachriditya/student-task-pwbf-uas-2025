<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pet;

class PetController extends Controller
{
    public function index()
    {
        
        $pets = Pet::with(['pemilik.user', 'rasHewan.jenisHewan'])
                   ->orderBy('nama', 'asc')
                   ->get();
        
        return view('dokter.pet.index', compact('pets'));
    }
}