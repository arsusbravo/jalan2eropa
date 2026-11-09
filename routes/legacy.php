<?php

use App\Http\Controllers\LegacyRedirectController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Redirects for URLs of the previous jalan2eropa.com
|--------------------------------------------------------------------------
|
| Google still has these indexed. Everything is a permanent (301) redirect to the
| closest page on the current site. Keep them for at least a year.
*/

Route::permanentRedirect('cari-hotel', '/pesan');
Route::permanentRedirect('cari-hotel.htm', '/pesan');
Route::permanentRedirect('hotel-rate', '/pesan');
Route::permanentRedirect('paket-tour', '/pesan');
Route::permanentRedirect('paket-tour/{tour}', '/pesan')->where('tour', '.*');
Route::permanentRedirect('rancang-wisata-eropa.htm', '/pesan');

Route::permanentRedirect('planner', '/route-planner');
Route::permanentRedirect('routeplanner', '/route-planner');

foreach (['home.htm', 'beranda.htm', 'contact', 'contact.htm'] as $path) {
    Route::permanentRedirect($path, '/');
}

Route::permanentRedirect('eropa.htm', '/negara');
Route::permanentRedirect('info.htm', '/tips/info');
Route::permanentRedirect('transportasi', '/tips/transportasi');
Route::permanentRedirect('transportasi.htm', '/tips/transportasi');
Route::permanentRedirect('visa.htm', '/tips/visa');
Route::permanentRedirect('tips-jalan-jalan.htm', '/tips');
Route::permanentRedirect('tips-jalan2eropa.htm', '/tips');

Route::get('cari-hotel/country-{id}/{slug}.htm', [LegacyRedirectController::class, 'hotelSearchForLegacyCountry'])->where(['id' => '\d+', 'slug' => '[^/]+']);
Route::get('cari-hotel/hotel-{id}/{slug}.htm', [LegacyRedirectController::class, 'hotel'])->where(['id' => '\d+', 'slug' => '[^/]+']);
Route::get('cari-hotel/{country}/{id}', [LegacyRedirectController::class, 'hotel'])->where(['id' => '\d+']);
Route::get('cari-hotel/{country}', [LegacyRedirectController::class, 'hotelSearchForCountry']);
Route::get('hotel/{id}', [LegacyRedirectController::class, 'hotel'])->where('id', '\d+');

Route::get('eropa/{id}/{slug}.htm', [LegacyRedirectController::class, 'legacyCountry'])->where(['id' => '\d+', 'slug' => '[^/]+']);

Route::get('negara/{country}/{section}', [LegacyRedirectController::class, 'countrySection'])
    ->whereIn('section', array_keys(LegacyRedirectController::SECTIONS));
