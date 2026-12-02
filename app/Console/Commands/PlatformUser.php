<?php

namespace App\Console\Commands;

use App\Models\Platform\PlatformUser as User;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

/**
 * Create or reset a super admin. The password is written to a file only
 * root can read (never printed):
 *   php artisan platform:user owner@example.com "Owner Name" --password-file=/root/.platform-pass
 */
class PlatformUser extends Command
{
    protected $signature = 'platform:user {email} {name} {--password-file= : Where to write the new password (chmod 600)}';
    protected $description = 'Create or reset a platform super admin';

    public function handle(): int
    {
        $file = (string) $this->option('password-file');
        if ($file === '') {
            $this->error('Give --password-file so the password is never shown on screen.');
            return self::FAILURE;
        }
        $password = Str::password(16, symbols: false);
        $user = User::updateOrCreate(['email' => strtolower($this->argument('email'))], ['name' => $this->argument('name'), 'password' => $password]);
        $old = umask(077);
        file_put_contents($file, "Platform login: {$user->email}\nPassword: {$password}\n");
        umask($old);
        @chmod($file, 0600);
        $this->info('Super admin ready: ' . $user->email . ' (password saved to ' . $file . ')');

        return self::SUCCESS;
    }
}
