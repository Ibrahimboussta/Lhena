<?php

namespace App\Http\Controllers;

use App\Models\Propritie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProprieteController extends Controller
{
    public function index()
    {
        // Show only published rental homes on the website.
        $properties = Propritie::where('published', true)
            ->residentialRental()
            ->latest()
            ->paginate(12);

        return view('pages.proprietes', compact('properties'));
    }


    public function details($slug)
    {
        // Extract the hashed ID from the slug (it's the last part after the last dash)
        $parts = explode('-', $slug);
        $hash = end($parts);

        // Decode the hash to get the actual ID
        $id = Propritie::decodeHash($hash);
        if (!$id) {
            abort(404);
        }

        // Fetch exact property with its reviews + user
        $property = Propritie::with('reviews.user')
            ->where('published', true)
            ->residentialRental()
            ->findOrFail($id);

        // Verify the slug matches to prevent URL manipulation
        if ($property->slug !== $slug) {
            return redirect()->route('proprites.details', $property->slug);
        }

        $photos = json_decode($property->photos);

        // ✅ Fetch latest properties but exclude the current one
        $properties = Propritie::where('published', true)
            ->residentialRental()
            ->where('id', '!=', $id)
            ->latest()
            ->paginate(6);

        return view('pages.proprietesDetails', compact('property', 'photos', 'properties'));
    }




    public function dashboard()
    {
        $userProperties = Propritie::where('user_id', Auth::id());
        $stats = [
            'all' => (clone $userProperties)->count(),
            'published' => (clone $userProperties)->where('published', true)->count(),
            'pending' => (clone $userProperties)->where('published', false)->count(),
        ];
        $properties = $userProperties
            ->with('user:id,name')
            ->latest()
            ->paginate(9);

        return view('dashboard', compact('properties', 'stats'));
    }

    public function agencyOverview()
    {
        $userId = Auth::id();
        $stats = [
            'properties' => Propritie::where('user_id', $userId)->count(),
            'published' => Propritie::where('user_id', $userId)->where('published', true)->count(),
            'pending' => Propritie::where('user_id', $userId)->where('published', false)->count(),
        ];
        $recentProperties = Propritie::where('user_id', $userId)
            ->latest()
            ->take(4)
            ->get();

        return view('agency.overview', compact('stats', 'recentProperties'));
    }

    public function store(Request $request)
    {
        // Valid


        // Validate the form fields
        $request->validate([
            'title' => 'required|string|max:255',
            'property_type' => 'required|in:appartement,maison,duplex,studio',
            'city' => 'required|string|max:100',
            'neighborhood' => 'required|string|max:100',
            'address' => 'required|string|max:255',
            'surface' => 'nullable|numeric|min:0',
            'bedrooms' => 'required|integer|min:0',
            'bathrooms' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'price_type' => 'nullable|string|in:nuit,mois,an',
            'contact_phone' => 'required|string|max:20',
            'description' => 'nullable|string',
            'photos.*' => 'image|mimes:jpeg,png,jpg,gif,svg,webp,ico,bmp,tiff,webm|max:20480', // Max 20MB per image
            'photos' => 'required|array|max:10', // Max 10 images
            'listing_type' => 'required|array|size:1',
            'listing_type.*' => 'required|in:À-louer',
            'available_from' => 'nullable|date|after_or_equal:today',
            'available_until' => 'nullable|date|after_or_equal:available_from',
        ]);


        // Check if the user is authenticated
        // Get the authenticated user
        $user = Auth::user();

        // Handle file uploads (photos)
        $photos = [];
        foreach ($request->file('photos') as $photo) {
            // Store photo in the public storage and get the path
            $path = $photo->store('properties', 'public');
            $photos[] = $path;
        }

        // Generate temporary slug
        $tempSlug = \Illuminate\Support\Str::slug($request->city . '-' . $request->title) . '-temp-' . time();

        // Create property first
        $property = Propritie::create([
            'user_id' => $user->id,  // Associate the property with the authenticated user
            'title' => $request->title,
            'property_type' => $request->property_type,
            'city' => $request->city,
            'neighborhood' => $request->neighborhood,
            'address' => $request->address,
            'surface' => $request->surface,
            'bedrooms' => $request->bedrooms,
            'bathrooms' => $request->bathrooms,
            'price' => $request->price,
            'price_type' => $request->price_type ?: null, // Store NULL if empty
            'contact_phone' => $request->contact_phone,
            'description' => $request->description,
            'photos' => json_encode($photos),
            'listing_type' => implode(',', $request->listing_type),
            'available_from' => $request->available_from ?: null,
            'available_until' => $request->available_until ?: null,
            'amenities' => $request->amenities ? json_encode($request->amenities) : null,
            'slug' => $tempSlug
        ]);

        // Update with final slug
        $finalSlug = \Illuminate\Support\Str::slug($request->city . '-' . $request->title) . '-' . $property->hashed_id;
        $property->update(['slug' => $finalSlug]);

        return redirect()->route('dashboard')->with('success', __('ui.property_added'));

        // Create a new property entry and associate it with the authenticated user
    }


    public function destroy($id)
    {
        // Find the property by ID
        $propritie = Propritie::findOrFail($id);

        // Check ownership or if the user is an admin
        $user = Auth::user();

        if ($propritie->user_id === $user->id || $user->role === 'admin') {
            // Only delete the property that matches the ID
            $propritie->delete();

            return redirect()->route('dashboard')->with('success', __('ui.property_deleted'));
        }

        // Unauthorized action if not the owner or admin
        abort(403, 'Unauthorized action.');
    }


    public function search(Request $request)
    {
        $query = $request->input('query');
        $propertyType = $request->input('property_type');
        $quartier = $request->input('quartier');
        $ville = $request->input('ville');

        $properties = Propritie::query()
            ->where('published', true)
            ->residentialRental();

        // 🔍 Search by title/address
        if ($query) {
            $properties->where(function ($q) use ($query) {
                $q->where('title', 'like', "%$query%")
                    ->orWhere('address', 'like', "%$query%");
            });
        }

        // 🏠 Property type
        if ($propertyType) {
            $properties->where('property_type', $propertyType);
        }

        // 📍 Quartier
        if ($quartier) {
            $properties->where('neighborhood', $quartier);
        }

        // 🏙 Ville
        if ($ville) {
            $properties->where('city', $ville);
        }

        $minPrice = $request->input('min_price');
        $maxPrice = $request->input('max_price');

        if ($minPrice !== null && $maxPrice !== null) {
            $properties->whereBetween('price', [(float) $minPrice, (float) $maxPrice]);
        } elseif ($minPrice !== null) {
            $properties->where('price', '>=', (float) $minPrice);
        } elseif ($maxPrice !== null) {
            $properties->where('price', '<=', (float) $maxPrice);
        }




        // 📅 Availability filter (from → to)
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');

        if ($fromDate && $toDate) {
            $properties->where(function ($q) use ($fromDate, $toDate) {
                $q->where('available_from', '<=', $fromDate)
                    ->where(function ($q2) use ($toDate) {
                        $q2->whereNull('available_until')
                            ->orWhere('available_until', '>=', $toDate);
                    });
            });
        }

        $properties = $properties->paginate(12);

        return view('pages.proprietes', compact('properties'));
    }


    public function togglePublish($id)
    {
        $property = Propritie::findOrFail($id);

        // Toggle publish status
        $property->published = !$property->published;
        $property->save();

        return redirect()->back()->with('success', __('ui.property_status_updated'));
    }

    public function edit($id)
    {
        $property = Propritie::findOrFail($id);

        // Check ownership or if the user is an admin
        $user = Auth::user();
        if ($property->user_id !== $user->id && $user->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        return view('edit-propriete', compact('property'));
    }

    public function update(Request $request, $id)
    {
        // Find the property by ID
        $property = Propritie::findOrFail($id);

        // Check ownership or if the user is an admin
        $user = Auth::user();
        if ($property->user_id !== $user->id && $user->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $currentPhotos = json_decode($property->photos, true) ?? [];

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'property_type' => 'required|in:appartement,maison,duplex,studio',
            'city' => 'required|string|max:100',
            'neighborhood' => 'required|string|max:100',
            'address' => 'required|string|max:255',
            'surface' => 'nullable|numeric|min:0',
            'bedrooms' => 'required|integer|min:0',
            'bathrooms' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'price_type' => 'nullable|string|in:nuit,mois,an',
            'contact_phone' => 'required|string|max:20',
            'description' => 'nullable|string',
            'amenities' => 'nullable|array',
            'amenities.*' => 'string|max:100',
            'available_from' => 'nullable|date',
            'available_until' => 'nullable|date|after_or_equal:available_from',
            'keep_photos' => 'nullable|array|max:10',
            'keep_photos.*' => ['required', 'string', 'distinct', Rule::in($currentPhotos)],
            'photos' => 'nullable|array|max:10',
            'photos.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:20480',
        ]);

        $photosToKeep = $validated['keep_photos'] ?? [];
        $newPhotos = $request->file('photos', []);
        $totalPhotoCount = count($photosToKeep) + count($newPhotos);

        if ($totalPhotoCount < 1 || $totalPhotoCount > 10) {
            throw ValidationException::withMessages([
                'photos' => 'Conservez ou ajoutez entre 1 et 10 photos au total.',
            ]);
        }

        $removedPhotos = array_values(array_diff($currentPhotos, $photosToKeep));
        $storedPhotos = [];
        foreach ($newPhotos as $photo) {
            $storedPhotos[] = $photo->store('properties', 'public');
        }

        $property->fill([
            'title' => $validated['title'],
            'property_type' => $validated['property_type'],
            'city' => $validated['city'],
            'neighborhood' => $validated['neighborhood'],
            'address' => $validated['address'],
            'surface' => $validated['surface'] ?? null,
            'bedrooms' => $validated['bedrooms'],
            'bathrooms' => $validated['bathrooms'],
            'price' => $validated['price'],
            'price_type' => $validated['price_type'] ?? null,
            'contact_phone' => $validated['contact_phone'],
            'description' => $validated['description'] ?? null,
            'amenities' => ! empty($validated['amenities']) ? json_encode($validated['amenities']) : null,
            'available_from' => $validated['available_from'] ?? null,
            'available_until' => $validated['available_until'] ?? null,
            'photos' => json_encode(array_merge($photosToKeep, $storedPhotos)),
        ]);
        $property->save();

        if ($removedPhotos !== []) {
            Storage::disk('public')->delete($removedPhotos);
        }

        return redirect()->route('dashboard')->with('success', __('ui.property_updated'));
    }
}
