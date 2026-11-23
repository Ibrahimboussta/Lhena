@extends('layouts.index')
@section('title', 'Modifier la propriété')

@section('content')
@php
    $currentPhotos = json_decode($property->photos, true) ?? [];
    $keptPhotos = old('keep_photos', $currentPhotos);
    $keptPhotos = is_array($keptPhotos) ? $keptPhotos : $currentPhotos;
    $selectedAmenities = old('amenities', json_decode($property->amenities, true) ?? []);
    $selectedAmenities = is_array($selectedAmenities) ? $selectedAmenities : [];
    $amenities = [
        'Climatisation' => __('ui.amenity_air_conditioning'),
        'Chauffage' => __('ui.amenity_heating'),
        'Meublé' => __('ui.amenity_furnished'),
        'Cuisine équipée' => __('ui.amenity_equipped_kitchen'),
        'Cheminée' => __('ui.amenity_fireplace'),
        'Double vitrage' => __('ui.amenity_double_glazing'),
        'Eau chaude' => __('ui.amenity_hot_water'),
        'Balcon' => __('ui.amenity_balcony'),
        'Terrasse' => __('ui.amenity_terrace'),
        'Jardin' => __('ui.amenity_garden'),
        'Piscine' => __('ui.amenity_pool'),
        'Vue panoramique' => __('ui.amenity_panorama'),
        'Barbecue' => __('ui.amenity_barbecue'),
        'Sécurité 24/7' => __('ui.amenity_security'),
        'Caméras de surveillance' => __('ui.amenity_security_cameras'),
        'Interphone' => __('ui.amenity_intercom'),
        'Gardien' => __('ui.amenity_guard'),
        'Ascenseur' => __('ui.amenity_elevator'),
        'Parking' => __('ui.amenity_parking'),
        'Garage' => __('ui.amenity_garage'),
        'Cave / Débarras' => __('ui.amenity_storage_room'),
        'Accès PMR' => __('ui.amenity_accessible'),
        'Concierge' => __('ui.amenity_concierge'),
        'WiFi' => __('ui.amenity_wifi'),
        'Fibre optique' => __('ui.amenity_fiber'),
        'TV' => __('ui.amenity_tv'),
        'Satellite' => __('ui.amenity_satellite'),
        'Salle de sport' => __('ui.amenity_gym'),
        'Aire de jeux' => __('ui.amenity_playground'),
        'Spa / Hammam' => __('ui.amenity_spa'),
        'Laverie' => __('ui.amenity_laundry'),
        'Animaux acceptés' => __('ui.amenity_pets'),
    ];
@endphp

