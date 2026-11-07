<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Country;
use App\Support\PlannerData;
use Database\Seeders\Concerns\SeedsTransportPlaces;
use Illuminate\Database\Seeder;

abstract class TransportPlaceSeeder extends Seeder
{
    use SeedsTransportPlaces;

    /**
     * The `cities.type` this seeder manages.
     */
    abstract protected function type(): string;

    /**
     * Hubs to add, keyed by country slug: [name, latitude, longitude].
     *
     * @return array<string, list<array{0: string, 1: float, 2: float}>>
     */
    abstract protected function places(): array;

    /**
     * Add missing hubs. Existing rows (same slug, or within 100 m) are never touched.
     */
    public function run(): void
    {
        $this->cleanNames();
        $this->beforeSeeding();

        $countries = Country::query()->pluck('id', 'slug');

        foreach ($this->places() as $countrySlug => $places) {
            $countryId = $countries[$countrySlug] ?? null;

            if ($countryId === null) {
                continue;
            }

            $existing = City::query()->where('country_id', $countryId)->where('type', $this->type())->get();

            foreach ($places as [$name, $latitude, $longitude]) {
                $this->addTransportPlace($countryId, $this->type(), $name, $latitude, $longitude, $existing);
            }
        }

        PlannerData::flush();
    }

    /**
     * Hook for one-off corrections to existing rows.
     */
    protected function beforeSeeding(): void {}

    /**
     * Decode HTML entities that were saved into names (e.g. "d&#039;Azur").
     */
    private function cleanNames(): void
    {
        City::query()->where('type', $this->type())->where('name', 'like', '%&%;%')->each(function (City $place): void {
            $place->update(['name' => html_entity_decode($place->name, ENT_QUOTES | ENT_HTML5)]);
        });
    }
}
