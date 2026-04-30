<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class CampaignRecipient extends Model { protected $fillable=['campaign_id','contact_id','contact_email_id','email','name','status','skip_reason','send_attempts','last_error','queued_at','sent_at','failed_at','tracking_token','unsubscribe_token','metadata']; protected $casts=['metadata'=>'array','queued_at'=>'datetime','sent_at'=>'datetime','failed_at'=>'datetime']; public function campaign(){return $this->belongsTo(Campaign::class);} public function contact(){return $this->belongsTo(Contact::class);} public function contactEmail(){return $this->belongsTo(ContactEmail::class);} }
