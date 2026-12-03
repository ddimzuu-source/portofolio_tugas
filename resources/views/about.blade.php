@extends('layouts.app')

@section('content')
<style>
    .about-hero {
        padding: 5rem 0 3rem;
        border-bottom: 1px solid #1a1a1a;
        margin-bottom: 4rem;
    }
    .avatar-box {
        width: 100px; height: 100px;
        border-radius: 16px;
        background: linear-gradient(135deg, #1a1a1a, #2a2a2a);
        border: 1px solid #2a2a2a;
        display: flex; align-items: center; justify-content: center;
        font-size: 2.5rem;
        margin-bottom: 1.5rem;
    }
    .skill-card {
        background: #111;
        border: 1px solid #1e1e1e;
        border-radius: 10px;
        padding: 1rem 1.2rem;
        font-size: 0.85rem;
        color: #aaa;
        transition: border-color 0.2s, color 0.2s;
        cursor: default;
    }
    .skill-card:hover { border-color: #444; color: #fff; }
    .edu-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.2rem 0;
        border-bottom: 1px solid #151515;
    }
    .edu-row:last-child { border-bottom: none; }
    .edu-school { font-weight: 500; color: #ddd; }
    .edu-year { font-size: 0.8rem; color: #555; letter-spacing: 0.05em; }
</style>

<div class="container">
    <div class="about-hero">
        <div class="fade-in">
            <div class="avatar-box"></div>
        </div>
        <h1 class="fw-bold fade-in fade-in-delay-1" style="font-size: clamp(2rem,5vw,3.5rem); letter-spacing:-0.02em;">
            {{ $data->nama }}
        </h1>
        <p class="text-secondary fade-in fade-in-delay-2" style="max-width:520px; line-height:1.8;">
            Informatics Engineering student at {{ $data->kampus }}, class of {{ $data->angkatan }}.
            Focused on AI/ML and building real things. Currently learning everything I can.
        </p>
        <div class="d-flex gap-3 fade-in fade-in-delay-3">
            <a href="{{ $data->github }}" target="_blank" class="btn-pill btn-ghost-pill" style="border-radius:999px;padding:.5rem 1.2rem;font-size:.85rem;text-decoration:none;border:1px solid #2a2a2a;color:#888;transition:all .2s;" onmouseover="this.style.color='#ccc';this.style.borderColor='#555'" onmouseout="this.style.color='#888';this.style.borderColor='#2a2a2a'">GitHub ↗</a>
            <a href="https://instagram.com/{{ $data->instagram }}" target="_blank" class="btn-pill btn-ghost-pill" style="border-radius:999px;padding:.5rem 1.2rem;font-size:.85rem;text-decoration:none;border:1px solid #2a2a2a;color:#888;transition:all .2s;" onmouseover="this.style.color='#ccc';this.style.borderColor='#555'" onmouseout="this.style.color='#888';this.style.borderColor='#2a2a2a'">Instagram ↗</a>
        </div>
    </div>

    <div class="row g-5">
        <div class="col-lg-6 fade-in fade-in-delay-1">
            <h5 class="text-uppercase" style="letter-spacing:.15em;font-size:.7rem;color:#555;margin-bottom:1.5rem;">Education</h5>
            @foreach($pendidikan as $p)
            <div class="edu-row">
                <div>
                    <div class="edu-school">{{ $p->nama_sekolah }}</div>
                </div>
                <div class="edu-year">{{ $p->tahun_masuk }} — {{ $p->tahun_keluar ?? 'Now' }}</div>
            </div>
            @endforeach
        </div>

        <div class="col-lg-6 fade-in fade-in-delay-2">
            <h5 class="text-uppercase" style="letter-spacing:.15em;font-size:.7rem;color:#555;margin-bottom:1.5rem;">Skills</h5>
            <div class="d-flex flex-wrap gap-2">
                @foreach($skills as $skill)
                <div class="skill-card">{{ $skill->nama_skill }}</div>
                @endforeach
            </div>
        </div>
    </div>

    <div style="height:5rem;"></div>
</div>
@endsection