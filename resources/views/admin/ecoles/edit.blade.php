@extends('layouts.app')

@section('content')
<style>
    .detail-hero {
        background: linear-gradient(135deg, #1a1a2e 0%, #2d1b69 60%, #4c1d95 100%);
        padding: 60px 0;
        color: white;
    }
    .detail-badge {
        background: rgba(255,255,255,0.15);
        border-radius: 50px;
        padding: 6px 18px;
        font-size: 0.85rem;
        display: inline-block;
    }
    .edit-badge {
        background: #7c3aed;
        border-radius: 50px;
        padding: 5px 16px;
        font-size: 0.82rem;
        font-weight: 600;
        display: inline-block;
        margin-left: 8px;
    }
    .hero-avatar {
        width: 80px; height: 80px;
        border-radius: 20px;
        background: rgba(255,255,255,0.15);
        border: 2px solid rgba(255,255,255,0.25);
        display: flex; align-items: center; justify-content: center;
        font-size: 32px; font-weight: 800; color: white;
        flex-shrink: 0;
    }
    .info-card {
        border-radius: 20px;
        border: none;
        box-shadow: 0 5px 20px rgba(0,0,0,0.07);
        padding: 30px;
    }
    .stat-box {
        background: #f8f9ff;
        border-radius: 16px;
        padding: 20px;
        text-align: center;
        border: 1px solid #eef0ff;
    }
    .stat-number {
        font-size: 2rem;
        font-weight: 700;
        line-height: 1;
    }
    .stat-label {
        font-size: 0.78rem;
        color: #888;
        margin-top: 8px;
    }
    .info-item {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 15px 0;
        border-bottom: 1px solid #f0f0f0;
    }
    .info-item:last-child { border-bottom: none; }
    .info-icon {
        width: 45px; height: 45px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 18px; flex-shrink: 0;
    }
    .sidebar-card {
        background: white;
        border-radius: 20px;
        border: none;
        box-shadow: 0 5px 20px rgba(0,0,0,0.07);
        overflow: hidden;
        position: sticky;
        top: 80px;
    }
    .sidebar-top {
        padding: 1.5rem;
        text-align: center;
        border-bottom: 1px solid #f0f0f0;
    }
    .sidebar-avatar {
        width: 60px; height: 60px;
        border-radius: 14px;
        background: #f3f0ff;
        display: flex; align-items: center; justify-content: center;
        font-size: 24px; font-weight: 800; color: #7c3aed;
        margin: 0 auto 10px;
    }
    .sidebar-name { font-size: 15px; font-weight: 700; color: #1a1a2e; }
    .sidebar-loc {
        font-size: 12px; color: #6b7280;
        display: flex; align-items: center; justify-content: center; gap: 4px; margin-top: 4px;
    }
    .price-box {
        background: #f3f0ff;
        border-radius: 12px; padding: 14px;
        text-align: center; margin: 1rem;
    }
    .price-num { font-size: 22px; font-weight: 800; color: #7c3aed; }
    .price-label { font-size: 12px; color: #6b7280; margin-top: 2px; }
    .stat-row {
        display: flex; justify-content: space-between; align-items: center;
        padding: 10px 1.2rem; border-bottom: 1px solid #f0f0f0;
        font-size: 13px;
    }
    .stat-row:last-of-type { border-bottom: none; }
    .stat-row-label { color: #6b7280; display: flex; align-items: center; gap: 6px; }
    .stat-row-val { font-weight: 700; }
    .section-title {
        font-size: 12px; font-weight: 700;
        color: #7c3aed;
        text-transform: uppercase; letter-spacing: 0.07em;
        padding-bottom: 8px;
        border-bottom: 2px solid #f3f0ff;
        margin-bottom: 1.2rem;
        display: flex; align-items: center; gap: 6px;
    }
    .edu-label {
        font-size: 13px; font-weight: 600;
        color: #1a1a2e; margin-bottom: 6px; display: block;
    }
    .required { color: #e24b4a; margin-left: 2px; }
    .edu-input, .edu-textarea {
        width: 100%;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 9px 12px; font-size: 14px;
        color: #1a1a2e; background: #fafafa;
        outline: none; transition: border-color 0.15s, box-shadow 0.15s;
        display: block; font-family: inherit;
    }
    .edu-input:focus, .edu-textarea:focus {
        border-color: #7c3aed;
        box-shadow: 0 0 0 3px rgba(124,58,237,0.1);
        background: white;
    }
    .edu-input.is-invalid {
        border-color: #e24b4a;
        box-shadow: 0 0 0 3px rgba(226,75,74,0.1);
    }
    .edu-textarea { resize: vertical; min-height: 100px; }
    .error-msg { font-size: 12px; color: #e24b4a; margin-top: 4px; }
    .field-hint { font-size: 12px; color: #6b7280; margin-top: 4px; }
    .info-banner {
        background: #f3f0ff; border: 1px solid #ddd6fe;
        border-radius: 12px; padding: 12px 16px;
        font-size: 13px; color: #5b21b6;
        display: flex; align-items: center; gap: 8px;
        margin-bottom: 1.5rem;
    }
    .form-actions {
        display: flex; justify-content: flex-end; gap: 10px;
        padding-top: 1.2rem;
        border-top: 1px solid #e5e7eb; margin-top: 1.5rem;
    }
    .btn-cancel {
        border: 1.5px solid #e5e7eb; background: transparent;
        color: #6b7280; border-radius: 24px;
        padding: 9px 22px; font-size: 14px; font-weight: 500;
        text-decoration: none; transition: background 0.12s; display: inline-block;
    }
    .btn-cancel:hover { background: #f4f4f8; color: #1a1a2e; }
    .btn-submit {
        background: #7c3aed; color: white; border: none;
        border-radius: 24px; padding: 9px 26px;
        font-size: 14px; font-weight: 600; cursor: pointer;
        display: inline-flex; align-items: center; gap: 8px;
        transition: background 0.15s;
    }
    .btn-submit:hover { background: #6d28d9; }
    .img-preview {
        width: 150px; object-fit: cover;
        border-radius: 10px; border: 1px solid #e5e7eb;
        margin-top: 8px;
    }
</style>

{{-- Hero --}}
<div class="detail-hero">
    <div class="container">
        <a href="{{ route('admin.ecoles.index') }}" class="text-white-50 text-decoration-none mb-3 d-block">
            <i class="fas fa-arrow-left me-2"></i> Retour aux universités
        </a>
        <div class="d-flex align-items-center gap-4 mt-3">
            <div class="hero-avatar">{{ strtoupper(substr($ecole->nom, 0, 1)) }}</div>
            <div>
                <span class="detail-badge mb-2">
                    <i class="fas fa-map-marker-alt me-1"></i>
                    {{ $ecole->ville }}{{ $ecole->etat ? ', '.$ecole->etat : '' }}, USA
                </span>
                <h1 class="fw-bold mb-1 mt-2" style="font-size: 2.2rem;">{{ $ecole->nom }}</h1>
                <span class="edit-badge">
                    <i class="fas fa-edit me-1"></i> Mode édition
                </span>
            </div>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">

        {{-- Colonne gauche : Formulaire --}}
        <div class="col-lg-8">

            @if($errors->any())
            <div style="background:#fff0f0;border:1px solid #f5c6c6;border-radius:12px;padding:14px 18px;margin-bottom:1.2rem;font-size:13px;color:#e24b4a;" class="mb-4">
                <i class="fas fa-exclamation-circle me-2"></i> Veuillez corriger les erreurs ci-dessous.
            </div>
            @endif

            <div class="info-card card mb-4">
                <div class="info-banner">
                    <i class="fas fa-info-circle"></i>
                    Vous modifiez <strong>{{ $ecole->nom }}</strong> — les changements seront visibles immédiatement.
                </div>

                {{-- 👇 ZIDNA hna enctype="multipart/form-data" bach l-upload dial l-khfaf ykhdem --}}
                <form action="{{ route('admin.ecoles.update', $ecole->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="section-title">
                        <i class="fas fa-university"></i> Informations générales
                    </div>

                    <div class="row g-3 mb-4">

                        <div class="col-12">
                            <label class="edu-label">Nom de l'université <span class="required">*</span></label>
                            <input type="text" name="nom"
                                   value="{{ old('nom', $ecole->nom) }}"
                                   class="edu-input {{ $errors->has('nom') ? 'is-invalid' : '' }}"
                                   placeholder="Ex: Harvard University" required>
                            @error('nom') <div class="error-msg"><i class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="edu-label">Ville <span class="required">*</span></label>
                            <input type="text" name="ville"
                                   value="{{ old('ville', $ecole->ville) }}"
                                   class="edu-input {{ $errors->has('ville') ? 'is-invalid' : '' }}"
                                   placeholder="Ex: Cambridge" required>
                            @error('ville') <div class="error-msg"><i class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="edu-label">État / Région</label>
                            <input type="text" name="etat"
                                   value="{{ old('etat', $ecole->etat ?? '') }}"
                                   class="edu-input" placeholder="Ex: Massachusetts">
                            <div class="field-hint">Optionnel — ex: CA, NY, TX...</div>
                        </div>

                        <div class="col-md-6">
                            <label class="edu-label">Taux d'admission (%)</label>
                            <input type="number" name="taux_admission" min="0" max="100" step="0.1"
                                   value="{{ old('taux_admission', $ecole->taux_admission ?? '') }}"
                                   class="edu-input" placeholder="Ex: 4">
                        </div>

                        <div class="col-md-6">
                            <label class="edu-label">Frais de scolarité ($/an)</label>
                            <input type="number" name="frais_scolarite"
                                   value="{{ old('frais_scolarite', $ecole->frais_scolarite ?? '') }}"
                                   class="edu-input" placeholder="Ex: 55000">
                        </div>

                        <div class="col-md-6">
                            <label class="edu-label">Nombre d'étudiants</label>
                            <input type="number" name="nb_etudiants"
                                   value="{{ old('nb_etudiants', $ecole->nb_etudiants ?? '') }}"
                                   class="edu-input" placeholder="Ex: 21000">
                        </div>

                        <div class="col-md-6">
                            <label class="edu-label">Taux de diplomation (%)</label>
                            <input type="number" name="nb_diplomes" min="0" max="100" step="0.1"
                                   value="{{ old('nb_diplomes', $ecole->nb_diplomes ?? '') }}"
                                   class="edu-input" placeholder="Ex: 97">
                        </div>

                        <div class="col-12">
                            <label class="edu-label">Site officiel</label>
                            <input type="url" name="site_web"
                                   value="{{ old('site_web', $ecole->site_web ?? '') }}"
                                   class="edu-input" placeholder="https://...">
                        </div>

                        {{-- 👇 HNA BEDDELNA L-INPUT DIAL URL B FILE UPLOAD JIDID --}}
                        <div class="col-12">
                            <label class="edu-label" for="image">
                                <i class="fas fa-image me-1" style="color:#7c3aed;"></i>
                                Modifier l'image :
                            </label>
                            <input type="file" name="image" id="image" class="edu-input {{ $errors->has('image') ? 'is-invalid' : '' }}">
                            @error('image') <div class="error-msg"><i class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div> @enderror
                            
                            @if($ecole->image)
                                <div class="mt-2">
                                    <p class="field-hint mb-1">Image actuelle :</p>
                                    <img src="{{ asset('storage/' . $ecole->image) }}" class="img-preview" alt="Image de l'école">
                                </div>
                            @endif
                        </div>

                        <div class="col-12">
                            <label class="edu-label">Description</label>
                            <textarea name="description"
                                      class="edu-textarea {{ $errors->has('description') ? 'is-invalid' : '' }}"
                                      placeholder="Décrivez brièvement l'université...">{{ old('description', $ecole->description) }}</textarea>
                            @error('description') <div class="error-msg"><i class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div> @enderror
                            <div class="field-hint">Apparaîtra sur la fiche publique de l'école</div>
                        </div>

                    </div>

                    <div class="form-actions">
                        <a href="{{ route('admin.ecoles.index') }}" class="btn-cancel">Annuler</a>
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-save"></i> Mettre à jour
                        </button>
                    </div>

                </form>
            </div>

            {{-- Chiffres clés actuels --}}
            <div class="info-card card mb-4">
                <h4 class="fw-bold mb-4" style="color: #1a1a2e;">
                    <i class="fas fa-chart-bar me-2" style="color: #7c3aed;"></i>
                    Chiffres clés actuels
                </h4>
                <div class="row g-3">
                    <div class="col-6 col-md-3">
                        <div class="stat-box">
                            <div class="stat-number text-danger">
                                {{ $ecole->taux_admission ?? 'N/A' }}{{ $ecole->taux_admission ? '%' : '' }}
                            </div>
                            <div class="stat-label">Taux d'admission</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-box">
                            <div class="stat-number text-success">
                                {{ $ecole->nb_diplomes ?? 'N/A' }}{{ $ecole->nb_diplomes ? '%' : '' }}
                            </div>
                            <div class="stat-label">Diplomation</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-box">
                            <div class="stat-number" style="color: #3b82f6;">
                                {{ $ecole->nb_etudiants ? number_format($ecole->nb_etudiants) : 'N/A' }}
                            </div>
                            <div class="stat-label">Étudiants</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-box">
                            <div class="stat-number" style="font-size: 1.3rem; color: #7c3aed;">
                                {{ $ecole->frais_scolarite ? '$'.number_format($ecole->frais_scolarite) : 'N/A' }}
                            </div>
                            <div class="stat-label">Frais / an</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- Sidebar --}}
        <div class="col-lg-4">
            <div class="sidebar-card">
                <div class="sidebar-top">
                    {{-- Affichage de la photo dans la sidebar via le Storage local --}}
                    @if($ecole->image)
                    <img src="{{ asset('storage/' . $ecole->image) }}" alt="{{ $ecole->nom }}"
                         style="width:100%; height:120px; object-fit:cover; border-radius:10px; margin-bottom:10px;"
                         onerror="this.style.display='none'">
                    @endif
                    <div class="sidebar-avatar">{{ strtoupper(substr($ecole->nom, 0, 1)) }}</div>
                    <div class="sidebar-name">{{ $ecole->nom }}</div>
                    <div class="sidebar-loc">
                        <i class="fas fa-map-marker-alt" style="color:#e24b4a;font-size:11px;"></i>
                        {{ $ecole->ville }}{{ $ecole->etat ? ', '.$ecole->etat : '' }}, USA
                    </div>
                </div>

                @if($ecole->frais_scolarite)
                <div class="price-box">
                    <div class="price-num">${{ number_format($ecole->frais_scolarite) }}</div>
                    <div class="price-label">par an (frais de scolarité)</div>
                </div>
                @endif

                <div class="stat-row">
                    <span class="stat-row-label"><i class="fas fa-percentage" style="color:#7c3aed;"></i> Taux d'admission</span>
                    <span class="stat-row-val" style="color:#e24b4a;">{{ $ecole->taux_admission ? $ecole->taux_admission.'%' : 'N/A' }}</span>
                </div>
                <div class="stat-row">
                    <span class="stat-row-label"><i class="fas fa-users" style="color:#7c3aed;"></i> Étudiants inscrits</span>
                    <span class="stat-row-val">{{ $ecole->nb_etudiants ? number_format($ecole->nb_etudiants) : 'N/A' }}</span>
                </div>
                <div class="stat-row">
                    <span class="stat-row-label"><i class="fas fa-graduation-cap" style="color:#7c3aed;"></i> Taux de diplomation</span>
                    <span class="stat-row-val" style="color:#059669;">{{ $ecole->nb_diplomes ? $ecole->nb_diplomes.'%' : 'N/A' }}</span>
                </div>
                <div class="stat-row">
                    <span class="stat-row-label"><i class="fas fa-globe" style="color:#7c3aed;"></i> Pays</span>
                    <span class="stat-row-val">🇺🇸 États-Unis</span>
                </div>
                <div class="stat-row">
                    <span class="stat-row-label"><i class="fas fa-language" style="color:#7c3aed;"></i> Langue</span>
                    <span class="stat-row-val">Anglais</span>
                </div>
                <div class="stat-row">
                    <span class="stat-row-label"><i class="fas fa-book-open" style="color:#7c3aed;"></i> Filières</span>
                    <span class="stat-row-val" style="color:#7c3aed;">{{ $ecole->filieres ? $ecole->filieres->count() : 0 }}</span>
                </div>

                @if($ecole->site_web)
                <div style="padding:1rem;">
                    <a href="{{ $ecole->site_web }}" target="_blank"
                       style="display:block;text-align:center;border:1.5px solid #e5e7eb;border-radius:10px;padding:9px;font-size:13px;font-weight:600;color:#6b7280;text-decoration:none;">
                        <i class="fas fa-external-link-alt me-1"></i> Visiter le site officiel
                    </a>
                </div>
                @endif
            </div>
        </div>

    </div>
</div>

@endsection