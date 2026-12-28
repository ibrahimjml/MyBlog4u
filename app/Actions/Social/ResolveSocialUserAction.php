<?php

namespace App\Actions\Social;

use App\Actions\CreateUserActivationAction;
use App\Helpers\DeleteFile;
use App\Models\Role;
use App\Models\User;
use App\Traits\ImageUploadTrait;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\AbstractUser;
use Throwable;

class ResolveSocialUserAction
{
    use ImageUploadTrait;

    public function __construct(
        private readonly CreateUserActivationAction $createActivation,
    ) {}

    public function execute(AbstractUser $oauth): User
    {
        $email = $oauth->getEmail();

        $user = User::query()->where('email', $email)->first();

        if ($user) {
            return $user;
        }

        return DB::transaction(function () use ($oauth, $email): User {
            $newimage = null;

            $user = User::query()->create([
                'name' => $oauth->getName() ?: Str::before($email, '@'),
                'username' => $this->generateUsername($oauth->getName(), $email),
                'email' => $email,
                'password' => Hash::make(Str::random(40)),
            ]);

            try {
                $avatarUrl = $oauth->getAvatar();

                if ($avatarUrl) {
                    $newimage = $this->storeRemoteAvatar($avatarUrl, $user->username);
                }
            } catch (Throwable $e) {
                DeleteFile::existImage('avatars/'.$newimage);
                $newimage = null;
                Log::warning('Social avatar upload failed: '.$e->getMessage());
            }

            $user->forceFill([
                'email_verified_at' => now(),
                'avatar' => $newimage ?: 'default.jpg',
            ])->save();

            $role = Role::query()->firstOrCreate(['name' => 'User']);
            $user->roles()->syncWithoutDetaching([$role->id]);

            $this->createActivation->create($user);

            return $user;
        });
    }

    private function storeRemoteAvatar(string $url, string $username): ?string
    {
        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));

        if (! filter_var($url, FILTER_VALIDATE_URL) || ! in_array($scheme, ['http', 'https'], true)) {
            return null;
        }

        $response = Http::timeout(10)->get($url);

        if (! $response->successful() || $response->body() === '') {
            return null;
        }

        $tempPath = tempnam(sys_get_temp_dir(), 'social-avatar-');

        if ($tempPath === false) {
            return null;
        }

        try {
            if (file_put_contents($tempPath, $response->body()) === false) {
                return null;
            }

            $mime = $response->header('Content-Type') ?: 'image/jpeg';
            $avatar = new UploadedFile($tempPath, 'avatar', $mime, null, true);

            return $this->uploadAvatarImage($avatar, $username);
        } finally {
            if (is_file($tempPath)) {
                @unlink($tempPath);
            }
        }
    }

    private function generateUsername(?string $name, string $email): string
    {
        $source = $name ?: Str::before($email, '@');
        $base = Str::lower(preg_replace('/[^a-z0-9]/i', '', Str::ascii($source)));
        $base = substr($base ?: 'user', 0, 10);

        if (strlen($base) < 5) {
            $base = str_pad($base, 5, '0', STR_PAD_RIGHT);
        }

        do {
            $username = substr($base . random_int(1000, 9999), 0, 15);
        } while (User::query()->where('username', $username)->exists());

        return $username;
    }
}
