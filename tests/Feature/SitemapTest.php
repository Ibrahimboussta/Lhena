<?php

use App\Models\Propritie;
use App\Models\User;
use Illuminate\Support\Carbon;

it('serves an XML sitemap containing public pages and published property details only', function () {
    Carbon::setTestNow('2026-05-15');

    $user = User::factory()->create();
    $publishedProperty = Propritie::factory()->create([
        'user_id' => $user->id,
        'published' => true,
        'property_type' => 'appartement',
        'listing_type' => 'À-louer',
        'city' => 'Rabat',
        'title' => 'Sunny Apartment',
        'available_from' => '2026-05-01',
        'available_until' => '2026-05-30',
    ]);

    $unpublishedProperty = Propritie::factory()->create([
        'user_id' => $user->id,
        'published' => false,
        'property_type' => 'appartement',
        'listing_type' => 'À-louer',
    ]);

    $saleProperty = Propritie::factory()->create([
        'user_id' => $user->id,
        'published' => true,
        'property_type' => 'appartement',
        'listing_type' => 'Vente',
    ]);

    $expiredProperty = Propritie::factory()->create([
        'user_id' => $user->id,
        'published' => true,
        'property_type' => 'appartement',
        'listing_type' => 'À-louer',
        'available_from' => '2026-05-01',
        'available_until' => '2026-05-14',
    ]);

    $futureProperty = Propritie::factory()->create([
        'user_id' => $user->id,
        'published' => true,
        'property_type' => 'appartement',
        'listing_type' => 'À-louer',
        'available_from' => '2026-05-16',
        'available_until' => '2026-05-30',
    ]);

    $undatedProperty = Propritie::factory()->create([
        'user_id' => $user->id,
        'published' => true,
        'property_type' => 'appartement',
        'listing_type' => 'À-louer',
        'available_from' => null,
        'available_until' => null,
    ]);

    $response = $this->get('/sitemap.xml');
    Carbon::setTestNow();

    $response->assertOk()
        ->assertHeader('Content-Type', 'application/xml; charset=UTF-8');

    $content = $response->getContent();

    expect(str_starts_with($content, '<?xml'))->toBeTrue()
        ->and(substr_count($content, '<?xml'))->toBe(1);

    $xml = simplexml_load_string($content);

    expect($xml)->not->toBeFalse();

    $locations = [];
    foreach ($xml->children('http://www.sitemaps.org/schemas/sitemap/0.9')->url as $url) {
        $locations[] = (string) $url->loc;
    }

    expect($locations)->toContain(
        'https://sorvarent.ma/',
        'https://sorvarent.ma/propriete',
        'https://sorvarent.ma/a-propos',
        'https://sorvarent.ma/contact',
        'https://sorvarent.ma/propriete/' . $publishedProperty->slug,
        'https://sorvarent.ma/propriete/' . $undatedProperty->slug,
    )->toHaveCount(6);

    expect($locations)->not->toContain(
        'https://sorvarent.ma/propriete/' . $unpublishedProperty->slug,
        'https://sorvarent.ma/propriete/' . $saleProperty->slug,
        'https://sorvarent.ma/propriete/' . $expiredProperty->slug,
        'https://sorvarent.ma/propriete/' . $futureProperty->slug,
    );

    expect(count($locations))->toBe(count(array_unique($locations)));
});

it('references the sitemap from robots.txt', function () {
    expect(file_get_contents(public_path('robots.txt')))
        ->toContain('Sitemap: https://sorvarent.ma/sitemap.xml');
});
