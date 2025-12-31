<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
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
            // Requérant
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'sexe' => 'required|string',
            'type_document' => 'required|string',
            'numero_document' => 'required|string|max:50',
            'date_delivrance' => 'required|date',
            'pays_origine' => 'required|string|max:100',
            'profession' => 'required|string|max:100',
            'telephone' => 'required|string|max:20',
            'autre_telephone' => 'nullable|string|max:20',
            'email' => 'required|email|max:150',
            'site_web' => 'nullable|url|max:150',
            'carte_presse' => 'nullable|boolean',
            'reference_carte' => 'nullable|string|max:50',
            'date_delivrance_carte' => 'nullable|date',

            // Organe de presse
            'type_media' => 'required|string',
            'autre_media' => 'nullable|string|max:100',
            'titre_organe' => 'required|string|max:150',
            'periodicite' => 'required|string|max:100',
            'pays_organe' => 'required|string|max:100',
            'province' => 'nullable|string|max:100',
            'ville_organe' => 'required|string|max:100',
            'telephone_organe' => 'required|string|max:20',
            'code_postal' => 'nullable|string|max:20',
            'email_organe' => 'required|email|max:150',
            'site_web_organe' => 'nullable|url|max:150',

            // Pièces
            'photo' => 'required|image|mimes:jpeg,png,jpg|max:1024',
            'document_identite' => 'required|file|mimes:pdf,jpg,png|max:2048',
            'carte_document' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
        ]);

        // Upload des fichiers
        if($request->hasFile('photo')){
            $validated['photo'] = $request->file('photo')->store('photos', 'public');
        }
        if($request->hasFile('document_identite')){
            $validated['document_identite'] = $request->file('document_identite')->store('documents', 'public');
        }
        if($request->hasFile('carte_document')){
            $validated['carte_document'] = $request->file('carte_document')->store('cartes', 'public');
        }

        Accreditation::create($validated);

        // return redirect()->back()->with('success', 'Demande d’accréditation enregistrée avec succès !');
         return redirect()->route('home')->with('success', 'Votre demande a été envoyée avec succès !');
    }
}
