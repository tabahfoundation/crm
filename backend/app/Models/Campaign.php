<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model; use Illuminate\Database\Eloquent\SoftDeletes;
class Campaign extends Model { use SoftDeletes; protected $fillable=['name','type','subject','email_template_id','sender_identity_id','recipient_source_type','recipient_source_id','status','scheduled_at','created_by','updated_by','notes']; protected $casts=['scheduled_at'=>'datetime']; public function template(){return $this->belongsTo(EmailTemplate::class,'email_template_id');} public function senderIdentity(){return $this->belongsTo(SenderIdentity::class);} public function recipients(){return $this->hasMany(CampaignRecipient::class);} }
