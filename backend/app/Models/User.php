<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
class User extends Authenticatable { use HasApiTokens, Notifiable; protected $fillable=['name','email','password']; protected $hidden=['password','remember_token']; public function roles(){return $this->belongsToMany(Role::class,'role_user');} public function hasPermission(string $permission): bool { return $this->roles()->whereHas('permissions',fn($q)=>$q->where('name',$permission))->exists(); }}
