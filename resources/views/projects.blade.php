@extends('layouts.app')

@section('content')
<style>
    .project-featured {
        background: linear-gradient(135deg, #111 0%, #161616 100%);
        border: 1px solid #2a2a2a;
        border-radius: 16px;
        padding: 2.5rem;
        margin-bottom: 1rem;
        transition: border-color 0.2s;
    }
    .project-featured:hover { border-color: #444; }
    .project-tag {
        font-size: 0.7rem;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        color: #555;
        margin-bottom: 1rem;
    }
    .tech-pill {
        background: #161616;
        border: 1px solid #222;
        border-radius: 999px;
        padding: 3px 12px;
        font-size: 0.75rem;
        color: #666;
    }
    .project-card {
        background: #0e0e0e;
        border: 1px solid #1a1a1a;
        border-radius: 12px;
        padding: 1.8rem;
        height: 100%;
        transition: border-color 0.2s, transform 0.2s;
    }
    .project-card:hover { border-color: #333; transform: translateY(-3px); }
    .project-num { font-size: 0.7rem; color: #333; margin-bottom: 0.5rem; font-family: monospace; }
</style>

<div class="container py-5">
    <div class="fade-in mb-5">
        <p style="font-size:.75rem;letter-spacing:.2em;text-transform:uppercase;color:#555;">— Work</p>
        <h2 style="font-size:clamp(2rem,5vw,3rem);font-weight:700;letter-spacing:-.02em;">Projects</h2>
    </div>

    {{-- Featured: first project --}}
    @if($proyek->count() > 0)
    @php $featured = $proyek->first(); @endphp
    <div class="project-featured fade-in fade-in-delay-1 mb-5">
        <div class="project-tag">★ Featured</div>
        <h3 class="fw-bold mb-2" style="font-size:1.8rem;">{{ $featured->judul }}</h3>
        <p class="text-secondary mb-3" style="max-width:600px;">{{ $featured->deskripsi }}</p>
        <div class="d-flex flex-wrap gap-2 mb-3">
            @foreach(explode(',', $featured->teknologi ?? '') as $tech)
                <span class="tech-pill">{{ trim($tech) }}</span>
            @endforeach
        </div>
        @if($featured->link)
            <a href="{{ $featured->link }}" target="_blank" style="color:#fff;text-decoration:none;font-size:.85rem;border-bottom:1px solid #333;padding-bottom:2px;">View Project ↗</a>
        @endif
    </div>

    {{-- Rest of projects --}}
    <div class="row g-3">
        @foreach($proyek->skip(1) as $i => $p)
        <div class="col-md-6 fade-in" style="animation-delay:{{ ($i+1)*0.1 }}s;">
            <div class="project-card">
                <div class="project-num">0{{ $i + 2 }}</div>
                <h5 class="fw-semibold mb-2">{{ $p->judul }}</h5>
                <p class="text-secondary mb-3" style="font-size:.9rem;">{{ $p->deskripsi }}</p>
                <div class="d-flex flex-wrap gap-2 mb-3">
                    @foreach(explode(',', $p->teknologi ?? '') as $tech)
                        <span class="tech-pill">{{ trim($tech) }}</span>
                    @endforeach
                </div>
                @if($p->link)
                    <a href="{{ $p->link }}" target="_blank" style="color:#666;text-decoration:none;font-size:.8rem;">View ↗</a>
                @endif
            </div>
        </div>
        @endforeach
    </div>
    @endif

    <div style="height:5rem;"></div>
</div>
@endsection