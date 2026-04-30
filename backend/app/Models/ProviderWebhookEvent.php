<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model;
class ProviderWebhookEvent extends Model { protected $fillable=['provider','event_type','external_message_id','campaign_id','campaign_recipient_id','email','payload','processed_at']; protected $casts=['payload'=>'array','processed_at'=>'datetime']; }
