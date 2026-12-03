<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css">
    <style>
        body { font-family: 'Times New Roman', Times, serif; background-color: #f8f8f8; }
        .navbar { background-color: #343a40; }
        .navbar-brand, .nav-link { color: #fafafa; }
        .nav-link:hover { color: #adb5bd; }
        section { padding-top: 55px; padding-bottom: 55px; }
        section:nth-child(even) { background-color: #ffffff; }
        #home { background-color: #343a40; color: #ffffff; padding-top: 80px; padding-bottom: 80px; }
        #home p { color: #adb5bd; }
        html { scroll-behavior: smooth; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#home">Portfolio</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#aboutme">About Me</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
            </ul>
        </div>
    </div>
</nav>

<section id="home">
    <div class="container">
        <h1 class="display-5 fw-bold">Hello, I'm {{ $data->nama }}</h1>
        <p class="lead">Computer Science student exploring web development.</p>
    </div>
</section>

<section id="aboutme">
    <div class="container">
        <h2>About Me</h2>
        <hr>
        <p>I'm {{ $data->nama }}, a Computer Science student at {{ $data->kampus }}.</p>

        <h5 class="mt-4">Education</h5>
        <table class="table table-bordered mt-2">
            <thead><tr><th>School/College</th><th>Year</th></tr></thead>
            <tbody>
                @foreach($pendidikan as $p)
                <tr>
                    <td>{{ $p->nama_sekolah }}</td>
                    <td>{{ $p->tahun_masuk }} – {{ $p->tahun_keluar ?? 'now' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <h5 class="mt-4">Skills</h5>
        @foreach($skills as $s)
            <span class="badge bg-dark me-1">{{ $s->nama_skill }}</span>
        @endforeach

        <h5 class="mt-4">Visit my GitHub</h5>
        <a href="https://github.com/{{ $data->github }}" target="_blank" class="btn btn-dark">Click Here</a>
    </div>
</section>

<section id="contact">
    <div class="container">
        <h2>Contact</h2>
        <hr>
        <p>Email: <a href="mailto:{{ $data->email }}" class="link-dark">{{ $data->email }}</a></p>
        <p>GitHub: <a href="https://github.com/{{ $data->github }}" target="_blank" class="link-dark">{{ $data->github }}</a></p>
        <p>Instagram: <a href="https://www.instagram.com/{{ $data->instagram }}" target="_blank" class="link-dark">{{ $data->instagram }}</a></p>
    </div>
</section>

<footer class="bg-dark text-white text-center py-3">
    <p class="mb-0">&copy; 2026 Portfolio {{ $data->nama }}</p>
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
</body>
</html>
