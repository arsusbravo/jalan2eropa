<?php

namespace Database\Seeders;

class NorwaySeeder extends CountryGuideSeeder
{
    protected function country(): array
    {
        return [
            'name' => 'Norwegia',
            'title' => '10 tempat wisata populer di Norwegia',
            'slug' => 'norwegia',
            'international' => 'Norway',
            'codes' => 'no',
            'latitude' => '60.472024',
            'longitude' => '8.468946',
            'keywords' => 'norwegia, norway, oslo, bergen, fjord, aurora, tromso, lofoten, skandinavia, eropa',
            'short_desc' => 'Norwegia terkenal dengan fjord yang dramatis, aurora borealis di utara, kota-kota pelabuhan yang berwarna-warni, dan pegunungan yang cocok untuk mendaki. Oslo, Bergen, Geirangerfjord, Preikestolen, dan Kepulauan Lofoten adalah tujuan yang paling sering dikunjungi.',
            'description' => <<<'HTML'
<p class="dropcap">Norwegia adalah negara di ujung utara Eropa yang membentang dari pesisir Laut Utara hingga di atas Lingkaran Arktik. Garis pantainya dipotong ratusan fjord, lembah-lembah sempit yang diisi air laut dan diapit tebing setinggi ratusan meter. Pemandangan inilah yang membuat Norwegia dikenal sebagai salah satu negara terindah di dunia.</p>
<p>Ibu kotanya, Oslo, adalah kota yang tenang dan hijau dengan gedung opera yang megah di tepi fjord, museum-museum kelas dunia, dan hutan yang bisa dijangkau dengan kereta kota. Di pesisir barat, Bergen menyuguhkan deretan rumah kayu berwarna di Bryggen, sedangkan Stavanger menjadi pintu masuk ke Preikestolen. Semakin ke utara, Tromsø dan Kepulauan Lofoten menawarkan aurora pada musim dingin dan matahari tengah malam pada musim panas.</p>
<p>Norwegia bukan anggota Uni Eropa, tetapi merupakan bagian dari wilayah Schengen, sehingga pemegang visa Schengen dapat masuk dengan visa yang sama. Mata uangnya adalah kroner Norwegia (NOK). Harga di Norwegia termasuk yang tertinggi di Eropa, tetapi alamnya gratis: hak menikmati alam terbuka (<em>allemannsretten</em>) membolehkan siapa pun berjalan kaki dan berkemah di alam dengan menghormati lingkungan.</p>
<p>Waktu terbaik untuk berkunjung bergantung pada tujuan Anda. Mei sampai September cocok untuk fjord dan pendakian, dengan hari yang sangat panjang pada Juni dan Juli. September sampai Maret adalah musim aurora di Norwegia utara, sedangkan Desember sampai Februari cocok bagi yang ingin bermain salju dan menikmati suasana musim dingin.</p>
HTML,
            'to_see' => <<<'HTML'
<p>Norwegia punya banyak atraksi, dari kota kecil yang nyaman sampai alam liar. Berikut beberapa yang paling populer:</p>
<ol>
<li><strong>Gedung Opera Oslo:</strong> bangunan putih berbentuk gunung es yang atapnya boleh dinaiki, dengan pemandangan Oslofjord.</li>
<li><strong>Taman Vigeland, Oslo:</strong> lebih dari 200 patung granit dan perunggu karya Gustav Vigeland, gratis dan terbuka sepanjang hari.</li>
<li><strong>Benteng Akershus, Oslo:</strong> benteng abad pertengahan yang menghadap pelabuhan, cocok untuk jalan santai dan melihat sejarah kota.</li>
<li><strong>Bryggen, Bergen:</strong> deretan rumah kayu bekas kantor dagang Hanseatik yang masuk daftar Warisan Dunia UNESCO.</li>
<li><strong>Geirangerfjord:</strong> fjord yang sering muncul di kartu pos, dengan air terjun Seven Sisters dan pelayaran yang menyusuri tebingnya.</li>
<li><strong>Preikestolen (Pulpit Rock):</strong> tebing datar setinggi sekitar 600 meter di atas Lysefjord. Pendakiannya memakan waktu 3 sampai 4 jam pergi-pulang.</li>
<li><strong>Trolltunga:</strong> lidah batu yang menjorok di atas danau, dengan pendakian panjang dan berat yang hanya cocok pada musim panas.</li>
<li><strong>Kereta Flåm:</strong> salah satu jalur kereta paling indah di dunia, turun dari pegunungan Myrdal ke tepi Aurlandsfjord.</li>
<li><strong>Tromsø:</strong> kota di atas Lingkaran Arktik, tempat berburu aurora pada musim dingin dan menikmati matahari tengah malam pada musim panas.</li>
<li><strong>Kepulauan Lofoten:</strong> desa nelayan dengan rumah merah (<em>rorbu</em>) di antara gunung-gunung tajam yang langsung turun ke laut.</li>
</ol>
<p>Jika waktu terbatas, kombinasi klasik yang mudah diatur adalah Oslo, kereta Bergen, Flåm, dan pelayaran fjord, yang bisa diselesaikan dalam 5 sampai 7 hari dengan transportasi umum.</p>
HTML,
            'eatdrink' => <<<'HTML'
<p>Restoran Indonesia di Norwegia sangat sedikit. Berikut yang sudah kami konfirmasi dari pemberitaan, dan sebaiknya Anda cek jam buka serta menu terbarunya sebelum berkunjung:</p>
<ol>
<li><strong>Boboko, Oslo:</strong> warung bergaya Sunda yang berada di kompleks VIA Village, kawasan Vika dekat Nationaltheatret (alamat kompleks: Munkedamsveien 29, Oslo). Dibuka pada awal 2025 dan dikabarkan sebagai restoran Indonesia pertama di Oslo, dengan sate, gado-gado, soto Betawi, dan ayam geprek.</li>
</ol>
<p>Di luar Oslo, kami tidak menemukan restoran Indonesia yang bisa dikonfirmasi, termasuk di Bergen. Untuk bahan masakan, kawasan Grønland di Oslo memiliki banyak toko makanan Asia dan Timur Tengah. Beberapa bumbu atau mi instan yang akrab bagi lidah Indonesia mungkin ada di sana, tetapi tersedianya produk Indonesia tertentu tidak bisa dipastikan.</p>
<p>Makanan khas Norwegia yang layak dicoba:</p>
<ol>
<li><strong>Salmon dan ikan laut:</strong> salmon panggang, asap, atau mentah segar. Di Bergen, pasar ikan (Fisketorget) menjual berbagai hidangan laut.</li>
<li><strong>Kjøttkaker:</strong> bakso daging besar dalam saus cokelat, biasanya disajikan dengan kentang dan sayur.</li>
<li><strong>Fårikål:</strong> hidangan nasional berupa rebusan daging domba dan kubis. Mengandung daging domba, bukan babi.</li>
<li><strong>Brunost:</strong> keju cokelat manis berwarna karamel, biasa dimakan di atas roti atau vafel.</li>
<li><strong>Vafler dan kanelboller:</strong> vafel hangat dengan selai dan krim, serta roti gulung kayu manis.</li>
</ol>
<p>Tips makan di Norwegia:</p>
<ol>
<li>Harga makan di restoran tinggi. Untuk menghemat, makan siang paket (<em>dagens</em>), bakery, dan supermarket seperti Kiwi, Rema 1000, dan Coop sangat membantu.</li>
<li>Daging babi umum dipakai di banyak hidangan. Jika Anda mencari makanan halal, tanyakan langsung di restoran atau pilih restoran halal di Grønland, Oslo.</li>
<li>Air keran aman diminum dan rasanya segar, jadi bawa botol minum sendiri.</li>
<li>Alkohol keras dan anggur hanya dijual di toko khusus bernama Vinmonopolet. Supermarket hanya menjual bir ringan dengan jam terbatas.</li>
<li>Tip tidak wajib, tetapi membulatkan tagihan atau memberi sekitar 5 sampai 10 persen untuk layanan baik sudah dianggap sopan.</li>
</ol>
HTML,
            'shopping' => <<<'HTML'
<p>Belanja di Norwegia cocok untuk pakaian luar ruangan, wol, dan suvenir. Beberapa tempat yang populer:</p>
<ol>
<li><strong>Karl Johans gate, Oslo:</strong> jalan utama yang dipenuhi toko, kafe, dan suvenir, membentang dari stasiun pusat sampai Istana Kerajaan.</li>
<li><strong>Aker Brygge, Oslo:</strong> kawasan tepi pelabuhan dengan toko, restoran, dan pemandangan fjord.</li>
<li><strong>Oslo City dan Byporten:</strong> dua pusat perbelanjaan di sebelah stasiun pusat Oslo, praktis untuk berbelanja sebelum naik kereta.</li>
<li><strong>Steen &amp; Strøm, Oslo:</strong> department store tertua di pusat kota dengan merek Skandinavia dan internasional.</li>
<li><strong>Bergen Storsenter, Bergen:</strong> pusat perbelanjaan besar di dekat stasiun kereta Bergen.</li>
</ol>
<p>Oleh-oleh yang umum dibeli adalah sweater wol bermotif Norwegia (<em>lusekofte</em>), perhiasan perak, produk dari kayu, keju cokelat brunost, dan cokelat Freia. Merek pakaian luar ruangan lokal seperti Helly Hansen dan Bergans mudah ditemukan.</p>
<p>Wisatawan dari luar Eropa dapat mengajukan pengembalian pajak (<em>tax free</em>) pada toko yang bergabung dengan skema tersebut. Tanyakan di kasir sebelum membayar, minta formulirnya, bawa paspor, dan simpan barang agar bisa diperlihatkan di bandara saat keberangkatan. Besaran minimal belanja dan syarat berubah dari waktu ke waktu, jadi cek aturan terbaru sebelum berangkat.</p>
HTML,
            'others' => <<<'HTML'
<p>Beberapa informasi praktis untuk perjalanan ke Norwegia:</p>
<ol>
<li><strong>Visa:</strong> Norwegia anggota Schengen. Pemegang paspor Indonesia memerlukan visa Schengen yang diajukan lewat kedutaan atau pusat visa yang berwenang. Ajukan jauh hari sebelum keberangkatan.</li>
<li><strong>Mata uang:</strong> kroner Norwegia (NOK). Hampir semua pembayaran dilakukan dengan kartu, bahkan untuk jumlah kecil, jadi uang tunai jarang dibutuhkan.</li>
<li><strong>Cuaca:</strong> berubah cepat, terutama di pesisir barat. Bawa jaket tahan air, pakaian berlapis, dan sepatu yang nyaman. Pada musim dingin, suhu di utara bisa jauh di bawah nol.</li>
<li><strong>Listrik:</strong> 230 V dengan colokan tipe C dan F (dua pin bulat), sama dengan banyak negara Eropa daratan.</li>
<li><strong>Internet:</strong> eSIM atau SIM prabayar Eropa praktis dan cakupannya baik di kota maupun jalur utama.</li>
<li><strong>Aurora:</strong> musim terbaik dari akhir September sampai Maret, jauh dari lampu kota, di Tromsø, Alta, Lofoten, atau Kirkenes. Hasilnya tetap bergantung pada cuaca dan aktivitas matahari.</li>
<li><strong>Hak menikmati alam:</strong> Anda boleh berjalan dan berkemah di alam terbuka, tetapi jangan merusak, ikuti larangan api pada musim kering, dan bawa pulang sampah Anda.</li>
</ol>
<p>Transportasi di Norwegia:</p>
<ol>
<li><strong>Kereta:</strong> dioperasikan Vy. Jalur Oslo–Bergen (Bergensbanen) sangat indah, dan tiketnya lebih murah bila dibeli jauh hari.</li>
<li><strong>Kota:</strong> di Oslo, gunakan aplikasi Ruter untuk tiket trem, metro, bus, dan feri. Tiket berlaku di semua moda dalam zonanya.</li>
<li><strong>Feri dan kapal cepat:</strong> menghubungkan kota-kota fjord. Cek jadwal musiman, terutama di luar musim panas.</li>
<li><strong>Mobil sewaan:</strong> berguna untuk Lofoten dan jalur fjord. Banyak jalan tol memakai sistem otomatis AutoPASS yang ditagihkan oleh perusahaan rental.</li>
<li><strong>Penerbangan domestik:</strong> praktis untuk jarak jauh, misalnya Oslo ke Tromsø atau Bodø.</li>
</ol>
<p>Aturan dan harga transportasi dapat berubah. Selalu periksa situs operator sebelum membeli tiket.</p>
HTML,
        ];
    }

