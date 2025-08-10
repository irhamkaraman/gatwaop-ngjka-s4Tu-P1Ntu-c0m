<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class BlogPost extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'thumbnail_path',
        'excerpt',
        'content',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'is_published',
        'published_at',
        // 'author_id', // Jika menggunakan author
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'content' => 'string', // Atau custom cast jika perlu
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        // Membuat slug secara otomatis sebelum menyimpan
        static::creating(function ($post) {
            if (empty($post->slug)) {
                $post->slug = Str::slug($post->title);
            }
            // Atur published_at jika langsung dipublikasikan saat creating
            if ($post->is_published && !$post->published_at) {
                $post->published_at = now();
            }
        });

        // Memperbarui slug jika judul berubah & post sudah ada (bukan creating)
        static::updating(function ($post) {
            if ($post->isDirty('title') && !empty($post->title) && !$post->wasRecentlyCreated) {
                // Cegah infinite loop: hanya update slug jika belum dirty
                if (!$post->isDirty('slug')) {
                    $post->slug = Str::slug($post->title);
                }
            }
            // Update published_at jika status publikasi berubah
            if ($post->isDirty('is_published')) {
                if ($post->is_published && !$post->published_at) {
                    $post->published_at = now();
                } elseif (!$post->is_published) {
                    $post->published_at = null;
                }
            }
        });
    }

    /**
     * Relasi ke model BlogCategory.
     */
    public function category()
    {
        return $this->belongsTo(BlogCategory::class);
    }

    /**
     * Accessor untuk mendapatkan URL thumbnail.
     */
    public function getThumbnailUrlAttribute(): ?string
    {
        if ($this->thumbnail_path) {
            // Gunakan Storage facade untuk mendapatkan URL yang benar
            // Asumsi disk 'public' digunakan untuk thumbnails
            return Storage::url($this->thumbnail_path);
        }
        return null; // Atau kembalikan URL default placeholder jika diperlukan
    }

    /**
     * Scope for published posts.
     */
    public function scopePublished($query)
    {
        return $query->where('is_published', true)->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    /**
     * Scope for ordering by published date, newest first.
     */
    public function scopeRecent($query)
    {
        return $query->orderBy('published_at', 'desc');
    }
}
