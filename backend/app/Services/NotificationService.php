<?php
namespace App\Services;
use App\Events\NotificationCreated; use App\Models\Role; use App\Models\User;
class NotificationService {
public function createForUser(User $user, string $type, array $data=[]): void { $user->notify(new \App\Notifications\SystemNotification($type,$data)); event(new NotificationCreated(['type'=>$type],$user->id)); }
public function createForRole(string $roleName, string $type, array $data=[]): void { $role=Role::where('name',$roleName)->first(); foreach($role?->users ?? [] as $u){$this->createForUser($u,$type,$data);} }
public function createForAdmins(string $type, array $data=[]): void { User::whereHas('roles',fn($q)=>$q->whereIn('name',['Admin','Super Admin']))->get()->each(fn($u)=>$this->createForUser($u,$type,$data)); }
public function broadcastNotification(User $user, string $type, array $data=[]): void { event(new NotificationCreated(['type'=>$type,'data'=>$data],$user->id)); }
}
