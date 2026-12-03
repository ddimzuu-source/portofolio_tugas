@extends('layouts.app')

@section('content')

<style>
    .hero { min-height: 100vh; display: flex; align-items: center; position: relative; overflow: hidden; }
    .hero::before {
        content: '';
        position: absolute;
        width: 600px; height: 600px;
        background: radial-gradient(circle, rgba(255,255,255,0.04) 0%, transparent 70%);
        top: -100px; right: -100px;
        pointer-events: none;
    }
    .hero::after {
        content: '';
        position: absolute;
        width: 400px; height: 400px;
        background: radial-gradient(circle, rgba(255,255,255,0.03) 0%, transparent 70%);
        bottom: 0; left: -80px;
        pointer-events: none;
    }

    .hero-label {
        font-size: 0.75rem;
        letter-spacing: 0.25em;
        text-transform: uppercase;
        color: #666;
        margin-bottom: 1.5rem;
    }

    .hero-name {
        font-size: clamp(3rem, 8vw, 6rem);
        font-weight: 800;
        line-height: 1.05;
        letter-spacing: -0.03em;
        background: linear-gradient(160deg, #ffffff 30%, #555 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 1.5rem;
    }

    .hero-desc {
        font-size: 1.1rem;
        color: #666;
        max-width: 480px;
        line-height: 1.7;
        margin-bottom: 2.5rem;
    }

    .hero-desc span { color: #aaa; }

    .btn-pill {
        border-radius: 999px;
        padding: 0.6rem 1.6rem;
        font-size: 0.9rem;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .btn-primary-pill {
        background: #fff;
        color: #000;
        border: 1px solid #fff;
    }
    .btn-primary-pill:hover { background: #ddd; border-color: #ddd; color: #000; }
    .btn-ghost-pill {
        background: transparent;
        color: #888;
        border: 1px solid #2a2a2a;
    }
    .btn-ghost-pill:hover { border-color: #555; color: #ccc; }

    .hero-links { display: flex; gap: 1.5rem; margin-top: 3rem; }
    .hero-link {
        font-size: 0.8rem;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: #444;
        text-decoration: none;
        transition: color 0.2s;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .hero-link:hover { color: #aaa; }
    .hero-link::after { content: '↗'; font-size: 0.7rem; }

    .hero-stats {
        display: flex;
        gap: 2.5rem;
        margin-top: 4rem;
        padding-top: 2rem;
        border-top: 1px solid #1a1a1a;
    }
    .stat-num {
        font-size: 1.8rem;
        font-weight: 700;
        color: #fff;
        line-height: 1;
    }
    .stat-label {
        font-size: 0.75rem;
        color: #555;
        margin-top: 4px;
        letter-spacing: 0.05em;
    }

    .scroll-hint {
        position: absolute;
        bottom: 2rem;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
        color: #333;
        font-size: 0.7rem;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        animation: bounce 2s infinite;
    }
    .scroll-hint::after {
        content: '';
        width: 1px;
        height: 40px;
        background: linear-gradient(to bottom, #333, transparent);
    }
    @keyframes bounce {
        0%, 100% { transform: translateX(-50%) translateY(0); }
        50% { transform: translateX(-50%) translateY(6px); }
    }
</style>

<section class="hero">
    <div class="container" style="position: relative; z-index: 1;">
        <div class="row">
            <div class="col-lg-8">

                <p class="hero-label fade-in">— Available for projects</p>

                <h1 class="hero-name fade-in fade-in-delay-1">{{ $data->nama }}</h1>

                <p class="hero-desc fade-in fade-in-delay-2">
                    Informatics Engineering student at <span>{{ $data->kampus }}</span>, class of <span>{{ $data->angkatan }}</span>.<br>
                   Building toward <span id="typing"></span> — one project at a time.
                </p>

                <div class="d-flex flex-wrap gap-3 fade-in fade-in-delay-3">
                    <a href="/projects" class="btn-pill btn-primary-pill">View Projects</a>
                    <a href="/about" class="btn-pill btn-ghost-pill">About Me</a>
                    <a href="/contact" class="btn-pill btn-ghost-pill">Contact</a>
                </div>

                <div class="hero-links fade-in fade-in-delay-4">
                    <a href="{{ $data->github }}" target="_blank" class="hero-link">GitHub</a>
                    <a href="https://instagram.com/{{ $data->instagram }}" target="_blank" class="hero-link">Instagram</a>
                </div>

                <div class="hero-stats fade-in fade-in-delay-4">
                    <div>
                        <div class="stat-num">3+</div>
                        <div class="stat-label">Projects</div>
                    </div>
                    <div>
                        <div class="stat-num">3rd</div>
                        <div class="stat-label">Semester</div>
                    </div>
                    <div>
                        <div class="stat-num">∞</div>
                        <div class="stat-label">Things to learn</div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="scroll-hint">scroll</div>
</section>
<script>
    
const words = ['AI/ML Engineering', 'Vibe Coder', 'Open Source', 'something great'];
let i = 0, j = 0, del = false;
const el = document.getElementById('typing');
function type() {
    if (!el) return;
    const word = words[i];
    el.textContent = del ? word.slice(0, j--) : word.slice(0, j++);
    el.style.borderRight = '2px solid #fff';
    if (!del && j > word.length) { del = true; setTimeout(type, 1200); return; }
    if (del && j < 0) { del = false; i = (i + 1) % words.length; j = 0; }
    setTimeout(type, del ? 40 : 80);
}
type();
</script>
@endsection