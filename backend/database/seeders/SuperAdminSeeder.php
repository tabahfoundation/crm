<?php
namespace Database\Seeders;
use App\Models\Role; use App\Models\User; use Illuminate\Database\Seeder; use Illuminate\Support\Facades\Hash;
class SuperAdminSeeder extends Seeder { public function run(): void { $user=User::firstOrCreate(['email'=>'superadmin@tabah.local'],['name'=>'Super Admin','password'=>Hash::make('ChangeMe123!')]); $role=Role::where('name','Super Admin')->first(); if($role){$user->roles()->syncWithoutDetaching([$role->id]);} }}
