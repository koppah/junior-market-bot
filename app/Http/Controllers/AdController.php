<?php

namespace App\Http\Controllers;

use App\Models\Ad;
use Illuminate\Http\Request;

class AdController extends Controller
{
    public function index()
    {
        $counts = [
            'all' => Ad::count(),
            'pending' => Ad::where('status', 'pending')->count(),
            'approved' => Ad::where('status', 'approved')->count(),
            'rejected' => Ad::where('status', 'rejected')->count(),
            'published' => Ad::where('status', 'published')->count(),
        ];
        $ads = Ad::latest()->paginate(10);

        return view('dashboard', compact('counts', 'ads'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'max:5000'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'category' => ['nullable', 'string', 'max:100'],
            'seller_name' => ['nullable', 'string', 'max:120'],
            'seller_phone' => ['nullable', 'string', 'max:40'],
            'source' => ['nullable', 'string', 'max:120'],
        ]);
        $data['source'] = $data['source'] ?: 'Saisie manuelle';
        $data['status'] = 'pending';
        Ad::create($data);

        return redirect()->route('dashboard')->with('success', 'Annonce enregistrée et envoyée en vérification.');
    }

    public function updateStatus(Request $request, Ad $ad)
    {
        $data = $request->validate([
            'status' => ['required', 'in:approved,rejected,pending'],
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);
        $ad->update($data);

        return redirect()->route('dashboard')->with('success', 'Statut de l’annonce mis à jour.');
    }

    public function destroy(Ad $ad)
    {
        $ad->delete();
        return redirect()->route('dashboard')->with('success', 'Annonce supprimée.');
    }
}
