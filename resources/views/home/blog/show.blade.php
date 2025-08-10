{{-- resources/views/home/blog/show.blade.php --}}
@extends('layouts.appLayout')

{{-- Judul yang Dioptimalkan --}}
@section('title', $post->meta_title ?? $post->title . ' - Blog Satu Pintu')
{{-- Deskripsi yang Dioptimalkan --}}
@section('description', $post->meta_description ?? Str::limit(strip_tags($post->excerpt ?? $post->content), 160, '...'))
{{-- Keywords yang Dioptimalkan --}}
@section('keywords', $post->meta_keywords ?? ($post->category->name ?? 'blog') . ', ' . Str::lower(str_replace(' ', ',',
    $post->title)) . ', Satu Pintu')

    @push('seo')
        {{-- Canonical URL --}}
        <link rel="canonical" href="{{ route('blog.show', $post->slug) }}" />

        {{-- Open Graph / Facebook --}}
        <meta property="og:title" content="{{ $post->meta_title ?? $post->title }}" />
        <meta property="og:description"
            content="{{ $post->meta_description ?? Str::limit(strip_tags($post->excerpt ?? $post->content), 200, '...') }}" />
        <meta property="og:image"
            content="{{ $post->thumbnail_url ? Storage::url($post->thumbnail_url) : asset('assets/img/logo_satu_pintu.png') }}" />
        <meta property="og:image:alt" content="{{ $post->title }}" />
        <meta property="og:url" content="{{ route('blog.show', $post->slug) }}" />
        <meta property="og:type" content="article" />
        <meta property="og:locale" content="id_ID" />
        <meta property="og:site_name" content="{{ config('app.name') }}" />
        {{-- Tambahkan jika ada data penulis --}}
        {{-- <meta property="article:author" content="Nama Penulis" /> --}}
        <meta property="article:published_time" content="{{ $post->published_at->toIso8601String() }}" />
        @if ($post->category)
            <meta property="article:section" content="{{ $post->category->name }}" />
        @endif
        {{-- Tambahkan jika ada tag --}}
        {{-- @if ($post->tags)
        @foreach ($post->tags as $tag)
            <meta property="article:tag" content="{{ $tag }}" />
        @endforeach
    @endif --}}

        {{-- Twitter Card --}}
        <meta name="twitter:card" content="summary_large_image" />
        <meta name="twitter:title" content="{{ $post->meta_title ?? $post->title }}" />
        <meta name="twitter:description"
            content="{{ $post->meta_description ?? Str::limit(strip_tags($post->excerpt ?? $post->content), 200, '...') }}" />
        <meta name="twitter:image"
            content="{{ $post->thumbnail_url ? Storage::url($post->thumbnail_url) : asset('assets/img/logo_satu_pintu.png') }}" />
        <meta name="twitter:image:alt" content="{{ $post->title }}" />
        {{-- Jika Anda memiliki akun Twitter resmi, tambahkan:
    <meta name="twitter:site" content="@SatuPintuID" />
    <meta name="twitter:creator" content="@SatuPintuID" />
    --}}

        {{-- Meta Tags Tambahan --}}
        <meta name="robots" content="index, follow" />
        <meta name="author" content="{{ config('app.name') }}" />
        <meta name="geo.region" content="ID" />
        <meta name="language" content="id" />

        {{-- Structured Data (JSON-LD) - Article --}}
        <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Article",
      "mainEntityOfPage": {
        "@type": "WebPage",
        "@id": "{{ route('blog.show', $post->slug) }}"
      },
      "headline": "{{ $post->meta_title ?? $post->title }}",
      "description": "{{ $post->meta_description ?? Str::limit(strip_tags($post->excerpt ?? strip_tags($post->content)), 160, '...') }}",
      "image": "{{ $post->thumbnail_url ? Storage::url($post->thumbnail_url) : asset('assets/img/logo_satu_pintu.png') }}",
      "author": {
        "@type": "Organization",
        "name": "{{ config('app.name') }}"
        {{-- Jika ada penulis individu:
        "@type": "Person",
        "name": "Nama Penulis"
        --}}
      },
      "publisher": {
        "@type": "Organization",
        "name": "{{ config('app.name') }}",
        "logo": {
          "@type": "ImageObject",
          "url": "{{ asset('assets/img/logo_satu_pintu.png') }}"
        }
      },
      "datePublished": "{{ $post->published_at->toIso8601String() }}",
      "dateModified": "{{ $post->updated_at->toIso8601String() }}",
      @if($post->category)
      "articleSection": "{{ $post->category->name }}",
      @endif
      "inLanguage": "id"
    }
    </script>
    @endpush

    @push('styles')
        <style>
            /* Reset dan Override Style Asli untuk halaman detail */
            .blog-post-page {
                /* all: unset; */
                display: block;
                width: 100%;
            }

            /* Base Styles */
            .blog-post-page {
                /* background-color: #2D1B24; */
                color: #F3E8EE;
                /* Text Cerah */
                font-family: 'Inter', sans-serif;
                min-height: 100vh;
                padding-top: 6rem;
                /* Sesuaikan dengan tinggi navbar */
                padding-bottom: 4rem;
            }

            .blog-post-container {
                max-width: 800px;
                /* Lebih sempit untuk membaca */
                margin: 0 auto;
                padding: 0 1rem;
            }

            /* Breadcrumb */
            .breadcrumb {
                margin-bottom: 1.5rem;
                font-size: 0.875rem;
            }

            .breadcrumb a {
                color: #F8BBD0;
                text-decoration: none;
            }

            .breadcrumb a:hover {
                text-decoration: underline;
            }

            .breadcrumb span {
                color: #C7A8B4;
            }

            /* Post Header */
            .post-header {
                margin-bottom: 2rem;
                text-align: center;
            }

            .post-title {
                font-size: 2.5rem;
                /* text-4xl atau lebih besar */
                font-weight: 800;
                /* Extra bold */
                color: #FFFFFF;
                line-height: 1.2;
                margin-bottom: 1rem;
            }

            .post-meta {
                display: flex;
                justify-content: center;
                align-items: center;
                gap: 1rem;
                font-size: 0.875rem;
                /* text-sm */
                color: #C7A8B4;
                flex-wrap: wrap;
            }

            .post-author,
            .post-date,
            .post-category {
                display: flex;
                align-items: center;
                gap: 0.5rem;
            }

            /* Post Image */
            .post-featured-image {
                width: 100%;
                border-radius: 1rem;
                margin-bottom: 2rem;
                overflow: hidden;
                box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3), 0 4px 6px -2px rgba(0, 0, 0, 0.1);
                border: 1px solid rgba(255, 255, 255, 0.1);
            }

            .post-featured-image img {
                width: 100%;
                display: block;
            }

            /* Post Content */
            .post-content {
                font-size: 1.125rem;
                /* text-lg untuk readability */
                line-height: 1.7;
                color: #E2D1DA;
            }

            .post-content h1 {
                font-size: 2.25rem;
                font-weight: 700;
                color: #F8BBD0;
                margin: 2rem 0 1rem;
            }

            .post-content h2 {
                font-size: 1.875rem;
                font-weight: 700;
                color: #F3E8EE;
                margin: 1.75rem 0 1rem;
            }

            .post-content h3 {
                font-size: 1.5rem;
                font-weight: 600;
                color: #F3E8EE;
                margin: 1.5rem 0 0.75rem;
            }

            .post-content p {
                margin-bottom: 1.25rem;
            }

            .post-content ul,
            .post-content ol {
                margin: 1.25rem 0;
                padding-left: 1.5rem;
            }

            .post-content li {
                margin-bottom: 0.5rem;
            }

            .post-content strong {
                font-weight: 700;
                color: #FFFFFF;
            }

            .post-content em {
                font-style: italic;
            }

            .post-content a {
                color: #F8BBD0;
                text-decoration: underline;
            }

            .post-content a:hover {
                color: #FFFFFF;
            }

            .post-content img {
                max-width: 100%;
                height: auto;
                border-radius: 0.5rem;
                margin: 1rem 0;
                display: block;
            }

            .post-content blockquote {
                border-left: 4px solid #DB2777;
                /* Accent color */
                padding-left: 1rem;
                margin: 1.5rem 0;
                font-style: italic;
                color: #C7A8B4;
            }

            /* Related Posts */
            .related-posts-section {
                margin-top: 4rem;
                padding-top: 2rem;
                border-top: 1px solid rgba(255, 255, 255, 0.1);
            }

            .related-posts-title {
                font-size: 1.5rem;
                /* text-2xl */
                font-weight: 700;
                color: #F8BBD0;
                margin-bottom: 1.5rem;
            }

            .related-posts-grid {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                gap: 1.5rem;
            }

            /* Responsive */
            @media (max-width: 768px) {
                .post-title {
                    font-size: 2rem;
                    /* text-3xl */
                }

                .post-content {
                    font-size: 1rem;
                    /* text-base */
                }

                .post-content h1 {
                    font-size: 1.875rem;
                }

                .post-content h2 {
                    font-size: 1.5rem;
                }

                .post-content h3 {
                    font-size: 1.25rem;
                }
            }
        </style>
    @endpush

