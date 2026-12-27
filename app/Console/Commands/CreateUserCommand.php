<?php

namespace App\Console\Commands;

use App\Actions\CreateSuperUserAction;
use App\Actions\SyncAdminRoleAction;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CreateUserCommand extends Command
{
    protected $signature = 'myblog4u:create:user';

    protected $description = 'Create admin user';

    public function handle(): int
    {
        try {
            $user = app(CreateSuperUserAction::class)->handle($this->getUserData());
            app(SyncAdminRoleAction::class)->handle();

            $this->info(sprintf(
                'Admin user %s has been created. You can login at %s',
                $user->email ?? $user->username,
                route('login')
            ));

            return self::SUCCESS;
        } catch (\Throwable $exception) {
            $this->error('User could not be created.');
            $this->error($exception->getMessage());

            return self::FAILURE;
        }
    }

    protected function getUserData(): array
    {
        return [
            'name' => $this->askValidated(
                'Name',
                ['required', 'string', 'min:2', 'max:60']
            ),
            'email' => $this->askValidated(
                'Email address',
                [
                    'required',
                    'email',
                    'max:60',
                    Rule::unique((new User)->getTable(), 'email'),
                ]
            ),
            'username' => $this->askValidated(
                'Username',
                [
                    'required',
                    'string',
                    'min:4',
                    'max:60',
                    Rule::unique((new User)->getTable(), 'username'),
                ]
            ),
            'password' => $this->askValidated(
                'Password',
                ['required', 'string', 'min:6', 'max:60'],
                secret: true
            ),
        ];
    }

    protected function askValidated(string $label, array $rules, bool $secret = false): string
    {
        while (true) {
            $value = $secret ? $this->secret($label) : $this->ask($label);

            $validator = Validator::make(
                [$label => $value],
                [$label => $rules]
            );

            if ($validator->fails()) {
                foreach ($validator->errors()->all() as $message) {
                    $this->error($message);
                }

                continue;
            }

            return (string) $value;
        }
    }
}
