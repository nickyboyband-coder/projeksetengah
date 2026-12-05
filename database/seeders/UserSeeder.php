<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;


class UserSeeder extends Seeder
{
    /**fr4rtf45tg54efr5423w
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name'=>'admin',
            'email'=>'admin@gmail.com',
            'password'=>Hash::make('123'),
            'role'=>'admin'
        ]);
         User::create([
            'name'=>'customer',
            'email'=>'customer@gmail.com',
            'password'=>Hash::make('123'),
            'role'=>'customer'
        ]);
    }
}