@section('content')
    <div class="blog-post-page bg-darkPink-900">
        <div class="blog-post-container">

            <!-- Breadcrumb -->
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span> / </span>
                <a href="{{ route('blog') }}">Blog</a>
                <span> / </span>
                <span>{{ $post->title }}</span>
            </nav>

            <!-- Post Header -->
            <header class="post-header">
                <h1 class="post-title">{{ $post->title }}</h1>
                <div class="post-meta">
                    <div class="post-author">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"
                                clip-rule="evenodd" />
                        </svg>
                        <span>Admin</span> <!-- Ganti dengan data author jika ada -->
                    </div>
                    <div class="post-date">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-1-1H7a1 1 0 00-1 1v1H5v1H4a2 2 0 00-2-2H1zm5 3a1 1 0 011-1h4a1 1 0 110 2H7a1 1 0 01-1-1z"
                                clip-rule="evenodd" />
                        </svg>
                        <time
                            datetime="{{ $post->published_at->toIso8601String() }}">{{ $post->published_at->isoFormat('D MMM YYYY') }}</time>
                    </div>
                    @if ($post->category)
                        <div class="post-category">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M17.707 9.293a1 1 0 010 1.414l-7 7a1 1 0 01-1.414 0l-7-7A.997.997 0 012 10V5a3 3 0 013-3h5c.256 0 .512.098.707.293l7 7zM5 6a1 1 0 100-2 1 1 0 000 2z"
                                    clip-rule="evenodd" />
                            </svg>
                            <a
                                href="{{ route('blog') }}?category={{ $post->category->slug }}">{{ $post->category->name }}</a>
                        </div>
                    @endif
                </div>
            </header>

            <!-- Post Featured Image -->
            @if ($post->thumbnail_url)
                <figure class="post-featured-image">
                    <img src="{{ $post->thumbnail_url }}" alt="{{ $post->title }}">
                </figure>
            @endif

            <!-- Post Content -->
            <article class="post-content">
                {!! $post->content !!} <!-- Tampilkan konten HTML yang sudah diformat -->
            </article>

            <!-- Related Posts Section -->
            @if ($relatedPosts->isNotEmpty())
                <aside class="related-posts-section">
                    <h2 class="related-posts-title">Artikel Terkait</h2>
                    <div class="related-posts-grid">
                        @foreach ($relatedPosts as $relatedPost)
                            <a class="post-card" href="{{ route('blog.show', $relatedPost->slug) }}">
                                @if ($relatedPost->thumbnail_url)
                                    <img class="post-card-image" src="{{ $relatedPost->thumbnail_url }}"
                                        alt="{{ $relatedPost->title }}">
                                @else
                                    <img class="post-card-image"
                                        src="{{ asset('template-assets/images/blog-content/placeholder-pink-small.png') }}"
                                        alt="Placeholder">
                                @endif
                                <div class="post-card-content">
                                    <h3 class="post-card-title">{{ $relatedPost->title }}</h3>
                                    <p class="post-card-meta">{{ $relatedPost->published_at->isoFormat('D MMM YYYY') }}</p>
                                    @if ($relatedPost->category)
                                        <span class="post-card-category">{{ $relatedPost->category->name }}</span>
                                    @endif
                                </div>
                            </a>
                        @endforeach
                    </div>
                </aside>
            @endif

        </div>
    </div>
@endsection
