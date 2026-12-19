<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

/**
 * Membuat (atau menjadikan admin) satu akun.
 *   php artisan percanesia:buat-admin email@kamu.com
 * Password diketik saat diminta (tidak tampil di layar dan tidak tersimpan di riwayat).
 */
class BuatAdmin extends Command
{
    protected $signature = 'percanesia:buat-admin {email : Email akun admin} {--nama=Admin Percanesia : Nama tampilan}';

    protected $description = 'Buat akun admin baru, atau jadikan akun yang sudah ada sebagai admin';

    public function handle(): int
    {
        $email = strtolower(trim($this->argument('email')));

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Format email tidak valid.');

            return self::FAILURE;
        }

        $user = User::where('email', $email)->first();

        $password = $this->secret($user
            ? 'Password baru (kosongkan untuk tidak mengubah password)'
            : 'Password admin (minimal 8 karakter)');

        if (! $user && strlen((string) $password) < 8) {
            $this->error('Password minimal 8 karakter.');

            return self::FAILURE;
        }

        if ($user) {
            $user->role = 'admin';
            if ($password) {
                if (strlen($password) < 8) {
                    $this->error('Password minimal 8 karakter.');

                    return self::FAILURE;
                }
                $user->password = $password; // otomatis di-hash oleh cast model
            }
            $user->save();
            $this->info("Akun {$email} sekarang berperan admin.");

            return self::SUCCESS;
        }

        User::create([
            'name' => $this->option('nama'),
            'email' => $email,
            'phone' => null,
            'role' => 'admin',
            'password' => $password,
        ]);

        $this->info("Akun admin {$email} berhasil dibuat.");

        return self::SUCCESS;
    }
}
