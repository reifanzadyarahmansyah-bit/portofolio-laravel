<html>
<head>
    <meta charset="UTF-8">
    <title>Portofolio Saya - Kontak</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">

    <style>
        .form-info {
            background-color: #fef9e7;
            padding: 10px;
            border: 1px dashed #f39c12;
            margin-bottom: 15px;
            font-size: 13px;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            padding: 10px;
            border: 1px solid #c3e6cb;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

    <div class="container">
        <header>
            <h1>Hubungi Saya</h1>
            <p>Kirimkan Pesan Melalui Form di Bawah Ini</p>
        </header>

        <nav>
            <a href="/">Beranda</a> |
            <a href="/tentangsaya">Tentang Saya</a> |
            <a href="/kontak">Kontak</a>
        </nav>

        <main>
            <section class="form-info">
                <h3 style="margin-top:0; color: #d35400;">Informasi Kontak Langsung</h3>
                <p>Email: reifan.zadya@students.paramadina.ac.id</p>
                <p>Alamat: Jalan SMA 48</p>
                <p>Telepon: +62 895-3266-84971</p>
                <p>Instagram: @reifanzadya</p>
            </section>

            <section>
                <h2>Formulir Pesan</h2>

                @if(session('success'))
                    <div class="alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('kontak.kirim') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="nama">Nama Lengkap:</label>
                        <input type="text" id="nama" name="nama" value="{{ old('nama') }}" placeholder="Masukkan nama Anda..." required>
                        @error('nama') <small style="color: red;">{{ $message }}</small> @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">Alamat Email:</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="contoh@email.com" required>
                        @error('email') <small style="color: red;">{{ $message }}</small> @enderror
                    </div>

                    <div class="form-group">
                        <label for="subjek">Subjek Pesan:</label>
                        <input type="text" id="subjek" name="subjek" value="{{ old('subjek') }}" placeholder="Judul pesan...">
                        @error('subjek') <small style="color: red;">{{ $message }}</small> @enderror
                    </div>

                    <div class="form-group">
                        <label for="pesan">Isi Pesan:</label>
                        <textarea id="pesan" name="pesan" rows="4" placeholder="Tuliskan pesan Anda di sini..." required>{{ old('pesan') }}</textarea>
                        @error('pesan') <small style="color: red;">{{ $message }}</small> @enderror
                    </div>

                    <button type="submit" class="btn-submit">Kirim Pesan</button>
                    <button type="reset" class="btn-reset">Reset Form</button>
                </form>
            </section>

        </main>

        <footer>
            <p>Portofolio Saya. Tugas Mata Kuliah Pemrograman Web.</p>
        </footer>
    </div>

</body>

</html>