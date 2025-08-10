{{-- resources/views/home/blog/index.blade.php --}}
@extends('layouts.appLayout')

@section('title', 'Blog')

@push('styles')
    <style>
        /* Reset dan Override Style Asli */
        .blog-home-page {
            /* all: unset; */
            display: block;
            width: 100%;
        }

        /* Base Styles */
        .blog-home-page {
            /* background-color: #2D1B24; */
            /* Dark Pink Background dari tema */
            color: #F3E8EE;
            /* Text Cerah */
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            padding-top: 6rem;
            /* Sesuaikan dengan tinggi navbar jika perlu */
            padding-bottom: 4rem;
        }

        .blog-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        /* Section Header & Tabs */
        .blog-section-header {
            margin-bottom: 3rem;
            position: relative;
        }

        .blog-section-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 1px;
            background-color: rgba(255, 255, 255, 0.1);
        }

        .blog-tabs-container {
            overflow-x: auto;
            padding-bottom: 1rem;
        }

        .blog-tabs {
            display: flex;
            align-items: center;
            gap: 2rem;
            /* Sesuaikan jarak tab */
            min-width: fit-content;
        }

        .blog-tab-link {
            display: inline-block;
            padding: 1rem 0;
            border-bottom: 2px solid transparent;
            color: #C7A8B4;
            /* Warna teks tab default */
            font-weight: 500;
            text-decoration: none;
            transition: all 0.3s ease;
            white-space: nowrap;
        }

        .blog-tab-link:hover {
            color: #F8BBD0;
            /* Warna hover tab */
            border-color: #F8BBD0;
        }

        .blog-tab-link.active {
            color: #F8BBD0;
            /* Warna teks tab aktif */
            border-color: #F8BBD0;
            /* Border bawah tab aktif */
            font-weight: 600;
        }

        .blog-search-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 1rem 0;
            color: #9CA3AF;
            /* Warna teks search */
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .blog-search-link:hover {
            color: #FFFFFF;
        }

        /* Featured Post */
        .featured-post-card {
            background: linear-gradient(135deg, #643535, #642424);
            /* Gradasi untuk card */
            border-radius: 1.5rem;
            /* Rounded corners */
            overflow: hidden;
            margin-bottom: 3rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3), 0 4px 6px -2px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .featured-post-content {
            display: flex;
            flex-direction: column;
            padding: 2rem;
        }

        @media (min-width: 1024px) {
            .featured-post-content {
                flex-direction: row;
            }

            .featured-post-text {
                width: 50%;
            }

            .featured-post-image {
                width: 50%;
            }

            .featured-post-image img {
                height: 100%;
                object-fit: cover;
            }
        }

        .featured-post-image {
            margin-bottom: 1.5rem;
        }

        @media (min-width: 1024px) {
            .featured-post-image {
                margin-bottom: 0;
                margin-left: 1.5rem;
            }
        }

        .featured-post-image img {
            width: 100%;
            border-radius: 1rem;
            display: block;
        }

        .featured-post-title {
            font-size: 1.875rem;
            /* text-3xl */
            font-weight: 700;
            color: #FFFFFF;
            margin-bottom: 1rem;
            line-height: 1.3;
        }

        .featured-post-title a {
            color: inherit;
            text-decoration: none;
        }

        .featured-post-title a:hover {
            text-decoration: underline;
        }

        .featured-post-meta {
            font-size: 0.875rem;
            /* text-sm */
            font-weight: 500;
            color: #C7A8B4;
            margin-bottom: 1.5rem;
        }

        .featured-post-excerpt {
            font-size: 1rem;
            /* text-base */
            color: #E2D1DA;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        .featured-post-category {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            background-color: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 9999px;
            /* Bulat penuh */
            font-size: 0.75rem;
            /* text-xs */
            font-weight: 600;
            color: #F3E8EE;
            margin-bottom: 1rem;
        }

        /* Latest Articles Section */
        .latest-articles-title {
            font-size: 2.25rem;
            /* text-4xl */
            font-weight: 700;
            color: #F8BBD0;
            margin-bottom: 2rem;
        }

        /* Posts Grid */
        .posts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
            /* Sesuaikan jarak antar card */
        }

        /* Post Card */
        .post-card {
            background: rgba(45, 27, 36, 0.5);
            /* Latar belakang card dengan transparansi */
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .post-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.2), 0 4px 6px -2px rgba(0, 0, 0, 0.1);
        }

        .post-card-image {
            width: 100%;
            height: 200px;
            /* Sesuaikan tinggi gambar */
            object-fit: cover;
            display: block;
        }

        .post-card-content {
            padding: 1.5rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .post-card-title {
            font-size: 1.25rem;
            /* text-xl */
            font-weight: 700;
            color: #FFFFFF;
            margin-bottom: 0.75rem;
            line-height: 1.4;
            flex-grow: 1;
        }

        .post-card-title a {
            color: inherit;
            text-decoration: none;
        }

        .post-card-title a:hover {
            text-decoration: underline;
        }

        .post-card-meta {
            font-size: 0.875rem;
            /* text-sm */
            font-weight: 500;
            color: #C7A8B4;
            margin-bottom: 0.75rem;
        }

        .post-card-excerpt {
            font-size: 0.875rem;
            /* text-sm */
            color: #A89AAB;
            /* Warna teks deskripsi yang lebih redup */
            line-height: 1.5;
            margin-bottom: 1rem;
            flex-grow: 1;
        }

        .post-card-category {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            background-color: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 9999px;
            /* Bulat penuh */
            font-size: 0.75rem;
            /* text-xs */
            font-weight: 600;
            color: #F3E8EE;
            align-self: flex-start;
            /* Rata kiri */
            margin-top: auto;
            /* Dorong ke bawah */
        }

        /* Pagination */
        .blog-pagination {
            margin-top: 2rem;
            display: flex;
            justify-content: center;
        }

        .blog-pagination .pagination {
            display: flex;
            list-style: none;
            padding: 0;
            margin: 0;
            border-radius: 0.5rem;
            overflow: hidden;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        }

        .blog-pagination .page-item {
            margin: 0;
        }

        .blog-pagination .page-link {
            position: relative;
            display: block;
            padding: 0.5rem 1rem;
            margin-left: -1px;
            line-height: 1.25;
            color: #F8BBD0;
            background-color: rgba(45, 27, 36, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.1);
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .blog-pagination .page-link:hover {
            z-index: 2;
            color: #FFFFFF;
            background-color: #5A3E4D;
            border-color: rgba(255, 255, 255, 0.2);
        }

        .blog-pagination .page-item.active .page-link {
            z-index: 3;
            color: #FFFFFF;
            background-color: #DB2777;
            /* Warna aksen pink */
            border-color: #DB2777;
        }

        .blog-pagination .page-item.disabled .page-link {
            color: #6B7280;
            pointer-events: none;
            background-color: rgba(45, 27, 36, 0.5);
            border-color: rgba(255, 255, 255, 0.1);
        }

        .blog-search-form {
            display: flex;
            align-items: center;
            background-color: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 0.5rem;
            padding: 0.25rem 0.5rem;
            margin-left: auto;
            /* Dorong ke kanan */
        }

        .blog-search-input {
            background: transparent;
            border: none;
            color: #F3E8EE;
            padding: 0.5rem;
            width: 0;
            /* Awalnya disembunyikan */
            transition: width 0.3s ease;
            outline: none;
        }

        .blog-search-input:focus {
            width: 200px;
            /* Lebar saat fokus */
        }

        .blog-search-button {
            background: transparent;
            border: none;
            color: #C7A8B4;
            cursor: pointer;
            padding: 0.25rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .blog-search-button:hover {
            color: #F8BBD0;
        }

        /* Jika Anda ingin tombol search selalu terlihat, hapus bagian ini dan sesuaikan style-nya */
        .blog-search-button.always-visible {
            /* Style untuk tombol yang selalu terlihat */
        }

        /* Responsive */
        @media (max-width: 768px) {
            .blog-tabs {
                gap: 1rem;
            }

            .featured-post-title {
                font-size: 1.5rem;
                /* text-2xl */
            }

            .latest-articles-title {
                font-size: 1.875rem;
                /* text-3xl */
            }

            .posts-grid {
                grid-template-columns: 1fr;
                /* Satu kolom di mobile */
            }

            .blog-search-input:focus {
                width: 150px;
                /* Lebar lebih kecil di mobile saat fokus */
            }

            .blog-tabs {
                /* Sesuaikan jika perlu memberi ruang untuk search */
            }
        }
    </style>
@endpush

@push('seo')
@endpush

@section('content')
    <div class="blog-home-page bg-darkPink-900">
        <div class="blog-container">
            <div class="blog-section-header">
                <div class="blog-tabs-container">
                    <div class="blog-tabs">
                        <!-- Tab 'All' or 'Trending' -->
                        <a class="blog-tab-link {{ !request('category') ? 'active' : '' }}"
                            href="{{ route('blog') }}">Semua</a>

                        <!-- Category tabs -->
                        @foreach ($categories as $category)
                            <a class="blog-tab-link {{ request('category') === $category->slug ? 'active' : '' }}"
                                href="{{ route('blog') }}?category={{ $category->slug }}">
                                {{ $category->name }}
                            </a>
                        @endforeach

                        <!-- Link Search -->
                        <form method="GET" action="{{ route('blog') }}" class="blog-search-form">
                            @if (request('category'))
                                <input type="hidden" name="category" value="{{ request('category') }}">
                            @endif
                            <input type="text" name="search" class="blog-search-input" placeholder="Cari artikel..."
                                value="{{ request('search') }}">
                            <button type="submit" class="blog-search-button">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20"
                                    fill="none">
                                    <path
                                        d="M9.58335 17.5C13.9556 17.5 17.5 13.9556 17.5 9.58335C17.5 5.2111 13.9556 1.66669 9.58335 1.66669C5.2111 1.66669 1.66669 5.2111 1.66669 9.58335C1.66669 13.9556 5.2111 17.5 9.58335 17.5Z"
                                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round"></path>
                                    <path d="M18.3334 18.3334L16.6667 16.6667" stroke="currentColor" stroke-width="1.5"
                                        stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                            </button>
                        </form>

                    </div>
                </div>
            </div>

            @if ($featuredPost)
                <!-- Featured Post Section -->
                <div class="featured-post-card">
                    <div class="featured-post-content">
                        <div class="featured-post-text">
                            <a href="{{ route('blog.show', $featuredPost->slug) }}" class="featured-post-title">
                                {{ $featuredPost->title }}
                            </a>
                            <p class="featured-post-meta">
                                {{ $featuredPost->published_at->isoFormat('D MMM YYYY') }} oleh Admin
                            </p>
                            <p class="featured-post-excerpt">
                                {{ $featuredPost->excerpt ?? Str::limit(strip_tags($featuredPost->content), 150) }}
                            </p>
                            @if ($featuredPost->category)
                                <span class="featured-post-category">{{ $featuredPost->category->name }}</span>
                            @endif
                        </div>
                        <div class="featured-post-image">
                            @if ($featuredPost->thumbnail_url)
                                <img src="{{ $featuredPost->thumbnail_url }}" alt="{{ $featuredPost->title }}">
                            @else
                                <img src="{{ asset('template-assets/images/blog-content/placeholder-pink.png') }}"
                                    alt="Placeholder">
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            <!-- Latest Articles Section -->
            <h2 class="latest-articles-title">Artikel Terbaru</h2>

            @if ($latestPosts->isEmpty())
                <div class="text-center py-10">
                    <p class="text-gray-400">Belum ada artikel yang tersedia.</p>
                </div>
            @else
                <div class="posts-grid">
                    @foreach ($latestPosts as $post)
                        <div class="post-card">
                            @if ($post->thumbnail_url)
                                <img class="post-card-image" src="{{ $post->thumbnail_url }}" alt="{{ $post->title }}">
                            @else
                                <img class="post-card-image"
                                    src="{{ asset('template-assets/images/blog-content/placeholder-pink-small.png') }}"
                                    alt="Placeholder">
                            @endif
                            <div class="post-card-content">
                                <a href="{{ route('blog.show', $post->slug) }}" class="post-card-title">
                                    {{ $post->title }}
                                </a>
                                <p class="post-card-meta">{{ $post->published_at->isoFormat('D MMM YYYY') }}</p>
                                <p class="post-card-excerpt">
                                    {{ $post->excerpt ?? Str::limit(strip_tags($post->content), 100) }}
                                </p>
                                @if ($post->category)
                                    <span class="post-card-category">{{ $post->category->name }}</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination Links -->
                @if ($latestPosts->hasPages())
                    <div class="blog-pagination">
                        {{ $latestPosts->appends(request()->query())->links() }}
                        {{-- Atau, jika ingin lebih eksplisit hanya append 'category': --}}
                        {{-- {{ $latestPosts->appends(['category' => request('category')])->links() }} --}}
                    </div>
                @endif
            @endif

        </div>
    </div>
@endsection
