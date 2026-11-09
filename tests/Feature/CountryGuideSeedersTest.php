<?php

use App\Models\Affiliate;
use App\Models\City;
use App\Models\Country;
use Database\Seeders\NorwaySeeder;
use Database\Seeders\SwedenSeeder;
use Database\Seeders\TurkeySeeder;
use Illuminate\Support\Facades\DB;

dataset('guides', [
    'norway' => [NorwaySeeder::class, 'norwegia', 'no', [57.9, 71.2, 4.5, 31.2]],
    'sweden' => [SwedenSeeder::class, 'swedia', 'se', [55.3, 69.1, 10.9, 24.2]],
    'turkey' => [TurkeySeeder::class, 'turki', 'tr', [35.8, 42.2, 25.6, 44.9]],
]);

it('seeds a complete country guide', function (string $seeder, string $slug, string $code, array $box) {
    $this->seed($seeder);

    $country = Country::where('slug', $slug)->firstOrFail();

    expect($country->active)->toBeTrue()
        ->and($country->codes)->toBe($code)
        ->and(file_exists(storage_path('app/public/images/flags/'.$code.'.png')))->toBeTrue();

    foreach (['description', 'short_desc', 'to_see', 'eatdrink', 'shopping', 'others'] as $field) {
        expect($country->{$field})->not->toBe('');
    }

    $count = fn (string $type): int => $country->cities()->where('type', $type)->count();

    expect($count('tourist'))->toBeGreaterThanOrEqual(8)
        ->and($count('shopping'))->toBeGreaterThanOrEqual(4)
        ->and($count('airport'))->toBeGreaterThanOrEqual(5)
        ->and($count('train station'))->toBeGreaterThanOrEqual(5);

    [$minLat, $maxLat, $minLng, $maxLng] = $box;

    $country->cities()->get()->each(function (City $place) use ($minLat, $maxLat, $minLng, $maxLng): void {
        expect((float) $place->latitude)->toBeBetween($minLat, $maxLat)
            ->and((float) $place->longitude)->toBeBetween($minLng, $maxLng);
    });
})->with('guides');

it('does not add booking.com, agoda or scripts to the texts', function (string $seeder, string $slug) {
    $this->seed($seeder);

    $country = Country::where('slug', $slug)->firstOrFail();
    $text = collect(['description', 'short_desc', 'to_see', 'eatdrink', 'shopping', 'others'])->map(fn (string $field): string => $country->{$field})
        ->merge($country->cities()->pluck('attractions'))->implode(' ');

    expect(strtolower($text))->not->toContain('booking.com')->not->toContain('agoda')->not->toContain('<script')->not->toContain('&#');
})->with('guides');

it('can run twice without duplicates and keeps admin edits', function (string $seeder, string $slug) {
    $this->seed($seeder);
    $country = Country::where('slug', $slug)->firstOrFail();
    $places = $country->cities()->count();

    $edited = $country->cities()->where('type', 'tourist')->first();
    $edited->update(['attractions' => '<p>Diedit di admin.</p>']);

    $this->seed($seeder);

    expect(Country::where('slug', $slug)->count())->toBe(1)
        ->and($country->cities()->count())->toBe($places)
        ->and($edited->fresh()->attractions)->toBe('<p>Diedit di admin.</p>');
})->with('guides');

it('serves the country page and place pages but no page for airports', function (string $seeder, string $slug) {
    $this->seed($seeder);

    $country = Country::where('slug', $slug)->firstOrFail();
    $tourist = $country->cities()->where('type', 'tourist')->first();
    $airport = $country->cities()->where('type', 'airport')->first();

    $this->get(route('countries.show', $country))->assertOk()->assertSee($airport->name);
    $this->get(route('places.show', [$country, $tourist]))->assertOk();
    $this->get(route('places.show', [$country, $airport]))->assertStatus(301)->assertRedirect(route('countries.show', $country).'#transportasi');
})->with('guides');

it('writes Klook city and attraction links only when the program exists', function (string $seeder, string $slug) {
    $this->seed($seeder);
    expect(DB::table('affiliate_destinations')->count())->toBe(0);

    $klook = Affiliate::factory()->create(['name' => 'Klook', 'slug' => 'klook'])->id;

    $this->seed($seeder);
    $this->seed($seeder);

    $country = Country::where('slug', $slug)->firstOrFail();
    $rows = DB::table('affiliate_destinations')->where('country_id', $country->id)->where('affiliate_id', $klook);

    expect($rows->where('kind', 'city')->count())->toBeGreaterThanOrEqual(3)
        ->and(DB::table('affiliate_destinations')->where('country_id', $country->id)->where('kind', 'attraction')->count())->toBeGreaterThanOrEqual(4);
})->with('guides');