    protected function places(): array
    {
        return [
            ['tourist', 'Oslo Opera House', 'oslo-opera-house', 59.9075, 10.7531, 'Kirsten Flagstads Plass 1, 0150 Oslo', 'Oslo', [
                'Gedung Opera Oslo (Operahuset) berdiri di tepi Oslofjord dan selesai dibangun pada 2008. Bentuknya yang miring dengan permukaan marmer putih membuatnya tampak seperti gunung es yang muncul dari air.',
                'Bagian yang paling menyenangkan bagi pengunjung bukanlah di dalam gedung, melainkan atapnya. Anda bisa berjalan naik di atas permukaan miring tersebut tanpa tiket dan menikmati pemandangan pelabuhan, fjord, dan pusat kota Oslo, terutama saat matahari terbenam.',
                'Di dalam gedung terdapat ruang pertunjukan opera dan balet nasional, kafe, serta toko. Ada tur berpemandu yang menunjukkan bagian belakang panggung. Cek jadwal pertunjukan dan tur di situs resmi karena berubah sesuai musim.',
                'Gedung ini hanya beberapa menit berjalan kaki dari stasiun pusat Oslo, sehingga mudah digabung dengan kunjungan ke Benteng Akershus dan Munch.',
            ]],
            ['tourist', 'Taman Vigeland', 'vigeland-park', 59.9269, 10.7005, 'Nobels gate 32, 0268 Oslo', 'Oslo', [
                'Taman Vigeland (Vigelandsparken) di dalam Taman Frogner adalah karya terbesar pematung Gustav Vigeland. Di sini terdapat lebih dari 200 patung granit, perunggu, dan besi tempa yang menggambarkan manusia dari bayi sampai usia tua.',
                'Titik utamanya adalah Monolit, tiang granit setinggi sekitar 14 meter yang dibuat dari satu blok batu dan dipenuhi kira-kira 120 figur manusia yang saling memanjat. Di sekitarnya ada jembatan dengan patung-patung dan air mancur.',
                'Taman ini terbuka sepanjang hari dan tidak dipungut biaya masuk, sehingga cocok untuk berjalan santai pagi atau sore. Museum Vigeland di dekat pintu masuk memamerkan studio dan karya sang seniman.',
                'Dari pusat Oslo, naik trem atau bus ke halte Vigelandsparken sekitar 15 sampai 20 menit.',
            ]],
            ['tourist', 'Benteng Akershus', 'akershus-fortress', 59.9075, 10.7364, 'Akershus Festning, 0150 Oslo', 'Akershus Fortress Oslo', [
                'Benteng Akershus (Akershus Festning) dibangun pada akhir abad ke-13 untuk melindungi Oslo. Seiring waktu, benteng ini berubah menjadi istana renaisans dan kemudian menjadi markas militer.',
                'Kompleks ini berdiri di atas bukit kecil menghadap pelabuhan, dan halamannya bisa dikunjungi gratis. Dari tembok-temboknya, Anda melihat kapal feri, gedung opera, dan Balai Kota. Di dalamnya ada museum militer dan Museum Perlawanan Norwegia yang mengisahkan masa pendudukan pada Perang Dunia II.',
                'Cek jam buka kastil dan museum karena ada perbedaan antara musim panas dan musim dingin.',
            ]],
            ['tourist', 'Bryggen, Bergen', 'bryggen-bergen', 60.3975, 5.3245, 'Bryggen, 5003 Bergen', 'Bergen', [
                'Bryggen adalah deretan rumah kayu berwarna di tepi pelabuhan Bergen. Bangunan ini dulu merupakan kantor dagang dan gudang pedagang Hanseatik dari Jerman, yang menguasai perdagangan ikan kering Norwegia sejak abad ke-14.',
                'Karena sering dilanda kebakaran, bangunan yang berdiri sekarang dibangun ulang sejak 1702, tetapi tetap mengikuti pola lama. Kawasan ini masuk daftar Warisan Dunia UNESCO. Anda dapat menyusuri lorong-lorong sempitnya yang kini berisi toko kerajinan, galeri, dan kafe.',
                'Di dekatnya ada Museum Hanseatik dan pasar ikan Bergen. Naik kereta gantung Fløibanen ke puncak Fløyen untuk melihat kota dari atas, terutama saat senja.',
            ]],
            ['tourist', 'Geirangerfjord', 'geirangerfjord', 62.1049, 7.2057, 'Geiranger, 6216 Geiranger', 'Geirangerfjord', [
                'Geirangerfjord adalah fjord sepanjang sekitar 15 kilometer di Norwegia barat yang masuk daftar Warisan Dunia UNESCO. Tebing curam, air terjun yang jatuh dari ketinggian, dan perairan yang tenang menjadikannya salah satu fjord paling terkenal.',
                'Air terjun yang paling dikenal adalah Seven Sisters (De syv søstrene) dan The Suitor. Pelayaran dari desa Geiranger atau dari Hellesylt melewati keduanya. Dari jalur darat, titik pandang Dalsnibba dan Flydalsjuvet memberi pemandangan fjord dari ketinggian.',
                'Geiranger paling ramai pada musim panas karena kapal pesiar. Jika ingin suasana lebih sepi, kunjungi pagi hari atau di awal dan akhir musim. Jalan pegunungan menuju titik pandang kadang tertutup salju sampai akhir musim semi.',
            ]],
            ['tourist', 'Preikestolen (Pulpit Rock)', 'preikestolen', 58.9863, 6.1903, 'Preikestolvegen, 4100 Jørpeland', 'Preikestolen', [
                'Preikestolen, atau Pulpit Rock, adalah tebing datar berukuran sekitar 25 kali 25 meter yang menjulang sekitar 600 meter di atas Lysefjord. Ini salah satu tujuan pendakian paling populer di Norwegia.',
                'Jalur pendakian dimulai dari Preikestolen Fjellstue dan memakan waktu sekitar 3 sampai 4 jam pulang-pergi, dengan jarak sekitar 8 kilometer. Medannya berbatu dan menanjak, jadi pakai sepatu pendakian dan bawa air serta jaket. Musim terbaik adalah dari April atau Mei sampai Oktober.',
                'Dari Stavanger, naik feri ke Tau lalu bus ke tempat parkir Preikestolen, atau ikut tur terorganisir dari kota. Hati-hati di tepi tebing: tidak ada pagar pengaman.',
            ]],
            ['tourist', 'Trolltunga', 'trolltunga', 60.1241, 6.7400, 'Skjeggedal, 5780 Kinsarvik', 'Trolltunga', [
                'Trolltunga, atau Lidah Troll, adalah batu yang menjorok horizontal sekitar 700 meter di atas danau Ringedalsvatnet. Foto berdiri di ujung batu ini menjadi ikon wisata petualangan Norwegia.',
                'Pendakian ke Trolltunga panjang dan berat, sekitar 20 sampai 28 kilometer pulang-pergi tergantung titik mulai, dengan waktu 8 sampai 12 jam. Jalur ini hanya aman pada musim panas sampai awal musim gugur. Di luar musim itu, kondisi salju dan es berbahaya dan sebaiknya memakai pemandu.',
                'Berangkat pagi sekali, periksa ramalan cuaca, dan bawa makanan serta air yang cukup. Jika tidak yakin dengan kebugaran Anda, pertimbangkan jalur lain yang lebih ringan seperti Preikestolen.',
            ]],
            ['tourist', 'Kereta Flåm (Flåmsbana)', 'flam-railway', 60.8630, 7.1140, 'Stasjonsvegen, 5743 Flåm', 'Flam Railway', [
                'Flåmsbana adalah jalur kereta sepanjang sekitar 20 kilometer yang menghubungkan stasiun pegunungan Myrdal dengan desa Flåm di tepi Aurlandsfjord. Perjalanan sekitar 55 sampai 60 menit ini turun hampir 900 meter melalui salah satu lintasan standar tercuram di dunia.',
                'Sepanjang jalan terdapat terowongan, jurang, dan air terjun Kjosfossen, tempat kereta berhenti sebentar agar penumpang bisa turun dan melihatnya. Pemandangan terbaik ada di sisi kereta yang menghadap lembah.',
                'Banyak wisatawan menggabungkan kereta Flåm dengan pelayaran Nærøyfjord, lalu melanjutkan ke Voss dan Bergen. Beli tiket di muka pada musim ramai, karena kursinya bisa penuh.',
            ]],
            ['tourist', 'Tromsø', 'tromso', 69.6492, 18.9553, 'Tromsø, Troms', 'Tromso northern lights', [
                'Tromsø adalah kota besar di utara Norwegia, sekitar 350 kilometer di atas Lingkaran Arktik. Kota ini dikenal sebagai salah satu tempat terbaik di dunia untuk melihat aurora borealis, dengan musim terbaik dari akhir September sampai Maret.',
                'Selain aurora, Anda bisa mencoba tur anjing salju atau rusa, naik kereta gantung Fjellheisen untuk pemandangan kota, mengunjungi Katedral Arktik, dan ikut pelayaran ke fjord untuk melihat paus pada musim dingin. Pada akhir Mei sampai Juli, matahari tidak terbenam sama sekali.',
                'Tur aurora biasanya berangkat malam hari dan mengejar langit yang cerah. Memakai pakaian hangat berlapis sangat penting karena suhu bisa jauh di bawah nol.',
            ]],
            ['tourist', 'Kepulauan Lofoten', 'lofoten', 67.9328, 13.0889, 'Reine, Moskenes, Lofoten', 'Lofoten', [
                'Lofoten adalah gugusan pulau di Norwegia utara yang terkenal dengan puncak gunung tajam, pantai pasir putih, dan desa nelayan seperti Reine, Hamnøy, dan Henningsvær. Rumah-rumah nelayan merah (<em>rorbu</em>) yang dapat disewa menjadi penginapan khas daerah ini.',
                'Kegiatan populer meliputi mendaki, bersepeda, melihat aurora pada musim dingin, menikmati matahari tengah malam pada musim panas, dan mencicipi ikan kod kering. Jalan Europaveg 10 menghubungkan pulau-pulau utama dengan jembatan dan terowongan, sehingga mobil sewaan sangat memudahkan.',
                'Dari Bodø, naik feri atau pesawat ke Lofoten. Pesan penginapan jauh hari pada Juni sampai Agustus dan Februari sampai Maret, karena kapasitasnya terbatas.',
            ]],
            ['shopping', 'Karl Johans gate', 'karl-johans-gate', 59.9139, 10.7385, 'Karl Johans gate, 0154 Oslo', null, [
                'Karl Johans gate adalah jalan utama dan jalur pejalan kaki sepanjang sekitar 1 kilometer di pusat Oslo, membentang dari Stasiun Pusat sampai Istana Kerajaan. Toko pakaian, suvenir, kafe, dan restoran berjajar di kiri dan kanannya.',
                'Di sini Anda menemukan merek internasional, toko suvenir yang menjual wol dan kerajinan Norwegia, serta Katedral Oslo dan gedung Parlemen. Jalan ini ramai dan cocok untuk berjalan santai sambil melihat suasana kota.',
            ]],
            ['shopping', 'Aker Brygge', 'aker-brygge', 59.9100, 10.7280, 'Aker Brygge, 0250 Oslo', null, [
                'Aker Brygge adalah bekas galangan kapal yang kini menjadi kawasan belanja dan bersantap di tepi pelabuhan Oslo. Toko-tokonya menjual pakaian, desain, dan suvenir, sementara restoran di tepi air menyajikan hidangan laut.',
                'Tempat ini nyaman untuk berjalan sore hari. Dari sini ada jalan kaki mudah ke Balai Kota, Museum Nobel, dan dermaga feri ke pulau-pulau di Oslofjord.',
            ]],
            ['shopping', 'Oslo City', 'oslo-city', 59.9120, 10.7522, 'Stenersgata 1, 0050 Oslo', null, [
                'Oslo City adalah pusat perbelanjaan besar yang berhubungan langsung dengan Stasiun Pusat Oslo. Isinya adalah toko pakaian, elektronik, kosmetik, dan restoran cepat saji, sehingga praktis untuk berbelanja sebelum atau sesudah naik kereta.',
                'Di sebelahnya ada pusat perbelanjaan Byporten dengan pilihan toko lain, dan keduanya dapat dijangkau berjalan kaki dari terminal bus dan stasiun.',
            ]],
            ['shopping', 'Steen & Strøm', 'steen-and-strom', 59.9120, 10.7385, 'Kongens gate 23, 0153 Oslo', null, [
                'Steen &amp; Strøm adalah salah satu department store tertua di Oslo, berlokasi di jantung kota lama. Di sini tersedia pakaian dan aksesori dari merek Skandinavia dan internasional, kosmetik, dan perlengkapan rumah.',
                'Jam buka dan hari buka toko di Norwegia cenderung lebih pendek daripada di banyak negara lain, terutama pada hari Minggu dan hari libur, jadi periksa jam buka sebelum datang.',
            ]],
            ['shopping', 'Bergen Storsenter', 'bergen-storsenter', 60.3912, 5.3300, 'Strømgaten 8, 5015 Bergen', null, [
                'Bergen Storsenter adalah pusat perbelanjaan besar di tengah kota Bergen, dekat stasiun kereta dan terminal bus. Isinya mencakup toko pakaian, sepatu, elektronik, supermarket, dan tempat makan.',
                'Tempat ini nyaman bagi yang ingin berbelanja kebutuhan harian atau berteduh saat hujan, yang sering turun di Bergen.',
            ]],
        ];
    }

