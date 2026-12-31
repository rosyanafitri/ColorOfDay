
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>RIWAYAT TEST COLOROFDAY</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #111111;
            color: #f5f5f5;
            min-height: 100vh;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 22px 8%;
            border-bottom: 1px solid #292929;
        }

        .logo {
            font-size: 23px;
            font-weight: bold;
            color: white;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 25px;
        }

        .nav-links a {
            color: #aaa;
            text-decoration: none;
            font-size: 14px;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: white;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 60px 24px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 35px;
        }

        .header h1 {
            font-size: 34px;
            margin-bottom: 10px;
        }

        .header p {
            color: #999;
            font-size: 14px;
            line-height: 1.6;
        }

        .refresh-btn {
            padding: 12px 20px;
            background: white;
            color: #111;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        .refresh-btn:hover {
            background: #ddd;
        }

        .refresh-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .status {
            text-align: center;
            padding: 45px 20px;
            color: #aaa;
            background: #1b1b1b;
            border: 1px solid #303030;
            border-radius: 12px;
        }

        .status.error {
            color: #ff8585;
        }

        .story-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .story-card {
            background: #1b1b1b;
            border: 1px solid #303030;
            border-radius: 12px;
            padding: 25px;
            transition: 0.2s;
        }

        .story-card:hover {
            border-color: #666;
            transform: translateY(-3px);
        }

        .story-date {
            font-size: 12px;
            color: #888;
            margin-bottom: 13px;
        }

        .story-title {
            font-size: 21px;
            margin-bottom: 14px;
            color: white;
        }

        .story-content {
            color: #bbb;
            font-size: 14px;
            line-height: 1.8;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
            margin-bottom: 22px;
        }

        .color-heading {
            font-size: 13px;
            color: #999;
            margin-bottom: 12px;
        }

        .color-list {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
        }

        .color-item {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #292929;
            border: 1px solid #3a3a3a;
            border-radius: 30px;
            padding: 7px 12px;
            font-size: 12px;
            color: #ddd;
        }

        .color-dot {
            width: 13px;
            height: 13px;
            border-radius: 50%;
            border: 1px solid #777;
            flex-shrink: 0;
        }

        footer {
            text-align: center;
            padding: 30px 15px;
            border-top: 1px solid #292929;
            color: #777;
            font-size: 12px;
            margin-top: 50px;
        }

        @media (max-width: 650px) {
            nav {
                padding: 18px 5%;
                flex-direction: column;
                gap: 17px;
            }

            .nav-links {
                gap: 15px;
                flex-wrap: wrap;
                justify-content: center;
            }

            .container {
                padding: 40px 18px;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
            }

            .header h1 {
                font-size: 28px;
            }

            .story-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <nav>
        <a href="{{ route('home') }}" class="logo">
            ColorOfDay.
        </a>

        <div class="nav-links">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('studio') }}">Studio Warna</a>
            <a href="{{ route('favorites') }}">Favorit</a>
            <a href="{{ route('stories.history') }}" class="active">
                Riwayat
            </a>
        </div>
    </nav>

    <main class="container">

        <section class="header">
            <div>
                <h1>Riwayat Cerita</h1>
                <p>
                    Semua cerita dan rekomendasi warna yang pernah
                    kamu simpan akan ditampilkan di sini.
                </p>
            </div>

            <button class="refresh-btn" id="refreshBtn">
                Refresh Riwayat
            </button>
        </section>

        <div id="status" class="status">
            Memuat riwayat cerita...
        </div>

        <section id="storyGrid" class="story-grid"></section>

    </main>

    <footer>
        ColorOfDay &copy; {{ date('Y') }}. All rights reserved.
    </footer>

    <script>
        const API_URL = "{{ url('/api/stories') }}";

        const storyGrid = document.getElementById('storyGrid');
        const statusBox = document.getElementById('status');
        const refreshBtn = document.getElementById('refreshBtn');

        const colorMap = {
            'Off-White Cream': '#F5F0E6',
            'Classic Denim Blue': '#426A8C',
            'Pure White': '#FFFFFF',
            'Charcoal Dark Grey': '#36454F',
            'Soft Beige / Oatmeal': '#D8C3A5',
            'Jet Black': '#171717',
            'Sage Green': '#9CAF88',
            'Sand Khaki / Cream': '#C8B89A',
            'Terracotta Warm': '#C66B4E',
            'Off-White / Beige': '#E9DFCC',
            'Mocha / Chocolate': '#795548',
            'Soft Ivory Cream': '#F2EAD3',
            'Mustard Gold': '#D4A72C',
            'Deep Navy Blue': '#172A46',
            'Dusty Rose / Mauve': '#C08081',
            'Light Grey / Off-White': '#DADADA',
            'Sky Blue Breeze': '#87CEEB',
            'White / Light Khaki': '#EDE8D5',
            'Burgundy Wine': '#800020',
            'Black / Dark Denim': '#252A34',
            'Lilac Lavender': '#C8A2C8',
            'Cloudy White': '#F5F5F5',
            'Olive Green': '#808000',
            'Warm Cream / Off-White': '#F3E5C8'
        };

        function showStatus(message, isError = false) {
            statusBox.style.display = 'block';
            statusBox.className = isError ? 'status error' : 'status';
            statusBox.textContent = message;
            storyGrid.innerHTML = '';
        }

        function formatDate(dateValue) {
            if (!dateValue) return 'Tanggal tidak tersedia';

            const date = new Date(dateValue);

            if (Number.isNaN(date.getTime())) {
                return 'Tanggal tidak tersedia';
            }

            return date.toLocaleString('id-ID', {
                day: 'numeric',
                month: 'long',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        }

        function normalizeColors(colors) {
            if (Array.isArray(colors)) {
                return colors;
            }

            if (typeof colors === 'string') {
                try {
                    const parsed = JSON.parse(colors);
                    return Array.isArray(parsed) ? parsed : [];
                } catch {
                    return [];
                }
            }

            return [];
        }

        function createColorItem(colorName) {
            const item = document.createElement('div');
            item.className = 'color-item';

            const dot = document.createElement('span');
            dot.className = 'color-dot';
            dot.style.backgroundColor = colorMap[colorName] || '#888';

            const name = document.createElement('span');
            name.textContent = colorName;

            item.appendChild(dot);
            item.appendChild(name);

            return item;
        }

        function createStoryCard(story) {
            const card = document.createElement('article');
            card.className = 'story-card';

            const date = document.createElement('div');
            date.className = 'story-date';
            date.textContent = formatDate(story.created_at);

            const title = document.createElement('h2');
            title.className = 'story-title';
            title.textContent = story.judul_cerita || 'Cerita Tanpa Judul';

            const content = document.createElement('p');
            content.className = 'story-content';
            content.textContent = story.isi_cerita || '';

            const colorHeading = document.createElement('div');
            colorHeading.className = 'color-heading';
            colorHeading.textContent = 'Rekomendasi Warna';

            const colorList = document.createElement('div');
            colorList.className = 'color-list';

            const colors = normalizeColors(story.rekomendasi_warna);

            if (colors.length > 0) {
                colors.forEach(color => {
                    colorList.appendChild(createColorItem(color));
                });
            } else {
                const empty = document.createElement('span');
                empty.textContent = 'Belum ada rekomendasi warna.';
                empty.style.color = '#888';
                empty.style.fontSize = '12px';
                colorList.appendChild(empty);
            }

            card.appendChild(date);
            card.appendChild(title);
            card.appendChild(content);
            card.appendChild(colorHeading);
            card.appendChild(colorList);

            return card;
        }

        async function loadStories() {
            refreshBtn.disabled = true;
            refreshBtn.textContent = 'Memuat...';

            showStatus('Memuat riwayat cerita...');

            try {
                const response = await fetch(API_URL, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error(
                        `Gagal mengambil data. HTTP ${response.status}`
                    );
                }

                const result = await response.json();

                const stories = Array.isArray(result)
                    ? result
                    : result.data;

                if (!Array.isArray(stories)) {
                    throw new Error('Format data riwayat tidak valid.');
                }

                if (stories.length === 0) {
                    showStatus('Belum ada riwayat cerita yang tersimpan.');
                    return;
                }

                statusBox.style.display = 'none';

                stories.forEach(story => {
                    storyGrid.appendChild(createStoryCard(story));
                });

            } catch (error) {
                console.error('Story API Error:', error);

                showStatus(
                    'Gagal memuat riwayat cerita. Periksa koneksi server dan endpoint API.',
                    true
                );

            } finally {
                refreshBtn.disabled = false;
                refreshBtn.textContent = 'Refresh Riwayat';
            }
        }

        refreshBtn.addEventListener('click', loadStories);

        document.addEventListener('DOMContentLoaded', loadStories);
    </script>

</body>
</html>
