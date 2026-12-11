<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

use function Laravel\Prompts\password;

#[Signature('app:make-admin {email : The email of the user} {--name= : Name for a new user}')]
#[Description('Make a user an administrator (creates the user if there is none)')]
class MakeAdmin extends Command
{
    public function handle(): int
    {
        $email = Str::lower((string) $this->argument('email'));

        $user = User::query()->where('email', $email)->first();

        if ($user === null) {
            $plain = $this->input->isInteractive()
                ? password(label: 'Password for the new user', required: true, validate: fn (string $value): ?string => strlen($value) < 12 ? 'Use at least 12 characters.' : null)
                : Str::password(16);

            $user = new User;
            $user->forceFill([
                'name' => $this->option('name') ?: Str::before($email, '@'),
                'email' => $email,
                'password' => Hash::make($plain),
                'email_verified_at' => now(),
            ]);

            if (! $this->input->isInteractive()) {
                $this->warn("Generated password: {$plain}");
            }
        }

        $user->forceFill(['is_admin' => true, 'email_verified_at' => $user->email_verified_at ?? now()])->save();

        $this->info("{$user->email} is an administrator. Sign in at ".url('/admin'));

        return self::SUCCESS;
    }
}
