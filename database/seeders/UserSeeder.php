<?php

    namespace Database\Seeders;

    use Illuminate\Database\Seeder;
    use App\Models\User;
    use Illuminate\Support\Facades\Hash;

    class UserSeeder extends Seeder {
        public function run() {
            User::create([
                'name' => 'Administrador',
                'email' => 'admin@lanzarote.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]);

            User::create([
                'name' => 'Usuario Normal',
                'email' => 'user@lanzarote.com',
                'password' => Hash::make('user123'),
                'role' => 'user',
                'email_verified_at' => now(),
            ]);

            User::factory(5)->create();
        }
    }