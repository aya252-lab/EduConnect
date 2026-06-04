@extends('layouts.app')

@section('content')

<style>
    :root {
        /* Bddelna had l-joz2 l l-violet modern */
        --edu-blue: #673ab7;         /* Violet Principal (Deep Purple) */
        --edu-blue-light: #f3e5f5;   /* Violet Meftouh bzzaf d l-backgrounds u borders */
        --edu-orange: #f5a623;
        --edu-orange-light: #fff3d6;
        --edu-red: #e24b4a;
        --edu-green: #639922;
        --edu-green-light: #eaf3de;
        --edu-text: #1a1a2e;
        --edu-muted: #6b7280;
        --edu-border: #e5e7eb;
        --edu-bg: #f4f6fb;
    }

    body { background: var(--edu-bg) !important; }

    /* ---- Hero ---- */
    .admin-hero {
        /* Bddelna l-gradient hna bach yji mrabat m3a l-violet jjadid */
        background: linear-gradient(135deg, #673ab7 0%, #311b92 100%);
        padding: 1.5rem 2rem;
        color: white;
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 2rem;
    }
    .btn-back {
        background: rgba(255,255,255,0.15);
        border: 1px solid rgba(255,255,255,0.3);
        color: white;
        border-radius: 8px;
        padding: 6px 14px;
        font-size: 13px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background 0.15s;
        white-space: nowrap;
    }
    .btn-back:hover { background: rgba(255,255,255,0.25); color: white; }
    .hero-title { font-size: 20px; font-weight: 700; margin-bottom: 2px; }
    .hero-sub { font-size: 13px; opacity: 0.75; margin: 0; }

    /* ---- Form Card ---- */
    .form-card {
        background: white;
        border-radius: 14px;
        border: 1px solid var(--edu-border);
        padding: 2rem;
        max-width: 680px;
        margin: 0 auto 2rem;
    }

    /* ---- Section title ---- */
    .section-title {
        font-size: 12px;
        font-weight: 700;
        color: var(--edu-blue);
        text-transform: uppercase;
        letter-spacing: 0.07em;
        padding-bottom: 8px;
        border-bottom: 2px solid var(--edu-blue-light);
        margin-bottom: 1.2rem;
    }

    /* ---- Fields ---- */
    .edu-label {
        font-size: 13px;
        font-weight: 600;
        color: var(--edu-text);
        margin-bottom: 6px;
        display: block;
    }
    .required { color: var(--edu-red); margin-left: 2px; }
    .edu-input, .edu-textarea {
        width: 100%;
        border: 1px solid var(--edu-border);
        border-radius: 8px;
        padding: 9px 12px;
        font-size: 14px;
        color: var(--edu-text);
        background: #fafafa;
        outline: none;
        transition: border-color 0.15s, box-shadow 0.15s;
        display: block;
    }
    .edu-input:focus, .edu-textarea:focus {
        border-color: var(--edu-blue);
        box-shadow: 0 0 0 3px rgba(103, 58, 183, 0.1); /* Bddelna l-RGB d shadow hna l violet */
        background: white;
    }
    .edu-input.is-invalid, .edu-textarea.is-invalid {
        border-color: var(--edu-red);
        box-shadow: 0 0 0 3px rgba(226,75,74,0.1);
    }
    .edu-textarea { resize: vertical; min-height: 90px; }
    .error-msg { font-size: 12px; color: var(--edu-red); margin-top: 4px; }

    /* ---- Hint ---- */
    .field-hint { font-size: 12px; color: var(--edu-muted); margin-top: 4px; }

    /* ---- Actions ---- */
    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding-top: 1.2rem;
        border-top: 1px solid var(--edu-border);
        margin-top: 1.5rem;
    }
    .btn-cancel {
        border: 1.5px solid var(--edu-border);
        background: transparent;
        color: var(--edu-muted);
        border-radius: 24px;
        padding: 9px 22px;
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
        transition: background 0.12s;
    }
    .btn-cancel:hover { background: var(--edu-bg); color: var(--edu-text); }
    .btn-submit {
        background: var(--edu-blue);
        color: white;
        border: none;
        border-radius: 24px;
        padding: 9px 26px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: opacity 0.15s;
    }
    .btn-submit:hover { opacity: 0.88; }
</style>

