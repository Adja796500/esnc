@extends('layouts.app')

@section('title', 'Demande d’Accréditation')

@section('content')
<div class="container mt-5">
    <h2>Demande d’Accréditation</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('accreditation.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <h4>A. Identification du Requerant</h4>
        <div class="row mb-3">
            <div class="col-md-6"><label>Nom</label><input type="text" name="nom" class="form-control" value="{{ old('nom') }}" required></div>
            <div class="col-md-6"><label>Prénom(s)</label><input type="text" name="prenom" class="form-control" value="{{ old('prenom') }}" required></div>
        </div>

        <div class="row mb-3">
            <div class="col-md-3"><label>Sexe</label>
                <select name="sexe" class="form-control" required>
                    <option value="">--Choisir--</option>
                    <option value="Homme">Homme</option>
                    <option value="Femme">Femme</option>
                </select>
            </div>
            <div class="col-md-3"><label>Type de document</label>
                <select name="type_document" class="form-control" required>
                    <option value="">--Choisir--</option>
                    <option value="CNIB">CNIB</option>
                    <option value="PASSPORT">PASSPORT</option>
                </select>
            </div>
            <div class="col-md-3"><label>N° de la pièce</label><input type="text" name="numero_document" class="form-control" required></div>
            <div class="col-md-3"><label>Date de délivrance</label><input type="date" name="date_delivrance" class="form-control" required></div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4"><label>Pays d’origine</label><input type="text" name="pays_origine" class="form-control" required></div>
            <div class="col-md-4"><label>Profession</label><input type="text" name="profession" class="form-control" required></div>
            <div class="col-md-4"><label>Téléphone (WhatsApp)</label><input type="text" name="telephone" class="form-control" required></div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4"><label>Autre téléphone</label><input type="text" name="autre_telephone" class="form-control"></div>
            <div class="col-md-4"><label>Email</label><input type="email" name="email" class="form-control" required></div>
            <div class="col-md-4"><label>Site Web</label><input type="url" name="site_web" class="form-control"></div>
        </div>

        <div class="mb-3">
            <label>Disposez-vous d’une carte de presse ou d’un laissez-passer ?</label><br>
            <input type="radio" name="carte_presse" value="1" id="carte_oui"> Oui
            <input type="radio" name="carte_presse" value="0" id="carte_non"> Non
        </div>

        <div id="carte_fields" style="display: none;">
            <div class="row mb-3">
                <div class="col-md-6"><label>Référence</label><input type="text" name="reference_carte" class="form-control"></div>
                <div class="col-md-6"><label>Date de délivrance</label><input type="date" name="date_delivrance_carte" class="form-control"></div>
            </div>
        </div>

        <h4>B. Identification de l’organe de presse</h4>
        <div class="row mb-3">
            <div class="col-md-4"><label>Type de média</label>
                <select name="type_media" id="type_media" class="form-control" required>
                    <option value="">--Choisir--</option>
                    <option value="Presse écrite">Presse écrite</option>
                    <option value="Agence de presse">Agence de presse</option>
                    <option value="Radio">Radio</option>
                    <option value="TV">TV</option>
                    <option value="Presse en ligne">Presse en ligne</option>
                    <option value="Autre">Autre</option>
                </select>
            </div>
            <div class="col-md-8" id="autre_media_field" style="display: none;">
                <label>Si autre, préciser</label>
                <input type="text" name="autre_media" class="form-control">
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6"><label>Titre de l’organe de presse</label><input type="text" name="titre_organe" class="form-control" required></div>
            <div class="col-md-6"><label>Périodicité</label><input type="text" name="periodicite" class="form-control" required></div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4"><label>Pays de l’organe de presse</label><input type="text" name="pays_organe" class="form-control" required></div>
            <div class="col-md-4"><label>Province (si Burkina Faso)</label><input type="text" name="province" class="form-control"></div>
            <div class="col-md-4"><label>Ville / Commune</label><input type="text" name="ville_organe" class="form-control" required></div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4"><label>Téléphone</label><input type="text" name="telephone_organe" class="form-control" required></div>
            <div class="col-md-4"><label>Code postal</label><input type="text" name="code_postal" class="form-control"></div>
            <div class="col-md-4"><label>Email</label><input type="email" name="email_organe" class="form-control" required></div>
        </div>

        <!-- <div class="mb-3"><label>Site Web</label><input type="url" name="site_web_organe" class="form-control"></div> -->
        <div class="col-md-3"><label>Site Web</label><input type="url" name="site_web_organe" class="form-control"></div>
        <h4>C. Pièces à fournir</h4>
        <div class="mb-3">
            <label>Photo d'identité (413x531 px)</label>
            <input type="file" name="photo" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Document d’identité (CNIB / Passeport)</label>
            <input type="file" name="document_identite" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Carte de presse / laissez-passer</label>
            <input type="file" name="carte_document" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Soumettre la demande</button> <br>
    </form>
</div>

<script>
    // Affiche / cache les champs carte de presse
    const carteOui = document.getElementById('carte_oui');
    const carteNon = document.getElementById('carte_non');
    const carteFields = document.getElementById('carte_fields');

    carteOui.addEventListener('change', () => { carteFields.style.display = 'block'; });
    carteNon.addEventListener('change', () => { carteFields.style.display = 'none'; });

    // Affiche / cache le champ "Si autre, préciser"
    const typeMedia = document.getElementById('type_media');
    const autreMediaField = document.getElementById('autre_media_field');

    typeMedia.addEventListener('change', () => {
        if(typeMedia.value === 'Autre'){
            autreMediaField.style.display = 'block';
        } else {
            autreMediaField.style.display = 'none';
        }
    });
</script>
@endsection
