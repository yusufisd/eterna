<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'first_name' => 'Admin',
            'last_name' => 'User',
            'email' => 'admin@eterna.com',
            'phone' => '5551234567',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        User::create([
            'first_name' => 'Yazar',
            'last_name' => 'Bir',
            'email' => 'yazar1@eterna.com',
            'phone' => '5551234568',
            'password' => Hash::make('password'),
            'role' => 'author',
            'email_verified_at' => now(),
        ]);

        User::create([
            'first_name' => 'Yazar',
            'last_name' => 'İki',
            'email' => 'yazar2@eterna.com',
            'phone' => '5551234569',
            'password' => Hash::make('password'),
            'role' => 'author',
            'email_verified_at' => now(),
        ]);

        for ($i = 1; $i <= 10; $i++) {
            User::create([
                'first_name' => 'Kullanıcı',
                'last_name' => $i,
                'email' => "user{$i}@eterna.com",
                'phone' => '555123' . str_pad(4570 + $i, 4, '0', STR_PAD_LEFT),
                'password' => Hash::make('password'),
                'role' => 'user',
                'email_verified_at' => now(),
            ]);
        }

        $this->call([
            CategorySeeder::class,
            PostSeeder::class,
            CommentSeeder::class,
        ]);
    }
}
