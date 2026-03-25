<?php

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // $this->call(UsersTableSeeder::class);

        User::create([
            'id' => 1,
            'name' => "Master Admin",
            'email' => "admin@diagnosticoinstitucional.com",
            'password' => bcrypt("admin"),
            'institution' => "Resiliencia",
            'phonenumber' => '000-000-0000',
            'role' => 1,
        ]);
    }
}
