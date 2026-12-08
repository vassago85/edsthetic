<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

use function Laravel\Prompts\password;
use function Laravel\Prompts\select;

class ResetAdminPasswordCommand extends Command
{
    protected $signature = 'admin:reset-password
        {--email= : Email address of the admin to reset}
        {--password= : New password (at least 8 characters)}';

    protected $description = 'Reset the password of an existing admin';

    public function handle(): int
    {
        $email = $this->option('email');

        if ($email === null) {
            $emails = User::query()->orderBy('email')->pluck('email', 'email')->all();

            if ($emails === []) {
                $this->error('No admins exist. Run `admin:create` first.');

                return self::FAILURE;
            }

            $email = select(
                label: 'Which admin should have their password reset?',
                options: $emails,
            );
        }

        $user = User::query()->where('email', $email)->first();

        if ($user === null) {
            $this->error("No admin found with email {$email}.");

            return self::FAILURE;
        }

        $newPassword = $this->option('password') ?: password(
            label: 'New password',
            required: true,
            validate: fn (string $value): ?string => strlen($value) >= 8
                ? null
                : 'Use at least 8 characters.',
        );

        $validated = Validator::make(
            ['password' => $newPassword],
            ['password' => ['required', 'string', 'min:8']],
        );

        if ($validated->fails()) {
            foreach ($validated->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user->update(['password' => $newPassword]);

        $this->info("Password reset for {$user->email}. Sign in at /admin.");

        return self::SUCCESS;
    }
}
