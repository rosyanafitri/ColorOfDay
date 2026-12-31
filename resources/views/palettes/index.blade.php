
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Color Of Day</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 30px;
            margin: 0;
        }

        h1, .subtitle {
            text-align: center;
        }

        .form-container {
            background: white;
            max-width: 500px;
            margin: 25px auto;
            padding: 20px;
            border-radius: 12px;
        }

        input, button {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
        }

        input[type="color"] {
            height: 45px;
        }

        button {
            cursor: pointer;
            border: none;
            border-radius: 6px;
            background: #333;
            color: white;
        }

        button:hover {
            opacity: 0.85;
        }

        .logout {
            background: #c0392b;
            max-width: 150px;
            display: block;
            margin: 20px auto;
        }

        .card {
            background: white;
            width: 280px;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 8px #ddd;
        }

        .card img {
            width: 100%;
            height: 160px;
            object-fit: cover;
            border-radius: 8px;
            margin-top: 10px;
        }

        #palette-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }

        .colors {
            display: flex;
            gap: 8px;
            margin: 12px 0;
        }

        .color {
            width: 50px;
            height: 50px;
            border-radius: 8px;
        }

        .actions {
            display: flex;
            gap: 8px;
            margin-top: 15px;
        }

        .actions button {
            flex: 1;
        }

        .delete {
            background: #c0392b;
        }

        .hidden {
            display: none;
        }

        .message {
            text-align: center;
            margin: 15px;
        }
    </style>
</head>

