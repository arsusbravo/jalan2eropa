<?php

namespace App\Http\Controllers;

use App\Models\Country;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * 301 redirects for URLs of the previous jalan2eropa.com that Google has indexed.
 */
class LegacyRedirectController extends Controller
{
    /**
     * Old section pages of a country, mapped to the section ids on the country page.
     *
     * @var array<string, string>
     */
    public const SECTIONS = [
        'atraksi' => 'dilihat',
        'jalan-jalan' => 'dilihat',
        'makan-minum' => 'kuliner',
        'belanja' => 'belanja',
        'lain-lain' => 'lainnya',
        'tips' => 'lainnya',
        'tempat-menarik' => 'tempat',
    ];

    /**
     * /negara/{country}/{atraksi|makan-minum|belanja|lain-lain|...}
     */
    public function countrySection(string $country, string $section): RedirectResponse
    {
        $found = $this->country($country);

        abort_if($found === null, 404);

        return $this->permanent(route('countries.show', $found).'#'.self::SECTIONS[$section]);
    }

    /**
     * /cari-hotel/{country} and /cari-hotel/country-{id}/{slug}.htm
     */
    public function hotelSearchForCountry(string $country): RedirectResponse
    {
        return $this->toBooking($this->country($country));
    }

    /**
     * /cari-hotel/country-{id}/{slug}.htm
     */
    public function hotelSearchForLegacyCountry(string $id, string $slug): RedirectResponse
    {
        return $this->toBooking($this->country($slug) ?? Country::query()->find($id));
    }

    /**
     * /hotel/{id}, /cari-hotel/{country}/{id}, /cari-hotel/hotel-{id}/{slug}.htm
     */
    public function hotel(Request $request): RedirectResponse
    {
        $countryId = DB::table('hotels')->where('id', $request->route('id'))->value('country_id');

        return $this->toBooking($countryId === null ? null : Country::query()->find($countryId));
    }

    /**
     * /eropa/{id}/{slug}.htm and /eropa/{id}/{slug}_{section}.htm
     */
    public function legacyCountry(string $id, string $slug): RedirectResponse
    {
        [$slug, $section] = array_pad(explode('_', $slug, 2), 2, null);

        $country = $this->country($slug) ?? Country::query()->find($id);

        abort_if($country === null, 404);

        $anchor = $section !== null && isset(self::SECTIONS[$section]) ? '#'.self::SECTIONS[$section] : '';

        return $this->permanent(route('countries.show', $country).$anchor);
    }

    /**
     * Match a country by slug or by (case-insensitive, URL-decoded) name, e.g. "Inggris%20Raya".
     */
    private function country(string $value): ?Country
    {
        $value = mb_strtolower(trim(urldecode($value)));

        return Country::query()
            ->where('slug', $value)
            ->orWhereRaw('LOWER(name) = ?', [$value])
            ->first();
    }

    private function toBooking(?Country $country): RedirectResponse
    {
        return $this->permanent($country === null ? route('pesan') : route('pesan', ['negara' => $country->slug]));
    }

    private function permanent(string $url): RedirectResponse
    {
        return redirect()->to($url, 301);
    }
}
