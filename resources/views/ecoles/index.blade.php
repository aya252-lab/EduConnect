@extends('layouts.app')

@section('content')
<style>
    body {
        background-color: #f8fafc;
    }

    /* زر العودة للرئيسية */
    .btn-retour {
        display: inline-flex;
        align-items: center;
        color: #7c3aed;
        font-weight: 600;
        text-decoration: none;
        margin-top: 30px;
        margin-bottom: 20px;
        transition: 0.2s;
    }
    .btn-retour:hover {
        color: #6d28d9;
        transform: translateX(-3px);
    }
    
    /* ستايل الكارت الاحترافي بحال screen 2 تماماً */
    .school-card {
        border-radius: 20px; 
        background: white;
        transition: 0.3s ease;
        border: none;
        overflow: hidden;
    }
    .school-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 35px rgba(124, 58, 237, 0.08) !important;
    }

    /* حاوية الصورة */
    .school-img-wrapper {
        position: relative;
        height: 180px;
        width: 100%;
        overflow: hidden;
        background-color: #f1f5f9;
    }
    .school-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    /* البادج الأحمر (Très sélective) */
    .selective-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background-color: #fff0f0;
        color: #ff4d4d;
        padding: 4px 14px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 700;
        box-shadow: 0 2px 8px rgba(255, 77, 77, 0.15);
        z-index: 2;
    }

    /* مربع الحرف الأول البنفسجي */
    .avatar-box {
        width: 40px;
        height: 40px;
        background-color: #7c3aed;
        color: white;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    /* مربعات الإحصائيات الصغيرة */
    .stat-mini-box {
        background-color: #f8fafc;
        border-radius: 10px;
        padding: 8px 5px;
        text-align: center;
        flex: 1;
    }
    .stat-mini-num {
        font-size: 0.85rem;
        font-weight: 800;
        color: #7c3aed;
    }
    .stat-mini-label {
        font-size: 0.7rem;
        color: #94a3b8;
        margin-bottom: 0;
        font-weight: 500;
    }

    /* زر اكتشاف الجامعة البنفسجي الخفيف */
    .btn-discover {
        background-color: #f5f3ff;
        color: #7c3aed;
        border: none;
        border-radius: 12px;
        font-weight: 600;
        font-size: 0.85rem;
        padding: 12px;
        transition: 0.2s;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        width: 100%;
    }
    .btn-discover:hover {
        background-color: #7c3aed;
        color: white;
    }
</style>

<div class="container py-4">
    <a href="{{ route('home') }}" class="btn-retour">← Retour à l'accueil</a>

    <h4 class="fw-bold mb-4 mt-2" style="color: #1a237e;">Nos écoles partenaires</h4>
    
    <div class="row g-4">
        @forelse($ecoles as $ecole)
        <div class="col-md-4 col-sm-6">
            <div class="card border-0 shadow-sm h-100 school-card">
                
                <div class="school-img-wrapper">
                    @php
                        $slug = Str::slug($ecole->nom);
                        
                        // صور جامعات حقيقية باستعمال خدمة Picsum المضمونة للمطورين واللي كتدوز من أي جدار حماية
                        if (str_contains($slug, 'harvard')) {
                            $imgId = '1067'; // صورة بناية كلاسيكية كتشبه لهارفارد
                        } elseif (str_contains($slug, 'stanford')) {
                            $imgId = '122';  // صورة طبيعة وبنايات جامعة
                        } elseif (str_contains($slug, 'mit')) {
                            $imgId = '445';  // تكنولوجيا وهندسة
                        } elseif (str_contains($slug, 'yale')) {
                            $imgId = '903';  // مكتبة وبناية تاريخية
                        } elseif (str_contains($slug, 'princeton')) {
                            $imgId = '815';
                        } elseif (str_contains($slug, 'columbia')) {
                            $imgId = '684';
                        } else {
                            $imgId = '180';  // صورة أكاديمية عامة
                        }
                        
                        $imageUrl = "https://picsum.photos/id/{$imgId}/600/400";
                    @endphp

                    @if($ecole->image)
                        <img src="{{ asset('images/ecoles/' . $ecole->image) }}" class="school-img" alt="{{ $ecole->nom }}">
                    @else
                        <img src="{{ $imageUrl }}" 
                             class="school-img" 
                             alt="{{ $ecole->nom }}"
                             onerror="this.onerror=null; this.src='data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'600\' height=\'400\' style=\'background:linear-gradient(135deg, %237c3aed, %231a237e);\'><text x=\'50%\' y=\'50%\' font-family=\'sans-serif\' font-weight=\'bold\' font-size=\'24\' fill=\'white\' text-anchor=\'middle\'>{{ $ecole->nom }}</text></svg>'">
                    @endif
                    <span class="selective-badge">Très sélective</span>
                </div>

                <div class="card-body p-4 d-flex flex-column">
                    <div class="d-flex gap-3 align-items-start mb-3">
                        <div class="avatar-box">
                            {{ strtoupper(substr($ecole->nom, 0, 1)) }}
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1" style="color: #1e293b; font-size: 1.05rem;">{{ $ecole->nom }}</h6>
                            <span class="small text-muted d-block">
                                <i class="fas fa-map-marker-alt text-muted me-1"></i>{{ $ecole->ville }}, USA
                            </span>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-2 mb-4 mt-2">
                        <div class="stat-mini-box">
                            <div class="stat-mini-num">5%</div>
                            <p class="stat-mini-label">Admission</p>
                        </div>
                        <div class="stat-mini-box">
                            <div class="stat-mini-num">$59k</div>
                            <p class="stat-mini-label">Frais / an</p>
                        </div>
                        <div class="stat-mini-box">
                            <div class="stat-mini-num">96%</div>
                            <p class="stat-mini-label">Diplomation</p>
                        </div>
                    </div>
                    
                    <div class="mt-auto">
                        <a href="{{ route('ecoles.show', $ecole->id) }}" class="btn-discover">
                            Découvrir l'université <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5 text-muted">
            <p>Aucune école trouvée.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection