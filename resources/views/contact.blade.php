@extends('layouts.app')

@section('content')
<style>
    .contact-wrap { min-height: 85vh; display: flex; align-items: center; padding: 4rem 0; }
    .contact-left h2 { font-size: clamp(2rem,5vw,3rem); font-weight: 700; letter-spacing: -.02em; margin-bottom: .5rem; }
    .contact-left p { color: #555; font-size: .95rem; line-height: 1.7; max-width: 320px; margin-bottom: 2rem; }

    .social-link {
        display: flex; align-items: center; gap: 12px;
        padding: .75rem 1rem;
        border: 1px solid #1a1a1a;
        border-radius: 10px;
        text-decoration: none;
        color: #888;
        font-size: .85rem;
        transition: all .2s;
        margin-bottom: .5rem;
    }
    .social-link:hover { border-color: #444; color: #fff; background: #111; }
    .social-icon { width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; background: #161616; border-radius: 8px; font-size: 1rem; flex-shrink: 0; }

    .form-wrap {
        background: #0d0d0d;
        border: 1px solid #1e1e1e;
        border-radius: 16px;
        padding: 2rem;
    }
    .form-floating { margin-bottom: 1rem; }
    .form-floating .form-control {
        background: #111 !important;
        border: 1px solid #222 !important;
        color: #e8e8e8 !important;
        border-radius: 10px;
        transition: border-color .2s, box-shadow .2s;
    }
    .form-floating .form-control:focus {
        border-color: #555 !important;
        box-shadow: 0 0 0 3px rgba(255,255,255,0.05) !important;
        background: #141414 !important;
    }
    .form-floating label { color: #555 !important; }
    .form-floating .form-control:focus ~ label,
    .form-floating .form-control:not(:placeholder-shown) ~ label { color: #666 !important; }

    .btn-send {
        width: 100%;
        padding: .85rem;
        background: #fff;
        color: #000;
        border: none;
        border-radius: 10px;
        font-weight: 600;
        font-size: .95rem;
        cursor: pointer;
        transition: background .2s, transform .15s;
        margin-top: .5rem;
    }
    .btn-send:hover { background: #e0e0e0; transform: translateY(-1px); }
    .btn-send:active { transform: translateY(0); }
</style>

<div class="container contact-wrap">
    <div class="row w-100 g-5 align-items-center">

        {{-- Left --}}
        <div class="col-lg-5 fade-in">
            <p style="font-size:.7rem;letter-spacing:.2em;text-transform:uppercase;color:#555;margin-bottom:1rem;">— Say hello</p>
            <h2>Let's talk.</h2>
            <p>Open for collaborations, questions, or just a conversation.</p>

            <a href="mailto:{{ $data->email }}" class="social-link">
                <div class="social-icon">✉</div>
                <div>
                    <div style="color:#ccc;font-size:.8rem;">Email</div>
                    <div style="font-size:.75rem;color:#555;">{{ $data->email }}</div>
                </div>
            </a>

            <a href="{{ $data->github }}" target="_blank" class="social-link">
                <div class="social-icon">
                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82.64-.18 1.32-.27 2-.27.68 0 1.36.09 2 .27 1.53-1.04 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.27.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.2 0 .21.15.46.55.38A8.012 8.012 0 0 0 16 8c0-4.42-3.58-8-8-8z"/>
                    </svg>
                </div>
                <div>
                    <div style="color:#ccc;font-size:.8rem;">GitHub</div>
                    <div style="font-size:.75rem;color:#555;">ddimzuu-source</div>
                </div>
            </a>

            <a href="https://instagram.com/{{ $data->instagram }}" target="_blank" class="social-link">
                <div class="social-icon">
                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.917 3.917 0 0 0-1.417.923A3.927 3.927 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.916 3.916 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.926 3.926 0 0 0-.923-1.417A3.911 3.911 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0h.003zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599.28.28.453.546.598.92.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.47 2.47 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.478 2.478 0 0 1-.92-.598 2.48 2.48 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233 0-2.136.008-2.388.046-3.231.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92.28-.28.546-.453.92-.598.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045v.002zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92zm-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217zm0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334z"/>
                    </svg>
                </div>
                <div>
                    <div style="color:#ccc;font-size:.8rem;">Instagram</div>
                    <div style="font-size:.75rem;color:#555;">@drmwnmass</div>
                </div>
            </a>
        </div>

        {{-- Right: Form --}}
        <div class="col-lg-7 fade-in fade-in-delay-2">
            <div class="form-wrap">
                <form action="/contact" method="POST">
                    @csrf
                    <div class="row g-3 mb-0">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" name="nama" id="nama" class="form-control @error('nama') is-invalid @enderror" placeholder="Name" required>
                                <label for="nama">Your Name</label>
                                @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" placeholder="Email" required>
                                <label for="email">Email Address</label>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="text" name="subjek" id="subjek" class="form-control" placeholder="Subject">
                                <label for="subjek">Subject (optional)</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <textarea name="pesan" id="pesan" class="form-control @error('pesan') is-invalid @enderror" placeholder="Message" style="height:140px;" required></textarea>
                                <label for="pesan">Message</label>
                                @error('pesan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn-send">Send Message →</button>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection