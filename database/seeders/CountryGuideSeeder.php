<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Country;
use App\Support\PlannerData;
use Database\Seeders\Concerns\SeedsTransportPlaces;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Seeds one complete country guide: the country texts, tourist and shopping places,
 * airports, train stations and the Klook city/attraction links.
 *
 * Safe to run again: the country row is refreshed, but places that already exist are never
 * overwritten, so edits made later in the admin survive.
 */
abstract class CountryGuideSeeder extends Seeder
{
    use SeedsTransportPlaces;

    /**
     * Country columns: name, title, slug, international, codes, latitude, longitude, keywords,
     * short_desc, description, to_see, eatdrink, shopping, others.
     *
     * @return array<string, string>
     */
    abstract protected function country(): array;

    /**
     * Tourist and shopping places: [type, name, slug, latitude, longitude, address, Klook search term or null, paragraphs].
     *
     * @return list<array{0: string, 1: string, 2: string, 3: float, 4: float, 5: string, 6: ?string, 7: list<string>}>
     */
    abstract protected function places(): array;

    /**
     * @return list<array{0: string, 1: float, 2: float}>
     */
    abstract protected function airports(): array;

    /**
     * @return list<array{0: string, 1: float, 2: float}>
     */
    abstract protected function stations(): array;

    /**
     * Key cities: [label, Klook search query, slug of the place whose photo is used or null].
     *
     * @return list<array{0: string, 1: string, 2: ?string}>
     */
    abstract protected function cityCards(): array;

    /**
     * Famous attractions: [label, Klook search query, slug of our place or null].
     *
     * @return list<array{0: string, 1: string, 2: ?string}>
     */
    abstract protected function attractions(): array;

    public function run(): void
    {
        $country = Country::query()->updateOrCreate(
            ['slug' => $this->country()['slug']],
            $this->country() + ['active' => true],
        );

        $this->seedPlaces($country);
        $this->seedTransport($country, 'airport', $this->airports());
        $this->seedTransport($country, 'train station', $this->stations());
        $this->seedAffiliateLinks($country);

        PlannerData::flush();
    }

    private function seedPlaces(Country $country): void
    {
        foreach ($this->places() as [$type, $name, $slug, $latitude, $longitude, $address, $searchTerm, $paragraphs]) {
            City::query()->firstOrCreate(
                ['country_id' => $country->getKey(), 'slug' => $slug],
                [
                    'name' => $name,
                    'type' => $type,
                    'latitude' => (string) $latitude,
                    'longitude' => (string) $longitude,
                    'address' => $address,
                    'search_term' => $type === 'tourist' ? $searchTerm : null,
                    'attractions' => $this->html($paragraphs),
                    'hotels' => '',
                    'youtube' => '',
                    'thumb' => '',
                ],
            );
        }
    }

    /**
     * @param  list<array{0: string, 1: float, 2: float}>  $places
     */
    private function seedTransport(Country $country, string $type, array $places): void
    {
        $existing = City::query()->where('country_id', $country->getKey())->where('type', $type)->get();

        foreach ($places as [$name, $latitude, $longitude]) {
            $this->addTransportPlace($country->getKey(), $type, $name, $latitude, $longitude, $existing);
        }
    }

    /**
     * Klook search links for the city cards and attraction rows. Skipped when the Klook program is missing.
     */
    private function seedAffiliateLinks(Country $country): void
    {
        $klook = DB::table('affiliates')->where('slug', 'klook')->value('id');

        if ($klook === null) {
            return;
        }

        $placeId = fn (?string $slug): ?int => $slug === null
            ? null
            : City::query()->where('country_id', $country->getKey())->where('slug', $slug)->value('id');

        $write = function (string $kind, string $label, int $sort, ?int $cityId, string $query) use ($klook, $country): void {
            DB::table('affiliate_destinations')->updateOrInsert(
                ['affiliate_id' => $klook, 'country_id' => $country->getKey(), 'kind' => $kind, 'label' => $label, 'category' => 'tour'],
                ['city_id' => $cityId, 'sort' => $sort, 'query' => $query, 'url' => null, 'created_at' => now(), 'updated_at' => now()],
            );
        };

        foreach ($this->cityCards() as $index => [$label, $query, $photoSlug]) {
            $write('city', $label, $index, $placeId($photoSlug), $query);
        }

        foreach ($this->attractions() as $index => [$label, $query, $slug]) {
            $write('attraction', $label, $index, $placeId($slug), $query);
        }
    }

    /**
     * @param  list<string>  $paragraphs
     */
    private function html(array $paragraphs): string
    {
        return collect($paragraphs)->map(fn (string $text): string => '<p>'.$text.'</p>')->implode("\n");
    }
}
