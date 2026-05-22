<?php
// FILE: app/Models/Claim.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Claim extends Model
{
    use HasFactory;

    protected $fillable = [
        'post_id', 'user_id', 'full_name', 'item_description',
        'proof_details', 'date_lost', 'contact_email', 'contact_phone',
        'status', 'rejection_reason',
    ];

    protected $casts = [
        'date_lost' => 'date',
    ];

    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isAccepted(): bool
    {
        return $this->status === 'accepted';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }
}