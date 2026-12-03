<html>
<head>
    <meta charset="UTF-8">
    <title>Portofolio Saya - Tentang Saya</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
    <div class="container">
        <header>
            <h1>Tentang Saya</h1>
            <p>Riwayat Pendidikan, Pengalaman & Target Skill</p>
        </header>

        <nav>
            <a href="/">Beranda</a> |
            <a href="/tentangsaya">Tentang Saya</a> |
            <a href="/kontak">Kontak</a>
        </nav>

        <main>
            <section>
                <h2>Riwayat Pendidikan</h2>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tingkat</th>
                            <th>Nama Sekolah / Instansi</th>
                            <th>Tahun</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pendidikans as $index => $edu)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $edu->judul }}</td>
                            <td>{{ $edu->keterangan }}</td>
                            <td>
                                {{ $edu->tahun }}
                                @if($edu->status)
                                    <span class="badge">{{ $edu->status }}</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </section>

            <section>
                <h2>Riwayat Pengalaman</h2>
                <ol>
                    @foreach($pengalamans as $exp)
                    <li>
                        {{ $exp->judul }} ({{ $exp->tahun }})
                        @if($exp->status)
                            <span class="badge">{{ $exp->status }}</span>
                        @endif
                    </li>
                    @endforeach
                </ol>
            </section>

            <section>
                <h2>Target Pembelajaran Skill</h2>
                <ol>
                    @foreach($skills as $skill)
                        <li>{{ $skill->judul }}</li>
                    @endforeach
                </ol>
            </section>
        </main>

        <footer>
            <p>Portofolio Saya. Tugas Mata Kuliah Pemrograman Web.</p>
        </footer>
    </div>
</body>
</html>