    protected function airports(): array
    {
        return [
            ['Oslo Airport Gardermoen', 60.1976, 11.1004],
            ['Bergen Airport Flesland', 60.2934, 5.2181],
            ['Stavanger Airport Sola', 58.8767, 5.6378],
            ['Trondheim Airport Værnes', 63.4578, 10.9240],
            ['Tromsø Airport Langnes', 69.6833, 18.9189],
            ['Oslo Torp Sandefjord Airport', 59.1867, 10.2586],
            ['Bodø Airport', 67.2692, 14.3653],
            ['Ålesund Airport Vigra', 62.5625, 6.1197],
            ['Kristiansand Airport Kjevik', 58.2042, 8.0854],
        ];
    }

    protected function stations(): array
    {
        return [
            ['Oslo Sentralstasjon', 59.9110, 10.7528],
            ['Bergen stasjon', 60.3905, 5.3340],
            ['Stavanger stasjon', 58.9704, 5.7356],
            ['Trondheim Sentralstasjon', 63.4363, 10.3986],
            ['Lillehammer stasjon', 61.1150, 10.4660],
            ['Flåm stasjon', 60.8627, 7.1138],
            ['Myrdal stasjon', 60.7343, 7.1117],
            ['Oslo lufthavn stasjon', 60.1930, 11.0983],
            ['Voss stasjon', 60.6285, 6.4129],
        ];
    }

    protected function cityCards(): array
    {
        return [
            ['Oslo', 'Oslo', 'oslo-opera-house'],
            ['Bergen', 'Bergen', 'bryggen-bergen'],
            ['Tromsø', 'Tromso', 'tromso'],
            ['Stavanger', 'Stavanger', 'preikestolen'],
        ];
    }

    protected function attractions(): array
    {
        return [
            ['Kereta Flåm', 'Flam Railway', 'flam-railway'],
            ['Pelayaran Geirangerfjord', 'Geirangerfjord cruise', 'geirangerfjord'],
            ['Tur aurora Tromsø', 'Tromso northern lights tour', 'tromso'],
            ['Pendakian Preikestolen', 'Preikestolen', 'preikestolen'],
            ['Kepulauan Lofoten', 'Lofoten', 'lofoten'],
        ];
    }
}
