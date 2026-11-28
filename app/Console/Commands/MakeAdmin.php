<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class MakeAdmin extends Command
{
    protected $signature = 'gapatra:admin {email : Email akun yang akan dijadikan admin} {--revoke : Cabut hak admin}';

    protected $description = 'Beri atau cabut hak akses panel admin untuk sebuah akun';

    public function handle(): int
    {
        $user = User::where('email', $this->argument('email'))->first();

        if (! $user) {
            $this->error('Akun tidak ditemukan. Buat dulu dengan: php artisan make:filament-user');

            return self::FAILURE;
        }

        $user->forceFill(['is_admin' => ! $this->option('revoke')])->save();
        $this->info($user->email.($user->is_admin ? ' sekarang admin.' : ' bukan admin lagi.'));

        return self::SUCCESS;
    }
}
