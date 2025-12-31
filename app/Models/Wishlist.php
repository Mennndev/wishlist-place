<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Wishlist extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'location',
        'description',
        'image',
        'status',
        'priority',
        'created_by',
        'visited_at', // 👈 TAMBAHKAN INI
    ];

    protected $casts = [
        'priority' => 'integer',
        'visited_at' => 'datetime', // 👈 TAMBAHKAN INI
    ];

    // Relasi dengan user
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Accessor untuk full image URL
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return Storage::url($this->image);
        }

        return 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=800&h=600&fit=crop';
    }

    // Accessor untuk status badge
    public function getStatusBadgeAttribute()
    {
        return $this->status === 'visited'
            ? '<span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded-full">✓ Visited</span>'
            : '<span class="bg-pink-100 text-pink-800 text-xs font-medium px-2.5 py-0.5 rounded-full">♡ Dreaming</span>';
    }

    // Scope untuk filter
    public function scopeVisited($query)
    {
        return $query->where('status', 'visited');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('priority', 'desc')->orderBy('created_at', 'desc');
    }
}
