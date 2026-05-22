<?php
// FILE: app/Policies/ClaimPolicy.php

namespace App\Policies;

use App\Models\Claim;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ClaimPolicy
{
    public function create(User $user): bool
    {
        return !$user->isBanned();
    }

    public function review(User $user, Claim $claim): Response
    {
        // Only the finder (post owner) can review claims on their found items
        return $user->id === $claim->post->user_id
            ? Response::allow()
            : Response::deny('Only the finder can review this claim.');
    }
}