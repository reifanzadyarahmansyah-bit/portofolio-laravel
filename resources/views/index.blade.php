<html>

<head>
    <meta charset="UTF-8">
    <title>Portofolio Saya - Beranda</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>

<body>
    <div class="container">
        <header>
            <h1>{{ $profil->judul_header }}</h1>
            <p>{{ $profil->subjudul_header }}</p>
        </header>

        <nav>
            <a href="/">Beranda</a> |
            <a href="/tentangsaya">Tentang Saya</a> |
            <a href="/kontak">Kontak</a>
        </nav>

        <main>
            <section>
                <h2>Halo! Selamat Datang di Website Saya</h2>
                <p>{{ $profil->deskripsi }}</p>
            </section>

            <section>
                <h2>Profil Singkat & Foto</h2>
                <div class="profil-box">
                    <img src="{{ asset($profil->foto) }}" alt="Foto Profil">
                    <div>
                        <h3>Hobi & Minat Belajar:</h3>
                        <ul>
                            @foreach(explode("\n", $profil->hobi) as $itemHobi)
                                <li>{{ $itemHobi }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </section>

            <footer>
                <p>Portofolio Saya. Tugas Mata Kuliah Pemrograman Web.</p>
            </footer>
    </div>
</body>

</html>