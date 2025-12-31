<?php

namespace App\Models;

// Laravel ရဲ့ Eloquent Core Classes တွေကို Import လုပ်ခြင်း
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comment extends Model
{
    use HasFactory;

    /**
     * Database table name
     */
    protected $table = 'comments';

    /**
     * Mass Assignment Column
     */
    protected $fillable = [
        'post_id',
        'user_id',
        'comment_text',
    ];

    /**
     * Relationship
     * (Inverse of One-to-Many)
     */
    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    /**
     * Relationship
     * (Inverse of One-to-Many)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
