<?php

    namespace Database\Seeders;

    use Illuminate\Database\Seeder;
    use App\Models\User;
    use Illuminate\Support\Facades\Hash;

    class UserSeeder extends Seeder {
        public function run() {
            User::updateOrCreate([
                'email' => 'admin@lanzarote.com',
            ], [
                'name' => 'Administrador',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]);

            User::updateOrCreate([
                'email' => 'user@lanzarote.com',
            ], [
                'name' => 'Usuario Normal',
                'password' => Hash::make('user123'),
                'role' => 'user',
                'email_verified_at' => now(),
            ]);

            User::factory(5)->create();
        }
    }