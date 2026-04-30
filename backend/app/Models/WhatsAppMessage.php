<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model;
class WhatsAppMessage extends Model { protected $fillable=['whatsapp_campaign_id','whatsapp_campaign_recipient_id','contact_id','provider_id','provider_message_id','direction','phone_e164','template_name','message_body','status','error_message','sent_by','sent_at','received_at','metadata']; protected $casts=['metadata'=>'array']; }
