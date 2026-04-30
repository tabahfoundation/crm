<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model;
class WhatsAppCampaignRecipient extends Model { protected $fillable=['whatsapp_campaign_id','contact_id','contact_phone_id','phone_e164','name','status','skip_reason','send_attempts','provider_message_id','last_error','queued_at','sent_at','delivered_at','read_at','failed_at','metadata']; protected $casts=['metadata'=>'array']; public function campaign(){return $this->belongsTo(WhatsAppCampaign::class,'whatsapp_campaign_id');} }
