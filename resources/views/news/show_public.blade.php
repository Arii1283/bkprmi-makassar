@php
	use Illuminate\Support\Str;
@endphp
@extends('layouts.app')


@section('title', $news->title)

@section('content')
<div class="container py-5">
	<div class="row justify-content-center">
		<div class="col-lg-8">
			<div class="card mb-4">
				@if($news->image)
					<img src="{{ asset('storage/' . $news->image) }}" class="card-img-top" alt="{{ $news->title }}">
				@endif
				<div class="card-body">
					<h1 class="card-title mb-3">{{ $news->title }}</h1>
					<div class="mb-3 text-muted">
						<i class="fas fa-calendar me-1"></i> {{ $news->published_at ? $news->published_at->format('d/m/Y') : '-' }}
						<span class="mx-2">|</span>
						<i class="fas fa-user me-1"></i> {{ $news->user->name ?? 'Admin' }}
					</div>
					<div class="mb-4">
						{!! $news->content !!}
					</div>
					<a href="{{ route('home') }}" class="btn btn-outline-primary">
						<i class="fas fa-arrow-left me-2"></i>Kembali ke Beranda
					</a>
				</div>
			</div>

			@if(isset($recommendedNews) && $recommendedNews->count() > 0)
			<div class="mt-5">
				<h4 class="mb-4">Rekomendasi Berita Lainnya</h4>
				<div class="row">
					@foreach($recommendedNews as $item)
						<div class="col-md-6 mb-4">
							<div class="card h-100">
								@if($item->image)
									<img src="{{ asset('storage/' . $item->image) }}" class="card-img-top" alt="{{ $item->title }}">
								@endif
								<div class="card-body">
									<h5 class="card-title">{{ $item->title }}</h5>
									<p class="card-text">{{ Str::limit($item->excerpt, 100) }}</p>
									<a href="{{ route('news.show.public', $item) }}" class="btn btn-sm btn-primary">Baca Selengkapnya</a>
								</div>
							</div>
						</div>
					@endforeach
				</div>
			</div>
			@endif
		</div>
	</div>
</div>
@endsection