<body>

    <h1>Color Of Day</h1>
    <p class="subtitle">Kelola Palette Warna</p>

    <!-- LOGIN ADMIN -->
    <div class="form-container" id="login-container">
        <h2>Login Admin</h2>

        <form id="login-form">
            <label>Email</label>
            <input
                type="email"
                id="login-email"
                placeholder="Masukkan email admin"
                required
            >

            <label>Password</label>
            <input
                type="password"
                id="login-password"
                placeholder="Masukkan password"
                required
            >

            <button type="submit">Login</button>
        </form>
    </div>

    <!-- AREA ADMIN -->
    <div id="admin-container" class="hidden">

        <button
            type="button"
            class="logout"
            id="logout-button"
        >
            Logout
        </button>

        <!-- FORM TAMBAH DAN EDIT -->
        <div class="form-container">
            <h2 id="form-title">Tambah Palette</h2>

            <form id="palette-form">

                <input type="hidden" id="palette-id">

                <label>Nama Palette</label>
                <input
                    type="text"
                    id="nama_palette"
                    placeholder="Contoh: Ocean Blue"
                    required
                >

                <label>Kategori</label>
                <input
                    type="text"
                    id="kategori"
                    placeholder="Contoh: Calm"
                    required
                >

                <label>Warna 1</label>
                <input type="color" id="warna1" value="#F4A261">

                <label>Warna 2</label>
                <input type="color" id="warna2" value="#E9C46A">

                <label>Warna 3</label>
                <input type="color" id="warna3" value="#264653">

                <label>Gambar Palette (Opsional)</label>
                <input
                    type="file"
                    id="image"
                    accept="image/png,image/jpeg,image/webp"
                >

                <button type="submit">Simpan Palette</button>

                <button
                    type="button"
                    id="reset-button"
                >
                    Batal / Reset
                </button>

            </form>
        </div>

        <!-- DAFTAR PALETTE -->
        <h2 style="text-align:center">Daftar Palette</h2>

        <p id="loading-message" class="message"></p>

        <div id="palette-container"></div>

    </div>

    <script>
        // KONFIGURASI API
        const API = '/api/palettes';
        const LOGIN_API = '/api/login';
        const LOGOUT_API = '/api/logout';

        // MENGAMBIL TOKEN
        function getToken() {
            return localStorage.getItem('token');
        }

        // HEADER UNTUK REQUEST API
        function getHeaders() {
            return {
                'Accept': 'application/json',
                'Authorization': `Bearer ${getToken()}`
            };
        }

        // MENANGANI RESPONSE API
        async function handleResponse(response) {
            const result = await response.json().catch(() => ({}));

            if (response.status === 401) {
                logoutAdmin(false);
                throw new Error('Sesi login berakhir. Silakan login kembali.');
            }

            if (!response.ok) {
                const message = result.message ||
                    'Terjadi kesalahan pada server';

                throw new Error(message);
            }

            return result;
        }

        // MENAMPILKAN AREA BERDASARKAN STATUS LOGIN
        function updateLoginDisplay() {
            const isLoggedIn = !!getToken();

            document.getElementById('login-container').style.display =
                isLoggedIn ? 'none' : 'block';

            document.getElementById('admin-container').style.display =
                isLoggedIn ? 'block' : 'none';
        }

        // LOGIN ADMIN
        document.getElementById('login-form')
            .addEventListener('submit', async function(event) {

                event.preventDefault();

                const email =
                    document.getElementById('login-email').value;

                const password =
                    document.getElementById('login-password').value;

                try {
                    const response = await fetch(LOGIN_API, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            email: email,
                            password: password
                        })
                    });

                    const result = await handleResponse(response);

                    localStorage.setItem('token', result.token);

                    alert('Login berhasil!');

                    document.getElementById('login-form').reset();

                    updateLoginDisplay();

                    loadPalettes();

                } catch (error) {
                    alert(error.message);
                }
            });

        // LOGOUT ADMIN
        async function logoutAdmin(sendRequest = true) {

            if (sendRequest && getToken()) {
                try {
                    await fetch(LOGOUT_API, {
                        method: 'POST',
                        headers: getHeaders()
                    });
                } catch (error) {
                    console.error(error);
                }
            }

            localStorage.removeItem('token');

            document.getElementById('palette-container').innerHTML = '';

            resetForm();
            updateLoginDisplay();

            if (sendRequest) {
                alert('Berhasil logout!');
            }
        }

        document.getElementById('logout-button')
            .addEventListener('click', function() {
                logoutAdmin();
            });

        // READ: MENGAMBIL SEMUA PALETTE
        async function loadPalettes() {

            const container =
                document.getElementById('palette-container');

            const loading =
                document.getElementById('loading-message');

            loading.textContent = 'Memuat data palette...';

            try {
                const response = await fetch(API, {
                    method: 'GET',
                    headers: getHeaders()
                });

                const result = await handleResponse(response);

                container.innerHTML = '';

                if (!result.data || result.data.length === 0) {
                    loading.textContent = 'Belum ada data palette.';
                    return;
                }

                loading.textContent = '';

                result.data.forEach(palette => {

                    const card = document.createElement('div');
                    card.className = 'card';

                    const title = document.createElement('h2');
                    title.textContent = palette.nama_palette;

                    const category = document.createElement('p');
                    category.textContent = 'Kategori: ' + palette.kategori;

                    card.appendChild(title);
                    card.appendChild(category);

                    // MENAMPILKAN GAMBAR
                    if (palette.image) {
                        const image = document.createElement('img');
                        image.src = '/storage/' + palette.image;
                        image.alt = palette.nama_palette;
                        card.appendChild(image);
                    }

                    // MENAMPILKAN WARNA
                    const colors = document.createElement('div');
                    colors.className = 'colors';

                    (palette.array_warna || []).forEach(warna => {
                        const color = document.createElement('div');
                        color.className = 'color';
                        color.style.backgroundColor = warna;
                        color.title = warna;

                        colors.appendChild(color);
                    });

                    card.appendChild(colors);

                    // TOMBOL EDIT DAN HAPUS
                    const actions = document.createElement('div');
                    actions.className = 'actions';

                    const editButton = document.createElement('button');
                    editButton.textContent = 'Edit';
                    editButton.addEventListener('click', () => {
                        editPalette(palette.id);
                    });

                    const deleteButton = document.createElement('button');
                    deleteButton.textContent = 'Hapus';
                    deleteButton.className = 'delete';
                    deleteButton.addEventListener('click', () => {
                        deletePalette(palette.id);
                    });

                    actions.appendChild(editButton);
                    actions.appendChild(deleteButton);

                    card.appendChild(actions);
                    container.appendChild(card);
                });

            } catch (error) {
                loading.textContent = error.message;
            }
        }

        // CREATE DAN UPDATE
        document.getElementById('palette-form')
            .addEventListener('submit', async function(event) {

                event.preventDefault();

                const id =
                    document.getElementById('palette-id').value;

                const formData = new FormData();

                formData.append(
                    'nama_palette',
                    document.getElementById('nama_palette').value
                );

                formData.append(
                    'kategori',
                    document.getElementById('kategori').value
                );

                formData.append(
                    'array_warna[]',
                    document.getElementById('warna1').value
                );

                formData.append(
                    'array_warna[]',
                    document.getElementById('warna2').value
                );

                formData.append(
                    'array_warna[]',
                    document.getElementById('warna3').value
                );

                const image =
                    document.getElementById('image').files[0];

                if (image) {
                    formData.append('image', image);
                }

                let url = API;

                if (id) {
                    url = `${API}/${id}`;
                    formData.append('_method', 'PUT');
                }

                try {
                    const response = await fetch(url, {
                        method: 'POST',
                        headers: getHeaders(),
                        body: formData
                    });

                    await handleResponse(response);

                    alert(
                        id
                            ? 'Palette berhasil diperbarui!'
                            : 'Palette berhasil ditambahkan!'
                    );

                    resetForm();
                    loadPalettes();

                } catch (error) {
                    alert(error.message);
                }
            });

        // MENGAMBIL SATU PALETTE UNTUK DIEDIT
        async function editPalette(id) {

            try {
                const response = await fetch(`${API}/${id}`, {
                    method: 'GET',
                    headers: getHeaders()
                });

                const result = await handleResponse(response);

                const palette = result.data;

                document.getElementById('palette-id').value =
                    palette.id;

                document.getElementById('nama_palette').value =
                    palette.nama_palette;

                document.getElementById('kategori').value =
                    palette.kategori;

                document.getElementById('warna1').value =
                    palette.array_warna[0] || '#F4A261';

                document.getElementById('warna2').value =
                    palette.array_warna[1] || '#E9C46A';

                document.getElementById('warna3').value =
                    palette.array_warna[2] || '#264653';

                document.getElementById('form-title').textContent =
                    'Edit Palette';

                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });

            } catch (error) {
                alert(error.message);
            }
        }

        // DELETE: MENGHAPUS PALETTE
        async function deletePalette(id) {

            const confirmation = confirm(
                'Yakin ingin menghapus palette ini?'
            );

            if (!confirmation) {
                return;
            }

            try {
                const response = await fetch(`${API}/${id}`, {
                    method: 'DELETE',
                    headers: getHeaders()
                });

                await handleResponse(response);

                alert('Palette berhasil dihapus!');

                loadPalettes();

            } catch (error) {
                alert(error.message);
            }
        }

        // RESET FORM
        function resetForm() {

            document.getElementById('palette-form').reset();

            document.getElementById('palette-id').value = '';

            document.getElementById('form-title').textContent =
                'Tambah Palette';
        }

        document.getElementById('reset-button')
            .addEventListener('click', resetForm);

        // CEK STATUS LOGIN SAAT HALAMAN DIBUKA
        updateLoginDisplay();

        if (getToken()) {
            loadPalettes();
        }

    </script>

</body>
</html>
