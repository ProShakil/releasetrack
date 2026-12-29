<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

class CreateAdmin extends Command
{
    protected $signature = 'releasetrack:create-admin {--name=} {--email=} {--password=}';

    protected $description = 'Create (or promote) an administrator account';

    public function handle(): int
    {
        $name = $this->option('name') ?: text('Name', required: true);
        $email = $this->option('email') ?: text('Email', required: true);
        $plain = $this->option('password') ?: password('Password', required: true);

        $existing = User::where('email', $email)->first();

        $validator = Validator::make(
            ['name' => $name, 'email' => $email, 'password' => $plain],
            [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255'],
                'password' => $existing && ! $this->option('password') ? ['nullable'] : ['required', Password::defaults()],
            ]
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = $existing ?? new User(['email' => $email]);
        $user->name = $name;
        $user->role = User::ROLE_ADMIN;
        $user->is_active = true;
        $user->password = $plain;
        $user->email_verified_at ??= now();
        $user->save();

        $this->info(($existing ? 'Updated' : 'Created')." administrator {$email}.");

        return self::SUCCESS;
    }
}