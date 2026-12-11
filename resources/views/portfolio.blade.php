<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $nama }} | Portofolio</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header class="nav">
        <a class="logo" href="#home">{{ $nama }}.</a>
        <nav><a href="#about">About</a><a href="#skills">Skills</a><a href="#projects">Projects</a><a href="#education">Education</a><a href="#contact">Contact</a></nav>
    </header>
    <main>
        <section id="home" class="two hero">
            <div>
                <p class="tag">{{ $status }}</p>
                <h1>Halo, saya<br><em>{{ $nama }}</em></h1>
                <p class="lead">{{ $perkenalan }}</p>
                <a class="btn" href="#about">About Me</a>
            </div>
            <div class="foto" role="img" aria-label="Foto profil"><span>{{ $inisial }}</span><i style="background-image:url('{{ asset('images/foto.jpg') }}')"></i></div>
        </section>

        <div class="band">
        <section id="about" class="two">
            <div><h2>About Me</h2><p class="lead">{{ $cerita }}</p></div>
            <dl class="box">
                @foreach ($biodata as $label => $nilai)
                    <dt>{{ $label }}</dt><dd>{{ $nilai }}</dd>
                @endforeach
            </dl>
        </section>
        </div>

        <section id="skills">
            <h2>Technical Skills</h2>
            <div class="grid">
                @foreach ($skills as $grup => $daftar)
                    <div class="box"><h3>{{ $grup }}</h3><ul>
                        @foreach ($daftar as $skill)
                            <li>{{ $skill }}</li>
                        @endforeach
                    </ul></div>
                @endforeach
            </div>
        </section>

        <div class="band">
        <section id="projects">
            <h2>My Projects</h2>
            <div class="grid wide">
                @foreach ($proyek as $p)
                <article class="card">
                    <div class="shot" style="background-image:url('{{ asset($p['gambar']) }}')"></div>
                    <div class="isi"><h3>{{ $p['judul'] }}</h3><p>{{ $p['deskripsi'] }}</p>@foreach ($p['teknologi'] as $t)<span class="chip">{{ $t }}</span>@endforeach</div>
                </article>
                @endforeach
            </div>
        </section>
        </div>

        <section id="education">
            <h2>Education</h2>
            <ol class="timeline">
                @foreach ($pendidikan as $e)
                    <li><small>{{ $e['tahun'] }}</small><h3>{{ $e['tempat'] }}</h3><p>{{ $e['ket'] }}</p></li>
                @endforeach
            </ol>
        </section>

        <section id="contact">
            <h2>Let's work together</h2>
            <p class="lead">Silakan hubungi saya melalui salah satu kontak berikut.</p>
            <div class="links">
                @foreach ($kontak as $label => $url)
                    <a href="{{ $url }}" target="_blank" rel="noopener">{{ $label }}</a>
                @endforeach
            </div>
        </section>
    </main>
    <footer>&copy; {{ $nama }}</footer>
</body>
</html>
