@extends('layouts.app')

@section('title', $news->title)

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-lg-8">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $news->title }}</li>
                </ol>
            </nav>

            <!-- Berita Content -->
            <article class="news-article">
                <header class="mb-4">
                    <h1 class="display-4 fw-bold text-dark mb-3">{{ $news->title }}</h1>
                    
                    <div class="news-meta text-muted mb-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-user-circle me-2"></i>
                                <span>{{ $news->user->name }}</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-calendar-alt me-2"></i>
                                <span>{{ $news->published_at->format('d M Y') }}</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-clock me-2"></i>
                                <span>{{ $news->published_at->format('H:i') }}</span>
                            </div>
                        </div>
                    </div>
                </header>

                @if($news->image)
                    <div class="news-image mb-4">
                        <img src="{{ asset('storage/' . $news->image) }}" 
                             alt="{{ $news->title }}" 
                             class="img-fluid rounded shadow" 
                             style="max-height: 500px; width: 100%; object-fit: cover;">
                    </div>
                @endif

                <div class="news-content">
                    {!! nl2br(e($news->content)) !!}
                </div>

                <footer class="mt-5 pt-4 border-top">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted">
                            <small>Dibagikan dari BKPRMI Makassar</small>
                        </div>
                        <div class="social-share">
                            <button class="btn btn-outline-primary btn-sm me-2" onclick="shareToFacebook()">
                                <i class="fab fa-facebook me-1"></i>Bagikan
                            </button>
                            <button class="btn btn-outline-info btn-sm me-2" onclick="shareToTwitter()">
                                <i class="fab fa-twitter me-1"></i>Tweet
                            </button>
                            <button class="btn btn-outline-success btn-sm" onclick="shareToWhatsApp()">
                                <i class="fab fa-whatsapp me-1"></i>WhatsApp
                            </button>
                        </div>
                    </div>
                </footer>
            </article>
        </div>

        <div class="col-lg-4">
            <!-- Berita Terkait -->
            @if($relatedNews->count() > 0)
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-newspaper me-2"></i>Berita Terkait</h5>
                    </div>
                    <div class="card-body">
                        @foreach($relatedNews as $related)
                            <div class="related-news mb-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                                <div class="row">
                                    <div class="col-4">
                                        @if($related->image)
                                            <img src="{{ asset('storage/' . $related->image) }}" 
                                                 alt="{{ $related->title }}" 
                                                 class="img-fluid rounded" 
                                                 style="height: 80px; width: 100%; object-fit: cover;">
                                        @else
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                                 style="height: 80px;">
                                                <i class="fas fa-newspaper text-muted"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col-8">
                                        <h6 class="mb-1">
                                            <a href="{{ route('news.show.public', $related) }}" 
                                               class="text-decoration-none text-dark">
                                                {{ Str::limit($related->title, 60) }}
                                            </a>
                                        </h6>
                                        <small class="text-muted">
                                            {{ $related->published_at->format('d M Y') }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Sidebar Widgets -->
            <div class="card shadow-sm mt-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Tentang BKPRMI</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">
                        Badan Koordinasi Pemuda Remaja Masjid Indonesia (BKPRMI) adalah organisasi yang berkomitmen 
                        untuk mengembangkan pemuda dan remaja masjid di Indonesia.
                    </p>
                    <a href="{{ route('home') }}" class="btn btn-success btn-sm w-100">
                        <i class="fas fa-home me-2"></i>Kunjungi Website
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.news-article {
    background: white;
    padding: 2rem;
    border-radius: 15px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}

.news-content {
    line-height: 1.8;
    font-size: 1.1rem;
    color: #2c3e50;
}

.news-content p {
    margin-bottom: 1.5rem;
}

.news-image img {
    transition: transform 0.3s ease;
}

.news-image img:hover {
    transform: scale(1.02);
}

.related-news a:hover {
    color: #007bff !important;
}

.social-share .btn {
    transition: all 0.3s ease;
}

.social-share .btn:hover {
    transform: translateY(-2px);
}

@media (max-width: 768px) {
    .news-article {
        padding: 1rem;
    }
    
    .news-meta .d-flex {
        flex-direction: column;
        align-items: flex-start !important;
        gap: 0.5rem !important;
    }
}
</style>

<script>
function shareToFacebook() {
    const url = encodeURIComponent(window.location.href);
    const title = encodeURIComponent('{{ $news->title }}');
    window.open(`https://www.facebook.com/sharer/sharer.php?u=${url}`, '_blank');
}

function shareToTwitter() {
    const url = encodeURIComponent(window.location.href);
    const title = encodeURIComponent('{{ $news->title }}');
    window.open(`https://twitter.com/intent/tweet?url=${url}&text=${title}`, '_blank');
}

function shareToWhatsApp() {
    const url = encodeURIComponent(window.location.href);
    const title = encodeURIComponent('{{ $news->title }}');
    window.open(`https://wa.me/?text=${title}%20${url}`, '_blank');
}
</script>
@endsection
