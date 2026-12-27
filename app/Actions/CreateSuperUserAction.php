<?php

namespace App\Actions;

use App\Enums\NotificationType;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CreateSuperUserAction
{
    public function __construct(
        private CreateUserActivationAction $createUserActivationAction
    ) {}

    public function handle(array $data): User
    {
        return DB::transaction(function () use ($data) {
            $user = new User();
            $user->forceFill([
                'name'              => $data['name'],
                'username'          => $data['username'],
                'email'             => $data['email'],
                'password'          => Hash::make($data['password']),
                'is_admin'          => true,
                'avatar'            => 'default.jpg',
                'cover_photo'       => 'sunset.jpg',
                'email_verified_at' => now(),
            ])->save();

            $this->createUserActivationAction->create($user, true);

            $user->profile()->create([
                'is_public' => true,
            ]);

            foreach (NotificationType::cases() as $type) {
                $user->adminNotificationSettings()->create([
                    'type'       => $type->value,
                    'is_enabled' => true,
                ]);
            }

            return $user;
        });
    }
}