<style>
    .property-edit-page { background: #f3faf6; }
    .property-edit-card { border: 1px solid #e4eee8; box-shadow: 0 3px 14px rgba(30, 65, 48, .045); }
    .property-edit-label { color: #34443b; font-size: .68rem; font-weight: 600; letter-spacing: .035em; text-transform: uppercase; }
    .property-edit-input { width: 100%; border: 1px solid #dfe9e3; border-radius: .55rem; background: #fff; padding: .68rem .8rem; color: #25372e; font-size: .8rem; }
    .property-edit-input:focus { border-color: #9c6128; outline: 2px solid rgba(156, 97, 40, .12); }
    .property-edit-section-title { font-family: Georgia, serif; color: #26382e; }
    .property-edit-photo[draggable="true"] { cursor: grab; }
    .property-edit-photo.is-dragging { opacity: .45; }
    .property-edit-submit { display: inline-flex; flex: 0 0 auto; align-items: center; justify-content: center; white-space: nowrap; border-radius: .5rem; background: #9c6128; padding: .625rem 1.5rem; color: #fff; font-size: .875rem; font-weight: 600; }
    .property-edit-submit:hover { background: #835020; }
</style>

<main class="property-edit-page min-h-screen pt-24 pb-16">
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
        <div class="mb-7 flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="mb-2 text-xs text-gray-500">
                    <a href="{{ route('dashboard') }}" class="hover:text-[#0b3b31]">{{ __('ui.dashboard') }}</a>
                    <span class="mx-2">/</span>{{ __('ui.properties') }}
                    <span class="mx-2">/</span><span class="text-[#9c6128]">{{ $property->hashed_id }}</span>
                </p>
                <h1 class="property-edit-section-title text-3xl font-semibold">Modifier la propriété</h1>
                <p class="mt-1 text-sm text-gray-500">Mettez à jour les détails, les équipements, le tarif et les photos de votre annonce.</p>
            </div>
            <span class="rounded-full bg-white px-4 py-2 text-xs text-gray-600 shadow-sm">
                <span class="mr-2 inline-block h-2 w-2 rounded-full bg-emerald-500"></span>
                {{ $property->published ? 'Annonce en ligne' : 'Annonce en attente' }}
            </span>
        </div>

        <form action="{{ route('properties.update', $property->id) }}" method="POST" enctype="multipart/form-data" id="property-edit-form" class="space-y-5">
            @csrf
            @method('PUT')

            @if ($errors->any())
                <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700" role="alert">
                    <p class="mb-2 font-semibold">Veuillez corriger les erreurs suivantes :</p>
                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section class="property-edit-card rounded-xl bg-white p-5 sm:p-7">
                <div class="mb-6 flex items-start justify-between border-b border-[#edf2ee] pb-4">
                    <div class="flex gap-3">
                        <span class="rounded-md bg-[#fbf4eb] px-2 py-1 text-xs font-semibold text-[#9c6128]">01</span>
                        <div>
                            <h2 class="property-edit-section-title text-lg">Informations principales &amp; typologie</h2>
                            <p class="text-xs text-gray-500">Titre de présentation et localisation générale</p>
                        </div>
                    </div>
                    <span class="rounded-full bg-[#fbf4eb] px-3 py-1 text-[10px] text-[#9c6128]">Champs obligatoires *</span>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="title" class="property-edit-label mb-2 block">Titre d'exception de l'annonce *</label>
                        <input id="title" name="title" type="text" value="{{ old('title', $property->title) }}" class="property-edit-input" maxlength="255" required>
                    </div>
                    <div>
                        <label for="property_type" class="property-edit-label mb-2 block">Type de propriété *</label>
                        <select id="property_type" name="property_type" class="property-edit-input" required>
                            @foreach (['appartement' => 'Appartement', 'maison' => 'Maison', 'duplex' => 'Duplex', 'studio' => 'Studio'] as $value => $label)
                                <option value="{{ $value }}" {{ strtolower(old('property_type', $property->property_type)) === $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="city" class="property-edit-label mb-2 block">Ville *</label>
                        <input id="city" name="city" type="text" value="{{ old('city', $property->city) }}" class="property-edit-input" maxlength="100" required>
                    </div>
                    <div>
                        <label for="neighborhood" class="property-edit-label mb-2 block">Quartier *</label>
                        <input id="neighborhood" name="neighborhood" type="text" value="{{ old('neighborhood', $property->neighborhood) }}" class="property-edit-input" maxlength="100" required>
                    </div>
                    <div>
                        <label for="address" class="property-edit-label mb-2 block">Adresse exacte *</label>
                        <input id="address" name="address" type="text" value="{{ old('address', $property->address) }}" class="property-edit-input" maxlength="255" required>
                    </div>
                </div>
            </section>

            <section class="property-edit-card rounded-xl bg-white p-5 sm:p-7">
                <div class="mb-5 flex gap-3 border-b border-[#edf2ee] pb-4">
                    <span class="rounded-md bg-[#fbf4eb] px-2 py-1 text-xs font-semibold text-[#9c6128]">02</span>
                    <div>
                        <h2 class="property-edit-section-title text-lg">Dimensions &amp; spécifications</h2>
                        <p class="text-xs text-gray-500">Capacité d'accueil et équipements de la propriété</p>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                    <div>
                        <label for="surface" class="property-edit-label mb-2 block">Surface (m²)</label>
                        <input id="surface" name="surface" type="number" min="0" step="1" value="{{ old('surface', $property->surface) }}" class="property-edit-input">
                    </div>
                    <div>
                        <label for="bedrooms" class="property-edit-label mb-2 block">Suites &amp; chambres *</label>
                        <input id="bedrooms" name="bedrooms" type="number" min="0" step="1" value="{{ old('bedrooms', $property->bedrooms) }}" class="property-edit-input" required>
                    </div>
                    <div>
                        <label for="bathrooms" class="property-edit-label mb-2 block">Salles de bain *</label>
                        <input id="bathrooms" name="bathrooms" type="number" min="0" step="1" value="{{ old('bathrooms', $property->bathrooms) }}" class="property-edit-input" required>
                    </div>
                    <div>
                        <label class="property-edit-label mb-2 block">Type d'annonce</label>
                        <div class="property-edit-input bg-[#f7faf8] text-gray-600">Location</div>
                    </div>
                </div>

                <div class="mt-5 border-t border-[#edf2ee] pt-5">
                    <p class="property-edit-label mb-3">Équipements et services inclus</p>
                    <div class="grid grid-cols-2 gap-2 sm:grid-cols-3 lg:grid-cols-4">
                        @foreach ($amenities as $value => $label)
                            <label class="flex cursor-pointer items-center gap-2 rounded-lg border border-[#e6eee9] px-3 py-2 text-xs text-gray-700 hover:bg-[#f5faf7]">
                                <input type="checkbox" name="amenities[]" value="{{ $value }}" class="rounded border-gray-300 text-[#0b3b31] focus:ring-[#0b3b31]" {{ in_array($value, $selectedAmenities, true) ? 'checked' : '' }}>
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="property-edit-card rounded-xl bg-white p-5 sm:p-7">
                <div class="mb-5 flex gap-3 border-b border-[#edf2ee] pb-4">
                    <span class="rounded-md bg-[#fbf4eb] px-2 py-1 text-xs font-semibold text-[#9c6128]">03</span>
                    <div>
                        <h2 class="property-edit-section-title text-lg">Tarification &amp; contact de réservation</h2>
                        <p class="text-xs text-gray-500">Mode de facturation et coordination avec les gestionnaires</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <fieldset>
                        <legend class="property-edit-label mb-2 block">Type de facturation</legend>
                        <div class="grid grid-cols-3 gap-2">
                            @foreach (['nuit' => 'Par nuitée', 'mois' => 'Par mois', 'an' => 'Par année'] as $value => $label)
                                <label class="cursor-pointer rounded-lg border border-[#e1eae4] px-2 py-3 text-center text-xs has-[:checked]:border-[#9c6128] has-[:checked]:bg-[#fbf4eb]">
                                    <input type="radio" name="price_type" value="{{ $value }}" class="sr-only" {{ old('price_type', $property->price_type) === $value ? 'checked' : '' }}>
                                    {{ $label }}
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                    <div>
                        <label for="price" class="property-edit-label mb-2 block">Prix *</label>
                        <div class="flex overflow-hidden rounded-lg border border-[#dfe9e3] focus-within:border-[#9c6128]">
                            <input id="price" name="price" type="number" min="0" step="0.01" value="{{ old('price', $property->price) }}" class="min-w-0 flex-1 border-0 px-3 py-2.5 text-sm focus:ring-0" required>
                            <span class="bg-[#f7faf8] px-3 py-2.5 text-xs text-gray-500">MAD</span>
                        </div>
                    </div>
                    <div class="lg:col-span-2">
                        <label for="contact_phone" class="property-edit-label mb-2 block">Téléphone de contact *</label>
                        <input id="contact_phone" name="contact_phone" type="tel" value="{{ old('contact_phone', $property->contact_phone) }}" class="property-edit-input" maxlength="20" required>
                    </div>
                    <div>
                        <label for="available_from" class="property-edit-label mb-2 block">Disponible à partir du</label>
                        <input id="available_from" name="available_from" type="date" value="{{ old('available_from', $property->available_from ? \Illuminate\Support\Carbon::parse($property->available_from)->format('Y-m-d') : '') }}" class="property-edit-input">
                    </div>
                    <div>
                        <label for="available_until" class="property-edit-label mb-2 block">Disponible jusqu'au</label>
                        <input id="available_until" name="available_until" type="date" value="{{ old('available_until', $property->available_until ? \Illuminate\Support\Carbon::parse($property->available_until)->format('Y-m-d') : '') }}" class="property-edit-input">
                    </div>
                </div>
            </section>

            <section class="property-edit-card rounded-xl bg-white p-5 sm:p-7">
                <div class="mb-5 flex items-center justify-between border-b border-[#edf2ee] pb-4">
                    <div class="flex gap-3">
                        <span class="rounded-md bg-[#fbf4eb] px-2 py-1 text-xs font-semibold text-[#9c6128]">04</span>
                        <div>
                            <h2 class="property-edit-section-title text-lg">Description architecturale &amp; expérience</h2>
                            <p class="text-xs text-gray-500">Présentez les matériaux, les volumes et l'ambiance</p>
                        </div>
                    </div>
                    <span class="text-xs text-gray-500">Français</span>
                </div>
                <label for="description" class="property-edit-label mb-2 block">Texte de présentation</label>
                <textarea id="description" name="description" rows="6" class="property-edit-input resize-y" maxlength="10000" placeholder="Décrivez votre propriété...">{{ old('description', $property->description) }}</textarea>
                <p class="mt-2 text-xs text-gray-500">Décrivez l'histoire du quartier, les équipements et les commodités à proximité.</p>
            </section>

            <section class="property-edit-card rounded-xl bg-white p-5 sm:p-7">
                <div class="mb-5 flex items-center justify-between border-b border-[#edf2ee] pb-4">
                    <div class="flex gap-3">
                        <span class="rounded-md bg-[#fbf4eb] px-2 py-1 text-xs font-semibold text-[#9c6128]">05</span>
                        <div>
                            <h2 class="property-edit-section-title text-lg">Galerie photographique &amp; médias</h2>
                            <p class="text-xs text-gray-500">Ajoutez des photos ou retirez celles qui ne sont plus pertinentes</p>
                        </div>
                    </div>
                    <span class="rounded-full bg-[#edf6f0] px-3 py-1 text-xs text-[#315d45]" id="photo-count">{{ count($keptPhotos) }} photo(s)</span>
                </div>

                <label for="photos" class="block cursor-pointer rounded-xl border-2 border-dashed border-[#cbded1] bg-[#f8fcf9] px-5 py-8 text-center hover:border-[#9c6128]">
                    <span class="mx-auto mb-3 flex h-10 w-10 items-center justify-center rounded-full bg-white text-xl text-[#9c6128] shadow-sm" aria-hidden="true">↑</span>
                    <span class="block text-sm font-medium text-gray-700">Glissez vos photos ici ou <span class="text-[#9c6128] underline">parcourez vos fichiers</span></span>
                    <span class="mt-1 block text-xs text-gray-500">JPG, PNG, GIF ou WEBP — maximum 20 Mo par photo et 10 photos au total.</span>
                    <input id="photos" name="photos[]" type="file" accept="image/jpeg,image/png,image/gif,image/webp" multiple class="sr-only">
                </label>
                <p id="photo-error" class="mt-2 hidden text-sm text-red-600" role="alert"></p>

                <div id="photo-gallery" class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
                    @foreach ($keptPhotos as $photo)
                        <figure class="property-edit-photo group relative overflow-hidden rounded-lg border border-[#e4eee8]" draggable="true">
                            <img src="{{ asset('storage/' . $photo) }}" alt="Photo de la propriété" class="h-32 w-full object-cover">
                            <input type="hidden" name="keep_photos[]" value="{{ $photo }}">
                            <figcaption class="flex items-center justify-between bg-white px-2 py-2 text-[10px] text-gray-600">
                                <span>Photo actuelle <span class="cursor-grab text-gray-400" aria-label="Déplacer la photo">↕</span></span>
                                <button type="button" class="remove-photo rounded px-2 py-1 text-red-600 hover:bg-red-50" aria-label="Retirer cette photo">Retirer</button>
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
                <div id="new-photo-preview" class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5"></div>
                <p class="mt-3 text-xs text-gray-500">Faites glisser les photos actuelles pour changer leur ordre. La première sera la photo principale.</p>
            </section>

            <div class="property-edit-card sticky bottom-3 flex flex-col gap-3 rounded-xl bg-white p-4 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-xs text-gray-500"><span class="mr-2 inline-block h-2 w-2 rounded-full bg-emerald-500"></span>Toutes les modifications seront enregistrées sur votre annonce.</p>
                <div class="flex flex-col-reverse gap-2 sm:flex-row">
                    <a href="{{ route('dashboard') }}" class="rounded-lg border border-[#e1eae4] px-5 py-2.5 text-center text-sm text-gray-700 hover:bg-gray-50">Annuler</a>
                    @if ($property->published)
                        <a href="{{ route('proprites.details', $property->slug) }}" target="_blank" rel="noopener" class="rounded-lg border border-[#e1eae4] px-5 py-2.5 text-center text-sm text-gray-700 hover:bg-gray-50">Aperçu public</a>
                    @endif
                    <button type="submit" class="property-edit-submit">Mettre à jour la propriété <span class="ml-2">→</span></button>
                </div>
            </div>
        </form>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const fileInput = document.getElementById('photos');
    const gallery = document.getElementById('photo-gallery');
    const preview = document.getElementById('new-photo-preview');
    const countLabel = document.getElementById('photo-count');
    const errorLabel = document.getElementById('photo-error');

    const updatePhotoCount = function () {
        const total = gallery.querySelectorAll('input[name="keep_photos[]"]').length + fileInput.files.length;
        countLabel.textContent = total + ' photo(s)';
    };

    gallery.addEventListener('click', function (event) {
        const button = event.target.closest('.remove-photo');
        if (button) {
            button.closest('.property-edit-photo').remove();
            updatePhotoCount();
        }
    });

    let draggedPhoto = null;
    gallery.addEventListener('dragstart', function (event) {
        draggedPhoto = event.target.closest('.property-edit-photo');
        if (draggedPhoto) draggedPhoto.classList.add('is-dragging');
    });
    gallery.addEventListener('dragend', function () {
        if (draggedPhoto) draggedPhoto.classList.remove('is-dragging');
        draggedPhoto = null;
    });
    gallery.addEventListener('dragover', function (event) {
        event.preventDefault();
        const target = event.target.closest('.property-edit-photo');
        if (!draggedPhoto || !target || target === draggedPhoto) return;
        const bounds = target.getBoundingClientRect();
        const after = event.clientY > bounds.top + bounds.height / 2;
        gallery.insertBefore(draggedPhoto, after ? target.nextSibling : target);
    });

    fileInput.addEventListener('change', function () {
        const selectedFiles = Array.from(fileInput.files);
        const retainedCount = gallery.querySelectorAll('input[name="keep_photos[]"]').length;
        if (retainedCount + selectedFiles.length > 10) {
            fileInput.value = '';
            preview.innerHTML = '';
            errorLabel.textContent = 'Vous pouvez enregistrer 10 photos au maximum. Retirez des photos actuelles ou sélectionnez-en moins.';
            errorLabel.classList.remove('hidden');
            updatePhotoCount();
            return;
        }

        errorLabel.classList.add('hidden');
        preview.innerHTML = '';
        selectedFiles.forEach(function (file, index) {
            const card = document.createElement('figure');
            card.className = 'relative overflow-hidden rounded-lg border border-[#e4eee8]';
            const image = document.createElement('img');
            image.src = URL.createObjectURL(file);
            image.alt = 'Nouvelle photo sélectionnée';
            image.className = 'h-32 w-full object-cover';
            const caption = document.createElement('figcaption');
            caption.className = 'flex items-center justify-between bg-white px-2 py-2 text-[10px] text-gray-600';
            const name = document.createElement('span');
            name.textContent = file.name;
            name.className = 'truncate pr-2';
            const remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'remove-new-photo rounded px-2 py-1 text-red-600 hover:bg-red-50';
            remove.dataset.index = String(index);
            remove.textContent = 'Retirer';
            caption.append(name, remove);
            card.append(image, caption);
            preview.appendChild(card);
        });
        updatePhotoCount();
    });

    preview.addEventListener('click', function (event) {
        const button = event.target.closest('.remove-new-photo');
        if (!button) return;
        const files = Array.from(fileInput.files);
        files.splice(Number(button.dataset.index), 1);
        const transfer = new DataTransfer();
        files.forEach(function (file) { transfer.items.add(file); });
        fileInput.files = transfer.files;
        fileInput.dispatchEvent(new Event('change'));
    });
});
</script>
@endsection
