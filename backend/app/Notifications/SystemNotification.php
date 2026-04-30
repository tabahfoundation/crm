<?php
namespace App\Notifications;
use Illuminate\Bus\Queueable; use Illuminate\Notifications\Notification;
class SystemNotification extends Notification { use Queueable; public function __construct(public string $type, public array $data=[]){} public function via(object $notifiable): array { return ['database']; } public function toArray(object $notifiable): array { return ['type'=>$this->type,'data'=>$this->data]; }}
