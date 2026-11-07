<?php

namespace Database\Seeders\Concerns;

use App\Models\City;
use Illuminate\Support\Collection;

trait SeedsTransportPlaces
{
    /**
     * Existing places closer than this (in metres) count as the same place.
     */
    private const SAME_PLACE_METRES = 100;

    /**
     * Add one airport or station unless it is already known (same slug, or within 100 m).
     *
     * @param  Collection<int, City>  $existing  Places of the same type in the same country.
     */
    protected function addTransportPlace(int $countryId, string $type, string $name, float $latitude, float $longitude, Collection $existing): void
    {
        $slug = str($name)->slug()->toString();

        if ($this->alreadyKnown($countryId, $slug, $latitude, $longitude, $existing)) {
            return;
        }

        City::query()->create([
            'country_id' => $countryId,
            'name' => $name,
            'slug' => $slug,
            'type' => $type,
            'latitude' => (string) $latitude,
            'longitude' => (string) $longitude,
            'hotels' => '',
            'attractions' => '',
            'youtube' => '',
            'thumb' => '',
            'address' => '',
        ]);
    }

    /**
     * @param  Collection<int, City>  $existing
     */
    private function alreadyKnown(int $countryId, string $slug, float $latitude, float $longitude, Collection $existing): bool
    {
        if (City::query()->where('country_id', $countryId)->where('slug', $slug)->exists()) {
            return true;
        }

        return $existing->contains(fn (City $place): bool => is_numeric($place->latitude)
            && is_numeric($place->longitude)
            && $this->metres($latitude, $longitude, (float) $place->latitude, (float) $place->longitude) < self::SAME_PLACE_METRES);
    }

    private function metres(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return 6371000 * 2 * asin(min(1, sqrt($a)));
    }
}
