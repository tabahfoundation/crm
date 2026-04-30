<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model;
class WhatsAppEvent extends Model { protected $fillable=['provider','event_type','provider_message_id','whatsapp_message_id','whatsapp_campaign_id','whatsapp_campaign_recipient_id','phone_e164','payload','processed_at']; protected $casts=['payload'=>'array']; }
