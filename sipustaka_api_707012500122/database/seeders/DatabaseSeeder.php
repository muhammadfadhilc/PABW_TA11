<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder
{
 public function run(): void
 {
    User::firstOrCreate(['email'=>'budi@example.com'],['name'=>'Budi Santoso','password'=>Hash::make('praktikum123')]);
    User::firstOrCreate(['email'=>'andi@example.com'],['name'=>'Andi Saputra','password'=>Hash::make('praktikum123')]);
 }
}
