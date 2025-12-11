<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pet;
use Illuminate\Support\Facades\Auth;

class PetController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $pets = Pet::with(['pemilik.user', 'rasHewan.jenisHewan'])
                    ->whereHas('pemilik', function($query) use ($userId) {
                        $query->where('iduser', $userId);
                    })
                    ->orderBy('nama', 'asc')
                    ->get();
        
        return view('pemilik.pet.index', compact('pets'));
    }
}