<?php
namespace Database\Seeders;
use App\Models\Permission; use App\Models\Role; use Illuminate\Database\Seeder;
class RolesAndPermissionsSeeder extends Seeder { public function run(): void {
$roles=['Super Admin','Admin','Manager','Editor','Viewer'];
$permissions=[
'notifications.view','notifications.update','search.view','activity_logs.view',
'campaigns.view','campaigns.report','whatsapp.campaigns.view','whatsapp.campaigns.report',
'whatsapp.providers.view','whatsapp.providers.create','whatsapp.providers.update','whatsapp.providers.delete',
'whatsapp.templates.view','whatsapp.templates.create','whatsapp.templates.update','whatsapp.templates.delete',
'whatsapp.campaigns.view','whatsapp.campaigns.create','whatsapp.campaigns.update','whatsapp.campaigns.delete','whatsapp.campaigns.schedule','whatsapp.campaigns.send',
'whatsapp.messages.view','whatsapp.events.view','whatsapp.webhooks.manage'
];
foreach($roles as $role){Role::firstOrCreate(['name'=>$role]);} foreach($permissions as $permission){Permission::firstOrCreate(['name'=>$permission]);}
$all=Permission::pluck('id'); Role::where('name','Super Admin')->first()?->permissions()->sync($all);
}}
