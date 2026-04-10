<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\User;

class IctadminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create User
        $user = User::create([
            'name_eng' => 'IctAdmin User',
            'name_ban' => 'আইসিটি অ্যাডমিন ইউজার',
            'email' => 'ictadmin@example.com',
            'status' => 'draft',
            'nid' => '1232227891',
            'mobile' => '019XXXXXXXX',
            'email_verified_at' => Carbon::now(),
            'password' => Hash::make('password123'), // secure password
            'remember_token' => Str::random(10),
        ]);

        // Assign Role (role_id = 2)
        DB::table('model_has_roles')->insert([
            'role_id' => 2,
            'model_type' => User::class,
            'model_id' => $user->id,
        ]);
    }
}
