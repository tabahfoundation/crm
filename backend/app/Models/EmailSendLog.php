<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class EmailSendLog extends Model { protected $fillable=['campaign_id','campaign_recipient_id','contact_id','email','subject','provider','status','error_message','sent_by','sent_at','metadata']; protected $casts=['metadata'=>'array','sent_at'=>'datetime']; }