{{-- Hero --}}
<div class="admin-hero">
    <a href="{{ route('admin.ecoles.index') }}" class="btn-back">
        <i class="fas fa-arrow-left"></i> Retour
    </a>
    <div>
        <div class="hero-title"><i class="fas fa-plus-circle me-2"></i> Ajouter une nouvelle école</div>
        <p class="hero-sub">Remplissez les informations de l'université</p>
    </div>
</div>

{{-- Form --}}
<div class="container-fluid px-4">
    <div class="form-card">

        @if($errors->any())
        <div style="background:#fff0f0;border:1px solid #f5c6c6;border-radius:10px;padding:12px 16px;margin-bottom:1.2rem;font-size:13px;color:var(--edu-red);">
            <i class="fas fa-exclamation-circle me-2"></i>
            Veuillez corriger les erreurs ci-dessous.
        </div>
        @endif

        {{-- ⚡ Slah 1: Zdna enctype="multipart/form-data" bach l-fichiers y-uploadiw --}}
        <form action="{{ route('admin.ecoles.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Section : Informations --}}
            <div class="section-title">
                <i class="fas fa-university me-1"></i> Informations générales
            </div>

            <div class="row g-3 mb-3">

                {{-- Nom --}}
                <div class="col-12">
                    <label class="edu-label">Nom de l'université <span class="required">*</span></label>
                    <input type="text" name="nom" value="{{ old('nom') }}"
                           class="edu-input {{ $errors->has('nom') ? 'is-invalid' : '' }}"
                           placeholder="Ex: Harvard University, MIT..." required>
                    @error('nom') <div class="error-msg"><i class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div> @enderror
                </div>

                {{-- Ville --}}
                <div class="col-md-6">
                    <label class="edu-label">Ville <span class="required">*</span></label>
                    <input type="text" name="ville" value="{{ old('ville') }}"
                           class="edu-input {{ $errors->has('ville') ? 'is-invalid' : '' }}"
                           placeholder="Ex: Cambridge" required>
                    @error('ville') <div class="error-msg"><i class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div> @enderror
                </div>

                {{-- ⚡ Slah 2: Zdna input dyal Pays hitach required f l-Controller --}}
                <div class="col-md-6">
                    <label class="edu-label">Pays <span class="required">*</span></label>
                    <input type="text" name="pays" value="{{ old('pays') }}"
                           class="edu-input {{ $errors->has('pays') ? 'is-invalid' : '' }}"
                           placeholder="Ex: États-Unis, Maroc..." required>
                    @error('pays') <div class="error-msg"><i class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div> @enderror
                </div>

                {{-- État --}}
                <div class="col-md-12">
                    <label class="edu-label">État / Région</label>
                    <input type="text" name="etat" value="{{ old('etat') }}"
                           class="edu-input"
                           placeholder="Ex: Massachusetts">
                    <div class="field-hint">Optionnel — ex: CA, NY, TX...</div>
                </div>

                {{-- ⚡ Slah 3: Zdna l-champ dyal l-Image real b format file --}}
                <div class="col-12">
                    <label class="edu-label">Image de l'école</label>
                    <input type="file" name="image" 
                           class="edu-input {{ $errors->has('image') ? 'is-invalid' : '' }}" 
                           accept="image/*">
                    <div class="field-hint">Optionnel — Formats acceptés: JPG, PNG, JPEG (Max: 2MB)</div>
                    @error('image') <div class="error-msg"><i class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div> @enderror
                </div>

                {{-- Description --}}
                <div class="col-12">
                    <label class="edu-label">Description</label>
                    <textarea name="description" class="edu-textarea {{ $errors->has('description') ? 'is-invalid' : '' }}"
                              placeholder="Décrivez brièvement l'université (2-3 phrases)...">{{ old('description') }}</textarea>
                    @error('description') <div class="error-msg"><i class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div> @enderror
                    <div class="field-hint">Optionnel — apparaîtra sur la fiche publique de l'école</div>
                </div>

            </div>

            {{-- Actions --}}
            <div class="form-actions">
                <a href="{{ route('admin.ecoles.index') }}" class="btn-cancel">Annuler</a>
                <button type="submit" class="btn-submit">
                    <i class="fas fa-plus-circle"></i> Ajouter l'école
                </button>
            </div>

        </form>
    </div>
</div>

@endsection