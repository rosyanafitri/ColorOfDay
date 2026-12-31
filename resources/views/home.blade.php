
<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ColorOfDay</title>

    <link href="{{ asset('dist/output.css') }}" rel="stylesheet">
</head>

<body class="bg-[#111827] text-slate-100 min-h-screen font-sans">

    <!-- NAVBAR -->
    <header class="sticky top-0 z-50 bg-[#111827]/90 backdrop-blur-md border-b border-slate-800">
        <div class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="{{ route('home') }}" class="text-xl font-bold text-cyan-400 md:text-2xl">
                Color<span class="text-white">OfDay</span>
            </a>

            <nav class="flex items-center gap-2 text-xs md:gap-6 md:text-base">
                <a href="#home" class="font-medium hover:text-cyan-400 transition">Beranda</a>

                <a href="#cerita" class="font-medium hover:text-cyan-400 transition hidden md:inline">
                    Rekomendasi
                </a>

                <a href="{{ route('studio') }}" class="font-medium hover:text-cyan-400 transition">
                    <span class="sm:hidden">Studio</span>
                    <span class="hidden sm:inline">Studio Warna</span>
                </a>

                <a href="{{ route('favorites') }}" class="font-medium hover:text-cyan-400 transition">
                    Favorit
                    <span id="favoriteNavCount" class="ml-1 text-cyan-400"></span>
                </a>

                <a href="{{ route('stories.history') }}" class="font-medium hover:text-cyan-400 transition">
                    <span class="sm:hidden">Riwayat</span>
                    <span class="hidden sm:inline">Riwayat Cerita</span>
                </a>
            </nav>

            <button onclick="toggleDarkMode()"
                aria-label="Ganti mode tampilan"
                class="rounded-full bg-slate-800 px-3 py-2 hover:bg-slate-700 transition">
                🌙
            </button>
        </div>
    </header>

    <!-- HERO SECTION -->
    <section id="home" class="relative overflow-hidden py-20 bg-[#111827]">
        <div class="max-w-6xl mx-auto px-6 text-center">

            <div class="inline-block mb-6 px-4 py-2 rounded-full bg-slate-800 text-cyan-400 text-sm font-semibold border border-slate-700">
                Discover Your Daily Style
            </div>

            <h1 class="text-4xl md:text-6xl font-extrabold tracking-tight text-white">
                Your Mood. <span class="text-cyan-400">Your Color.</span> Your Day.
            </h1>

            <p class="max-w-2xl mx-auto mt-6 text-lg text-slate-400">
                Ceritakan harimu dan temukan kombinasi warna, atasan, bawahan, serta aksesoris yang sempurna!
            </p>

            <a href="#cerita"
                class="inline-block mt-8 px-7 py-3 rounded-full bg-cyan-500 text-white font-bold shadow-lg shadow-cyan-500/20 hover:bg-cyan-600 transition">
                Ceritakan Harimu →
            </a>

            <div class="mt-5 flex flex-wrap justify-center gap-3">
                <a href="{{ route('studio') }}"
                    class="rounded-full border border-slate-700 bg-slate-800/60 px-5 py-2.5 text-sm font-semibold text-slate-200 hover:border-cyan-400 hover:text-cyan-300 transition">
                    🎨 Eksplorasi Studio Warna
                </a>

                <a href="{{ route('favorites') }}"
                    class="rounded-full border border-slate-700 bg-slate-800/60 px-5 py-2.5 text-sm font-semibold text-slate-200 hover:border-cyan-400 hover:text-cyan-300 transition">
                    ♡ Lihat koleksi favorit
                </a>
            </div>

        </div>
    </section>

    <!-- FEATURES SECTION -->
    <section id="fitur" class="py-16 bg-[#0B0F17]">
        <div class="max-w-6xl mx-auto px-6">

            <div class="text-center max-w-2xl mx-auto mb-12">
                <h2 class="text-3xl font-extrabold text-white">
                    Mengapa Memakai ColorOfDay?
                </h2>

                <p class="text-slate-400 mt-2">
                    Solusi cerdas memilih perpaduan warna dan outfit harianmu tanpa bikin ribet.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                <!-- Fitur 1 -->
                <div class="p-8 rounded-2xl bg-[#131C2E] border border-slate-800 hover:border-cyan-500/50 transition">
                    <div class="w-12 h-12 rounded-xl bg-cyan-500/20 text-cyan-400 flex items-center justify-center text-2xl mb-6">
                        🎨
                    </div>
                    <h3 class="text-lg font-bold text-white mb-2">Harmoni Warna Terkurasi</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Database warna menerapkan prinsip <i>1 Statement Color + Neutral Base</i> untuk memastikan kombinasi baju dan celanamu estetik & seimbang.
                    </p>
                </div>

                <!-- Fitur 2 -->
                <div class="p-8 rounded-2xl bg-[#131C2E] border border-slate-800 hover:border-cyan-500/50 transition">
                    <div class="w-12 h-12 rounded-xl bg-cyan-500/20 text-cyan-400 flex items-center justify-center text-2xl mb-6">
                        💭
                    </div>
                    <h3 class="text-lg font-bold text-white mb-2">Konteks Mood & Aktivitas</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Sistem mendeteksi aktivitas, cuaca, dan suasana hatimu (kerja, santai, hujan, galau) untuk memberikan tema yang paling pas.
                    </p>
                </div>

                <!-- Fitur 3 -->
                <div class="p-8 rounded-2xl bg-[#131C2E] border border-slate-800 hover:border-cyan-500/50 transition">
                    <div class="w-12 h-12 rounded-xl bg-cyan-500/20 text-cyan-400 flex items-center justify-center text-2xl mb-6">
                        👔
                    </div>
                    <h3 class="text-lg font-bold text-white mb-2">Rekomendasi Outfit Lengkap</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Tidak hanya warna, kamu mendapatkan ide atasan, bawahan, hingga aksesoris pendukung yang serasi secara instan.
                    </p>
                </div>

                <!-- Fitur 4 -->
                <div class="p-8 rounded-2xl bg-[#131C2E] border border-slate-800 hover:border-cyan-500/50 transition">
                    <div class="w-12 h-12 rounded-xl bg-cyan-500/20 text-cyan-400 flex items-center justify-center text-2xl mb-6">
                        💡
                    </div>
                    <h3 class="text-lg font-bold text-white mb-2">Penjelasan Alasan Mix & Match</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Dilengkapi penjelasan ilmiah/estetika simpel mengapa perpaduan warna dan pakaian tersebut cocok untuk kamu gunakan.
                    </p>
                </div>

                <!-- Fitur 5 -->
                <div class="p-8 rounded-2xl bg-[#131C2E] border border-slate-800 hover:border-cyan-500/50 transition">
                    <div class="w-12 h-12 rounded-xl bg-cyan-500/20 text-cyan-400 flex items-center justify-center text-2xl mb-6">
                        🔄
                    </div>
                    <h3 class="text-lg font-bold text-white mb-2">Eksplorasi Tanpa Batas</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Bosan dengan hasil pertama? Cukup klik tombol acak/coba lagi untuk menemukan variasi style menarik lainnya.
                    </p>
                </div>

                <!-- Fitur 6 -->
                <div class="p-8 rounded-2xl bg-[#131C2E] border border-slate-800 hover:border-cyan-500/50 transition">
                    <div class="w-12 h-12 rounded-xl bg-cyan-500/20 text-cyan-400 flex items-center justify-center text-2xl mb-6">
                        💾
                    </div>
                    <h3 class="text-lg font-bold text-white mb-2">Simpan Favoritmu</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Suka dengan kombinasi rekomendasinya? Kamu bisa menyimpan hasilnya ke memori lokal browser kapan saja.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- TRY NOW SECTION -->
    <section id="cerita" class="py-16 bg-[#111827]">
        <div class="max-w-3xl mx-auto px-6 text-center">

            <div class="mb-8">
                <span class="text-4xl">💙</span>
                <h2 class="text-3xl font-bold text-white mt-4">
                    Ready to Color Your Day?
                </h2>
                <p class="mt-2 text-slate-400">
                    Ceritakan aktivitas, cuaca, atau mood kamu hari ini.
                </p>
            </div>

            <textarea id="story"
                rows="4"
                maxlength="500"
                oninput="updateCounter()"
                placeholder="Contoh: Hari ini cuaca dingin hujan mendung, tapi aku ada rapat skripsi penting dan agak pusing..."
                class="w-full p-5 rounded-2xl border border-slate-700 bg-[#1A2333] text-white placeholder-slate-500 outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition resize-none"></textarea>

            <div class="text-right text-sm text-slate-500 mt-2">
                <span id="counter">0</span>/500
            </div>

            <button onclick="getRecommendation()"
                class="mt-4 w-full md:w-auto px-8 py-3 rounded-full bg-cyan-500 text-white font-bold shadow-lg shadow-cyan-500/20 hover:bg-cyan-600 transition">
                Dapatkan Rekomendasi Style
            </button>

            <!-- RESULT DISPLAY -->
            <div id="result" class="hidden mt-10 bg-[#1A2333] rounded-2xl p-8 text-left border border-slate-700/60 shadow-2xl">

                <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-700">
                    <div>
                        <p class="text-xs text-cyan-400 font-bold uppercase tracking-wider">
                            YOUR DAILY RECOMMENDATION
                        </p>
                        <h3 id="resultTitle" class="text-2xl font-extrabold text-white mt-1"></h3>
                    </div>

                    <div class="flex items-center gap-2">
                        <div id="colorCircleTop" class="w-10 h-10 rounded-full shadow-md border border-slate-600" title="Warna Atasan"></div>
                        <div id="colorCircleBottom" class="w-10 h-10 rounded-full shadow-md border border-slate-600" title="Warna Bawahan"></div>
                    </div>
                </div>

                <div class="space-y-4">

                    <div class="flex items-start gap-4 p-4 rounded-xl bg-[#131C2E]">
                        <span class="text-2xl">👕</span>
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase">Atasan / Baju</p>
                            <p id="resultTop" class="font-semibold text-white mt-0.5"></p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-4 rounded-xl bg-[#131C2E]">
                        <span class="text-2xl">👖</span>
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase">Bawahan / Celana / Rok</p>
                            <p id="resultBottom" class="font-semibold text-white mt-0.5"></p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-4 rounded-xl bg-[#131C2E]">
                        <span class="text-2xl">💍</span>
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase">Aksesoris & Pelengkap</p>
                            <p id="resultAcc" class="font-semibold text-white mt-0.5"></p>
                        </div>
                    </div>

                    <div class="p-4 rounded-xl bg-cyan-950/40 border border-cyan-800/50">
                        <p class="text-xs font-bold text-cyan-400 uppercase flex items-center gap-1">
                            💡 Kenapa Kombinasi Ini Harmonis & Cocok?
                        </p>
                        <p id="resultExplanation" class="text-sm text-slate-300 mt-1 leading-relaxed"></p>
                    </div>

                </div>

                <div class="flex flex-wrap gap-3 mt-8">
                    <button onclick="getRecommendation()"
                        class="px-6 py-2.5 rounded-full bg-cyan-500 text-white font-semibold hover:bg-cyan-600 transition shadow-md">
                        🔄 Coba Style Lain
                    </button>

                    <button onclick="saveRecommendation()"
                        class="px-6 py-2.5 rounded-full border border-cyan-500 text-cyan-400 font-semibold hover:bg-cyan-500/10 transition">
                        💾 Simpan
                    </button>
                </div>

                <p id="savedMessage" class="hidden mt-4 text-emerald-400 font-semibold text-sm">
                    ✓ Rekomendasi berhasil disimpan!
                </p>

                <p id="historyMessage" role="status" class="mt-4 text-sm text-slate-400" aria-live="polite"></p>

            </div>
        </div>
    </section>

    <!-- OTHER FEATURES -->
    <section class="py-16 bg-[#111827]">
        <div class="max-w-6xl mx-auto px-6">

            <div class="text-center mb-10">
                <p class="text-cyan-400 text-xs font-bold uppercase tracking-[0.2em]">
                    Temukan Lebih Banyak
                </p>
                <h2 class="mt-3 text-3xl font-extrabold text-white">
                    Pilih petualangan gayamu
                </h2>
                <p class="mt-2 text-slate-400">
                    Buat palet warna sendiri atau kumpulkan inspirasi yang kamu suka.
                </p>
            </div>

            <div class="grid gap-5 md:grid-cols-2">

                <a href="{{ route('studio') }}"
                    class="group rounded-3xl border border-slate-700 bg-gradient-to-br from-cyan-950 to-[#131C2E] p-7 transition hover:-translate-y-1 hover:border-cyan-400">
                    <span class="text-4xl">🪄</span>
                    <h3 class="mt-5 text-xl font-bold text-white">Studio Warna Interaktif</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-300">
                        Pilih suasana, acak kombinasi warna, lalu salin kode warna untuk inspirasi outfitmu.
                    </p>
                    <span class="mt-5 inline-block font-semibold text-cyan-300">
                        Buka studio warna →
                    </span>
                </a>

                <a href="{{ route('favorites') }}"
                    class="group rounded-3xl border border-slate-700 bg-gradient-to-br from-rose-950/70 to-[#131C2E] p-7 transition hover:-translate-y-1 hover:border-rose-400">
                    <span class="text-4xl">💖</span>
                    <h3 class="mt-5 text-xl font-bold text-white">Koleksi Favorit</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-300">
                        Simpan inspirasi outfit dari rekomendasi atau katalog dan temukan lagi kapan saja.
                    </p>
                    <span class="mt-5 inline-block font-semibold text-rose-300">
                        Lihat favorit →
                    </span>
                </a>

                <a href="{{ route('stories.history') }}"
                    class="group rounded-3xl border border-slate-700 bg-gradient-to-br from-cyan-950/70 to-[#131C2E] p-7 transition hover:-translate-y-1 hover:border-cyan-400 md:col-span-2">
                    <span class="text-4xl">📖</span>
                    <h3 class="mt-5 text-xl font-bold text-white">Riwayat Cerita Outfit</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-300">
                        Temukan kembali cerita yang pernah kamu kirim dan rekomendasi warnanya, tersusun dari yang terbaru.
                    </p>
                    <span class="mt-5 inline-block font-semibold text-cyan-300">
                        Lihat riwayat cerita →
                    </span>
                </a>

            </div>
        </div>
    </section>

    <!-- DATA & SEARCH -->
    <section id="data-section" class="py-16 bg-[#0B0F17]">
        <div class="max-w-6xl mx-auto px-6">

            <div class="text-center max-w-2xl mx-auto mb-10">
                <p class="text-cyan-400 uppercase tracking-[0.2em] text-xs font-bold">
                    Data & Search
                </p>
                <h2 class="text-3xl font-extrabold text-white mt-3">
                    Cari Outfit Berdasarkan Mood & Warna
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-[1.5fr_1fr_auto_auto] gap-4 items-end mb-8">

                <div>
                    <label for="searchInput" class="block text-sm font-medium text-slate-300 mb-2">
                        Search
                    </label>
                    <input id="searchInput"
                        type="text"
                        placeholder="Cari outfit, mood, atau warna..."
                        class="w-full px-4 py-3 rounded-xl border border-slate-700 bg-[#1A2333] text-white placeholder-slate-500 focus:border-cyan-500 focus:outline-none">
                </div>

                <div>
                    <label for="moodFilter" class="block text-sm font-medium text-slate-300 mb-2">
                        Filter
                    </label>
                    <select id="moodFilter"
                        class="w-full px-4 py-3 rounded-xl border border-slate-700 bg-[#1A2333] text-white focus:border-cyan-500 focus:outline-none">
                        <option value="all">Semua mood</option>
                        <option value="Professional">Professional</option>
                        <option value="Cozy">Cozy</option>
                        <option value="Trendy">Trendy</option>
                        <option value="Healing">Healing</option>
                        <option value="Summer">Summer</option>
                    </select>
                </div>

                <button id="loadDataBtn"
                    class="px-6 py-3 rounded-xl bg-cyan-500 text-white font-semibold hover:bg-cyan-600 transition">
                    Ambil data
                </button>

                <button id="resetFilterBtn"
                    class="px-6 py-3 rounded-xl border border-slate-600 text-slate-200 font-semibold hover:border-cyan-400 hover:text-cyan-400 transition">
                    Reset
                </button>

            </div>

            <div id="loadingState"
                class="hidden mb-6 rounded-xl border border-cyan-700 bg-cyan-950/30 px-4 py-3 text-cyan-300">
                Memuat data outfit...
            </div>

            <div id="errorState"
                class="hidden mb-6 rounded-xl border border-rose-700 bg-rose-950/30 px-4 py-3 text-rose-300">
            </div>

            <div class="flex items-center justify-between mb-4">
                <p class="text-slate-400 text-sm">Hasil tampilkan:</p>
                <span id="resultCount" class="text-cyan-400 font-semibold">0 item</span>
            </div>

            <div id="dataGrid" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5"></div>

        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-[#0B0F17] text-white text-center py-8 border-t border-slate-800">
        <h3 class="text-xl font-bold text-cyan-400">ColorOfDay</h3>
        <p class="mt-2 text-slate-400 text-sm">Your Mood. Your Color. Your Day.</p>
        <p class="mt-4 text-xs text-slate-600">© 2026 ColorOfDay</p>
    </footer>

    <!-- JAVASCRIPT -->
    <script src="{{ asset('src/js/script.js') }}"></script>
    <script src="{{ asset('src/js/features.js') }}"></script>

</body>
</html>
