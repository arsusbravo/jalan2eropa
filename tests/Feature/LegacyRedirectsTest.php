<?php

use App\Models\City;
use App\Models\Country;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

beforeEach(function () {
    $this->britain = Country::factory()->create(['name' => 'Inggris Raya', 'slug' => 'inggris-raya']);
    $this->austria = Country::factory()->create(['name' => 'Austria', 'slug' => 'austria']);
});

dataset('static redirects', [
    '/cari-hotel' => ['/cari-hotel', '/pesan'],
    '/cari-hotel.htm' => ['/cari-hotel.htm', '/pesan'],
    '/hotel-rate' => ['/hotel-rate', '/pesan'],
    '/paket-tour' => ['/paket-tour', '/pesan'],
    '/paket-tour/5' => ['/paket-tour/5', '/pesan'],
    '/paket-tour/seminggu-6-hari' => ['/paket-tour/seminggu-6-hari', '/pesan'],
    '/rancang-wisata-eropa.htm' => ['/rancang-wisata-eropa.htm', '/pesan'],
    '/planner' => ['/planner', '/route-planner'],
    '/home.htm' => ['/home.htm', '/'],
    '/beranda.htm' => ['/beranda.htm', '/'],
    '/contact' => ['/contact', '/'],
    '/eropa.htm' => ['/eropa.htm', '/negara'],
    '/transportasi.htm' => ['/transportasi.htm', '/tips/transportasi'],
    '/info.htm' => ['/info.htm', '/tips/info'],
    '/visa.htm' => ['/visa.htm', '/tips/visa'],
    '/tips-jalan2eropa.htm' => ['/tips-jalan2eropa.htm', '/tips'],
]);

it('permanently redirects old fixed URLs', function (string $from, string $to) {
    $this->get($from)->assertStatus(301)->assertRedirect(url($to));
})->with('static redirects');

it('redirects old hotel search pages to the booking page of the country', function (string $from) {
    $this->get($from)->assertStatus(301)->assertRedirect(route('pesan', ['negara' => 'inggris-raya']));
})->with([
    '/cari-hotel/inggris-raya',
    '/cari-hotel/Inggris%20Raya',
    '/cari-hotel/country-6/inggris-raya.htm',
]);

it('redirects old hotel pages by the country of the hotel and falls back to the booking page', function () {
    DB::table('hotels')->insert(['id' => 435, 'name' => 'Hotel Schloss Weikersdorf', 'country_id' => $this->austria->id] + hotelDefaults());

    foreach (['/hotel/435', '/cari-hotel/austria/435', '/cari-hotel/Austria/435', '/cari-hotel/hotel-435/hotel-schloss-weikersdorf.htm'] as $url) {
        $this->get($url)->assertStatus(301)->assertRedirect(route('pesan', ['negara' => 'austria']));
    }

    $this->get('/hotel/999999')->assertStatus(301)->assertRedirect(route('pesan'));
});

it('redirects the old .htm country pages to the country page with the section', function () {
    $this->get('/eropa/6/inggris-raya.htm')->assertStatus(301)->assertRedirect(route('countries.show', $this->britain));
    $this->get('/eropa/8/inggris-raya_makan-minum.htm')->assertStatus(301)->assertRedirect(route('countries.show', $this->britain).'#kuliner');
    $this->get('/eropa/8/inggris-raya_belanja.htm')->assertStatus(301)->assertRedirect(route('countries.show', $this->britain).'#belanja');
    $this->get('/eropa/999/niet-bestaand.htm')->assertNotFound();
});

it('redirects the old country section pages to the sections of the country page', function (string $section, string $anchor) {
    $this->get('/negara/inggris-raya/'.$section)->assertStatus(301)->assertRedirect(route('countries.show', $this->britain).'#'.$anchor);
})->with([
    ['atraksi', 'dilihat'],
    ['makan-minum', 'kuliner'],
    ['belanja', 'belanja'],
    ['lain-lain', 'lainnya'],
    ['tempat-menarik', 'tempat'],
]);

it('still serves real places and redirects removed places to the country page', function () {
    City::factory()->for($this->britain)->create(['slug' => 'big-ben', 'type' => 'tourist']);

    $this->get('/negara/inggris-raya/big-ben')->assertOk();
    $this->get('/negara/inggris-raya/le-bon-marche-paris')->assertStatus(301)->assertRedirect(route('countries.show', $this->britain));
    $this->get('/negara/bestaat-niet/big-ben')->assertNotFound();
});

it('shows a friendly 404 page', function () {
    $this->get('/phpMyAdmin/index.php')->assertNotFound()->assertSee('Halaman tidak ditemukan')->assertSee('Inggris Raya');
});

/**
 * Required legacy columns of the hotels table.
 *
 * @return array<string, mixed>
 */
function hotelDefaults(): array
{
    return collect(Schema::getColumns('hotels'))
        ->reject(fn (array $column): bool => $column['nullable'] || $column['auto_increment'] || in_array($column['name'], ['id', 'name', 'country_id'], true))
        ->mapWithKeys(fn (array $column): array => [$column['name'] => str_contains($column['type'], 'int') || str_contains($column['type'], 'decimal') ? 0 : ''])
        ->all();
}
