<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ইউজারদের ডাটা একটি অ্যারেতে সাজিয়ে নেওয়া হলো
        $usersData = [
            [
                'name_eng' => 'Admin',
                'name_ban' => 'অ্যাডমিন ইউজার',
                'email' => 'admin@example.com',
                'role_id' => 1, // ধরুন ১ হলো Super Admin
                  'status' => 'null', // ডিফল্ট স্ট্যাটাস
                  'is_approved' => 1, // ডিফল্ট অনুমোদন স্ট্যাটাস
            ],
            [
                'name_eng' => 'AO',
                'name_ban' => 'প্রশাসনিক কর্মকর্তা',
                'email' => 'ao1@example.com',
                'role_id' => 3, 
                  'status' => 'draft', // ডিফল্ট স্ট্যাটাস
            ],
            [
                'name_eng' => 'AO',
                'name_ban' => 'প্রশাসনিক কর্মকর্তা',
                'email' => 'ao2@example.com',
                'role_id' => 3,
                  'status' => 'draft', 
            ],
            [
                'name_eng' => 'staff User',
                'name_ban' => 'কর্মচারী ইউজার',
                'email' => 'staff1@example.com',
                'role_id' => 5, 
                  'status' => 'draft', 
            ],
            [
                'name_eng' => 'sfaff User',
                'name_ban' => 'কর্মচারী ইউজার',
                'email' => 'staff2@example.com',
                'role_id' => 5, // ধরুন ৫ হলো Guest
                  'status' => 'draft', // ডিফল্ট স্ট্যাটাস
            ],
        ];

        foreach ($usersData as $data) {
            // ১. ইউজার তৈরি করা
            $user = User::create([
                'name_eng' => $data['name_eng'],
                'name_ban' => $data['name_ban'],
                'email' => $data['email'],
              
                'nid' => rand(1000000000, 9999999999), // ইউনিক দেখানোর জন্য র‍্যান্ডম NID
                'mobile' => '017' . rand(10000000, 99999999), // র‍্যান্ডম মোবাইল নম্বর
                'email_verified_at' => Carbon::now(),
                'password' => Hash::make('password123'),
                'remember_token' => Str::random(10),
            ]);

            // ২. রোল অ্যাসাইন করা (model_has_roles টেবিলে)
            DB::table('model_has_roles')->insert([
                'role_id' => $data['role_id'],
                'model_type' => User::class,
                'model_id' => $user->id,
            ]);
        }
    }
}
