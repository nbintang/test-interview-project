<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\DatabaseManager;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(DatabaseManager $database): void
    {
        if (! app()->environment('local', 'testing')) {
            return;
        }

        $database->transaction(function (): void {
            $admin = User::query()->firstOrCreate(
                ['email' => 'admin@example.com'],
                ['name' => 'Admin Inventaris', 'password' => 'Admin123!'],
            );

            if ($admin->wasRecentlyCreated) {
                $admin->forceFill(['is_admin' => true])->save();
            }

            if (! $admin->is_admin) {
                $this->command?->warn('Email demo sudah terdaftar. Hak akses akun tetap sama.');
            }

            if (Category::query()->exists() || Product::query()->exists()) {
                $this->command?->info('Seed inventaris dilewati karena tabel sudah berisi data.');

                return;
            }

            $this->call([CategorySeeder::class, ProductSeeder::class]);
        });
    }
}
