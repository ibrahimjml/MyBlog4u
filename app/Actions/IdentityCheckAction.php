<?php

namespace App\Actions;

use App\Mail\VerificationCode;
use App\Models\IdentityVerification;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class IdentityCheckAction
{
    public function execute(User $user): string
    {
        $code = Str::random(6);

        IdentityVerification::create([
            'user_id' => $user->id,
            'code' => $code,
            'expires_at' => now()->addMinutes(10),
        ]);

        Mail::to($user->email)->queue(new VerificationCode($user, $code));

        return $code;
    }
}
