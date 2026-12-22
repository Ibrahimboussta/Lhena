<?php



use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MailingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProprieteController;
use App\Http\Controllers\PublishController;
use App\Http\Controllers\ReviewController;
use App\Models\Propritie;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/users/{id}/edit', [\App\Http\Controllers\ProfileController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{id}', [\App\Http\Controllers\ProfileController::class, 'updateUser'])->name('users.update');
});

Route::get('/', [HomeController::class, 'index']);

Route::get('/sitemap.xml', function () {
    $baseUrl = 'https://sorvarent.ma';
    $urls = [
        $baseUrl . '/',
        $baseUrl . '/propriete',
        $baseUrl . '/a-propos',
        $baseUrl . '/contact',
    ];

    $properties = Propritie::query()
        ->where('published', true)
        ->residentialRental()
        ->where(function ($query) {
            $query->whereNull('available_from')
                ->orWhereDate('available_from', '<=', today());
        })
        ->where(function ($query) {
            $query->whereNull('available_until')
                ->orWhereDate('available_until', '>=', today());
        })
        ->get(['id', 'city', 'title']);

    foreach ($properties as $property) {
        $urls[] = $baseUrl . route('proprites.details', ['slug' => $property->slug], false);
    }

    $urls = array_values(array_unique($urls));
    $xml = view('sitemap', compact('urls'))->render();

    return response(ltrim($xml, "\xEF\xBB\xBF \t\n\r\0\x0B"))
        ->header('Content-Type', 'application/xml; charset=UTF-8');
})->name('sitemap');

Route::post('/locale', function (Request $request) {
    $validated = $request->validate([
        'locale' => ['required', 'in:fr,ar'],
        'redirect_to' => ['nullable', 'string', 'max:2048'],
    ]);

    Session::put('locale', $validated['locale']);

    $redirectTo = $validated['redirect_to'] ?? '/';
    if (! str_starts_with($redirectTo, '/') || str_starts_with($redirectTo, '//')) {
        $redirectTo = '/';
    }

    return redirect()->to($redirectTo)->withCookie(cookie('locale', $validated['locale'], 60 * 24 * 365));
})->name('locale.switch');

Route::get('/cgu', function () {
    return view('pages.legal', [
        'title' => 'Conditions générales d’utilisation',
        'documentPath' => resource_path('legal/cgu.md'),
        'otherDocumentRoute' => 'legal.privacy',
        'otherDocumentLabel' => 'Politique de confidentialité',
    ]);
})->name('legal.cgu');

Route::get('/politique-de-confidentialite', function () {
    return view('pages.legal', [
        'title' => 'Politique de confidentialité',
        'documentPath' => resource_path('legal/politique-de-confidentialite.md'),
        'otherDocumentRoute' => 'legal.cgu',
        'otherDocumentLabel' => 'Conditions générales d’utilisation',
    ]);
})->name('legal.privacy');


Route::middleware(['authRegister', 'verified'])->group(function () {
    Route::get('/agency/overview', [ProprieteController::class, 'agencyOverview'])->name('agency.overview');
    Route::get('/dashboard', [ProprieteController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard/{id}/edit', [ProprieteController::class, 'edit'])->name('properties.edit');
    Route::put('/dashboard/{id}', [ProprieteController::class, 'update'])->name('properties.update');
    Route::delete('/dashboard/delete/{id}', [ProprieteController::class, 'destroy'])->name('properties.destroy');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// Redirect old admin URL to the new secure one with rate limiting
Route::get('/lhenadmin', function () {
    return redirect()->route('users');
})->middleware(['throttle:5,1']); // Allow 5 attempts per minute

// Secure admin routes with extremely complex URL
// The admin URL is now: /9x2k8p5q1r7s3t6v0w4y9z2a8b5c1d7e3f6g0h4i9j2k8l5m1n7o3p6q0r4s9t2u8v5w1x7y3z6a0b4c9d2e8f5g1h7i3j6k0l4m9n2o8p5q1r7s3t6v0w4y9z2
Route::prefix('9x2k8p5q1r7s3t6v0w4y9z2a8b5c1d7e3f6g0h4i9j2k8l5m1n7o3p6q0r4s9t2u8v5w1x7y3z6a')
    ->middleware(['admin', 'verified', 'throttle:60,1']) // 60 requests per minute
    ->group(function () {
        Route::get('/overview', [HomeController::class, 'adminOverview'])->name('admin.overview');
        Route::get('/', [HomeController::class, 'users'])->name('users');
        Route::get('/proprites', [HomeController::class, 'proprites'])->name('proprites.admin');
        Route::get('/contacts', [ContactController::class, 'contact'])->name('contacts.admin');
        Route::delete('/contacts/delete/{id}', [ContactController::class, 'destroy'])->name('contacts.destroy');
        Route::delete('/proprites/delete/{id}', [HomeController::class, 'destroy'])->name('properties.admin.destroy');
        Route::get('/emails', [MailingController::class, 'index'])->name('mailing');
        Route::delete('/emails/delete/{id}', [MailingController::class, 'destroy'])->name('mailing.destroy');
        Route::get('/documents-vouchers', function () {
            return view('Admin.vouchers');
        })->name('vouchers.admin');

        // Add a simple health check endpoint that doesn't require auth
        Route::get('/health', function () {
            return response()->json(['status' => 'ok']);
        })->withoutMiddleware(['admin', 'verified']);
    });

// Custom 404 for admin routes to prevent URL guessing
Route::fallback(function (Request $request) {
    $path = $request->path();
    if (str_starts_with($path, 'hashed-admin-')) {
        abort(404, 'Page not found');
    }
    abort(404);
});

Route::get('/propriete', [ProprieteController::class, 'index'])->name('proprites');
Route::get('/propriete/{slug}', [ProprieteController::class, 'details'])->name('proprites.details');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::get('/publier-annonce', [PublishController::class, 'index'])->name('publish');
Route::get('/a-propos', [HomeController::class, 'about'])->name('a-propos');

// Route::post('/proprtie/post', [ProprieteController::class, 'store' ])->name('proprites.store');
Route::post('/contact/submit', [ContactController::class, 'store'])->name('contact.store');
Route::get('/search', [ProprieteController::class, 'search'])->name('properties.search');


Route::post('/emails/post', [MailingController::class, 'store'])->name('mailing.store');



Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('google.redirect');
Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');

Route::post('/reviews', [ReviewController::class, 'store'])->middleware(['auth', 'verified'])->name('reviews.store');



Route::patch('/admin/properties/{id}/toggle', [ProprieteController::class, 'togglePublish'])
    ->middleware(['admin', 'verified'])
    ->name('properties.toggle.publish');


Route::post('/proprtie/post', function (Request $request) {
    $request->validate([
        'title' => 'required|string|max:255',
        'property_type' => 'required|in:appartement,maison,duplex,studio',
        'city' => 'required|string|max:100',
        'neighborhood' => 'nullable|string|max:100',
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
        'available_from' => $request->available_from,
        'available_until' => $request->available_until,
        'amenities' => $request->amenities ? json_encode($request->amenities) : null,
        'slug' => $tempSlug
    ]);

    // Update with final slug
    $finalSlug = \Illuminate\Support\Str::slug($request->city . '-' . $request->title) . '-' . $property->hashed_id;
    $property->update(['slug' => $finalSlug]);

    return redirect()->route('dashboard')->with('success', 'Property added successfully!');
})->middleware(['auth', 'verified'])->name('proprites.store');


require __DIR__ . '/auth.php';
