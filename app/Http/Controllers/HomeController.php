<?php

namespace App\Http\Controllers;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Site;
use App\Models\SubscriptionPlan;
use App\Models\Faq;
use App\Models\SubscriptionBenefit;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::where('is_active', true)
            ->orderBy('sort_order')
            ->take(5)
            ->get();

        return view('home.index', compact('testimonials'));
    }

    public function about()
    {
        $benefits = SubscriptionBenefit::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $communitySetting = \App\Models\CommunitySetting::first();

        return view('home.about', compact('benefits', 'communitySetting'));
    }

    public function features()
    {
        $premiumSites = Site::where('visibility', 'premium')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $eliteSites = Site::where('visibility', 'elite')
            ->orWhere('visibility', 'both')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('home.features', compact('premiumSites', 'eliteSites'));
    }

    public function pricing()
    {
        $plans = SubscriptionPlan::where('is_active', true)
            ->orderBy('price', 'asc')
            ->get();

        $faqs = Faq::where('is_active', true)
            ->orderBy('order')
            ->get();

        return view('home.pricing', compact('plans', 'faqs'));
    }

    public function blog(Request $request)
    {
        // 1. Ambil parameter dari query string
        $categorySlug = $request->query('category');
        $searchTerm = trim($request->query('search')); // Trim whitespace

        // 2. Cari kategori berdasarkan slug jika parameter ada
        $selectedCategory = null;
        if ($categorySlug) {
            $selectedCategory = BlogCategory::where('slug', $categorySlug)
                ->where('is_active', true)
                ->first();
            // Jika kategori tidak valid, biarkan $selectedCategory null
            // Halaman akan menampilkan semua post atau hasil pencarian
        }

        // 3. Ambil semua kategori aktif untuk tab navigasi
        $categories = BlogCategory::where('is_active', true)
            ->orderBy('name')
            ->get();

        // 4. Bangun query dasar untuk post yang dipublikasikan
        $publishedPostsQuery = BlogPost::where('is_published', true)
            ->where('published_at', '<=', now())
            ->with('category');

        // 5. Terapkan filter kategori jika kategori dipilih
        if ($selectedCategory) {
            $publishedPostsQuery->where('category_id', $selectedCategory->id);
        }

        // 6. Terapkan filter pencarian jika ada term
        if (!empty($searchTerm)) {
            // Gunakan whereHas untuk mencari dalam relasi category juga jika diperlukan
            $publishedPostsQuery->where(function ($query) use ($searchTerm) {
                $query->where('title', 'like', '%' . $searchTerm . '%')
                    ->orWhere('excerpt', 'like', '%' . $searchTerm . '%')
                    ->orWhere('content', 'like', '%' . $searchTerm . '%')
                    ->orWhereHas('category', function ($q) use ($searchTerm) {
                        $q->where('name', 'like', '%' . $searchTerm . '%');
                    });
                // Anda bisa menambahkan pencarian di kolom lain seperti tags, meta_description, dll.
            });
        }

        // 7. Ambil featured post (yang pertama berdasarkan published_at dari hasil query yang difilter)
        $featuredPostQuery = clone $publishedPostsQuery;
        // Tambahkan kondisi untuk memastikan featured post tidak kosong jika hasil pencarian kosong
        $featuredPost = $featuredPostQuery->latest('published_at')->first();

        // 8. Ambil sisa post terbaru (dari query yang difilter), exclude featured jika ada
        //     dan jika bukan hasil pencarian (karena featured mungkin tidak relevan saat searching)
        $latestPostsQuery = clone $publishedPostsQuery;
        $latestPosts = $latestPostsQuery
            // Hanya exclude featured jika tidak ada pencarian dan featured post ada
            // ->when(!$searchTerm && $featuredPost, function ($query, $featuredPost) {
            //     return $query->where('id', '!=', $featuredPost->id);
            // })
            // Atau, biarkan featured post muncul di daftar jika diinginkan saat searching
            // Untuk sekarang, kita exclude featured post jika ada, terlepas dari pencarian
            ->when($featuredPost, function ($query, $featuredPost) {
                // Exclude featured post dari daftar latest untuk menghindari duplikasi
                return $query->where('id', '!=', $featuredPost->id);
            })
            ->latest('published_at')
            ->paginate(9)
            ->appends([
                'category' => $categorySlug,
                'search' => $searchTerm
            ]); // Pastikan pagination menyertakan parameter

        // 9. Kirim data ke view
        return view('home.blog.index', compact(
            'categories',
            'featuredPost',
            'latestPosts',
            'selectedCategory',
            'searchTerm' // Kirim searchTerm juga jika perlu digunakan di view
        ));
    }

    // Tambahkan method untuk menampilkan detail post berdasarkan slug
    public function showBlogPost($slug)
    {
        // Cari post berdasarkan slug dan pastikan sudah dipublikasikan
        $post = BlogPost::published()
            ->with('category') // Eager load kategori
            ->where('slug', $slug)
            ->firstOrFail(); // Akan menghasilkan 404 jika tidak ditemukan

        // Ambil beberapa post terkait (dari kategori yang sama, kecuali post ini)
        $relatedPosts = BlogPost::published()
            ->where('category_id', $post->category_id)
            ->where('id', '!=', $post->id)
            ->with('category')
            ->latest('published_at')
            ->take(3) // Ambil 3 post terkait
            ->get();

        return view('home.blog.show', compact('post', 'relatedPosts'));
    }
}
