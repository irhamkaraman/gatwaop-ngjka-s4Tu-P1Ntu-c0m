<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'text_start',
        'text_highlight',
        'text_end',
        'author_name',
        'author_title',
        'is_active',
        'sort_order',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Scope for active testimonials.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for ordering by sort_order.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    /**
     * Accessor untuk mendapatkan teks testimoni lengkap.
     * Berguna saat menampilkan di frontend.
     */
    public function getFullTextAttribute(): string
    {
        return implode('', [
            $this->text_start ?? '',
            $this->text_highlight ?? '',
            $this->text_end ?? ''
        ]);
    }
}
