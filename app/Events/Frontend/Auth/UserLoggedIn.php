<?php

namespace App\Events\Frontend\Auth;


use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\User; // ✅ Correct model import


class UserLoggedIn
{
    use Dispatchable, SerializesModels;

    public $user;

    public function __construct(User $user) // ✅ Use your actual User model
    {
        $this->user = $user;
    }
}