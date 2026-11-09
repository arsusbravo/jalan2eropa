<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Content;
use App\Models\Country;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;

class SitemapController extends Controller
{
    /**
     * XML sitemap of every public page: static pages, countries, tips and places with a detail page.
     */
    public function __invoke(): Response
    {
        $tipContent = Content::query()->whereIn('slug', array_column(TipController::TIPS, 'content'))->get()->keyBy('slug');

        $urls = collect([
            ['loc' => route('home'), 'lastmod' => null],
            ['loc' => route('countries.index'), 'lastmod' => null],
            ['loc' => route('pesan'), 'lastmod' => null],
            ['loc' => route('planner'), 'lastmod' => null],
            ['loc' => route('tips.index'), 'lastmod' => null],
        ]);

        $countries = Country::query()->where('active', true)->orderBy('name')->get();

        foreach (TipController::TIPS as $slug => $tip) {
            if ($tipContent->has($tip['content'])) {
                $urls->push(['loc' => route('tips.show', $slug), 'lastmod' => $tipContent[$tip['content']]->updated_at]);
            }
        }

        foreach ($countries as $country) {
            $urls->push(['loc' => route('countries.show', $country), 'lastmod' => $country->updated_at]);
        }

        $this->placesFor($countries)->each(function (City $place) use ($urls, $countries): void {
            $urls->push(['loc' => route('places.show', [$countries->firstWhere('id', $place->country_id), $place]), 'lastmod' => $place->updated_at]);
        });

        return response()
            ->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    /**
     * Tourist and shopping places of the active countries (airports and stations have no page).
     *
     * @param  Collection<int, Country>  $countries
     * @return Collection<int, City>
     */
    private function placesFor(Collection $countries): Collection
    {
        return City::query()
            ->whereIn('country_id', $countries->modelKeys())
            ->whereIn('type', ['tourist', 'shopping'])
            ->orderBy('id')
            ->get();
    }
}
