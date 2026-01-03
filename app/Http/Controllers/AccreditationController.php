<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Demandeur;
use App\Models\Demande;
use App\Models\Accreditation;

class AccreditationController extends Controller
{
    public function create()
    {
        return view('accreditation.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'sexe' => 'required|string|max:10',
            'email' => 'required|email|max:150',
            'telephone' => 'required|string|max:20',
            'autre_telephone' => 'nullable|string|max:20',
            'profession' => 'required|string|max:100',
            'periodicite' => 'required|string|max:50',
            'site_web' => 'nullable|url|max:150',
            'id_pays' => 'nullable|integer',

            'photo' => 'required|image|mimes:jpeg,png,jpg|max:1024',
            'document_identite' => 'required|file|mimes:pdf,jpg,png|max:2048',
            'carte_document' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
        ]);

        DB::transaction(function () use ($request, $validated) {

            $photo = $request->file('photo')->store('photos', 'public');
            $document = $request->file('document_identite')->store('documents', 'public');
            $carte = $request->hasFile('carte_document')
                ? $request->file('carte_document')->store('cartes', 'public')
                : null;

            $demandeur = Demandeur::create([
                'nom' => $validated['nom'],
                'prenom' => $validated['prenom'],
                'sexe' => $validated['sexe'],
                'email' => $validated['email'],
                'telephone' => $validated['telephone'],
                'autre_telephone' => $validated['autre_telephone'] ?? null,
                'profession' => $validated['profession'],
                'periodicite' => $validated['periodicite'] ,
                'site_web' => $validated['site_web'] ?? null,
                'id_pays' => $validated['id_pays'] ?? null,
                'photo' => $photo,
                'document_identite' => $document,
                'carte_document' => $carte,
            ]);

            $accreditation = Accreditation::create();

            Demande::create([
                'type_demande' => 'accreditation',
                'id_demandeur' => $demandeur->id_demandeur,
                'id_accreditation' => $accreditation->id_accreditation,
            ]);
        });

        return redirect()
            ->route('home')
            ->with('success', 'Votre demande d’accréditation a été envoyée avec succès.');
    }
}
