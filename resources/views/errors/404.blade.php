<x-layouts.site title="Halaman tidak ditemukan" description="Halaman yang Anda cari tidak ada atau sudah dipindahkan." :transparent-header="false">
    <section class="py-24 sm:py-32">
        <div class="container-site mx-auto max-w-2xl text-center">
            <p class="eyebrow justify-center">Error 404</p>
            <h1 class="display mt-4 text-4xl font-semibold sm:text-5xl">Halaman tidak ditemukan</h1>
            <p class="mt-5 text-ink/65">Halaman yang Anda cari mungkin sudah dipindahkan atau tidak ada lagi. Coba mulai dari salah satu tautan di bawah.</p>

            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a href="{{ route('home') }}" class="btn btn-primary">Ke beranda</a>
                <a href="{{ route('countries.index') }}" class="btn border border-ink/10 hover:border-tulip hover:text-tulip">Negara-negara Eropa</a>
                <a href="{{ route('pesan') }}" class="btn border border-ink/10 hover:border-tulip hover:text-tulip">Pesan hotel &amp; tiket</a>
                <a href="{{ route('planner') }}" class="btn border border-ink/10 hover:border-tulip hover:text-tulip">Route planner</a>
            </div>

            @if (! empty($navCountries) && $navCountries->isNotEmpty())
                <ul class="mt-12 flex flex-wrap justify-center gap-2 text-sm">
                    @foreach ($navCountries as $navCountry)
                        <li><a href="{{ route('countries.show', $navCountry) }}" class="rounded-full bg-white px-4 py-2 ring-1 ring-ink/10 transition hover:text-tulip">{{ $navCountry->name }}</a></li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>
</x-layouts.site>
