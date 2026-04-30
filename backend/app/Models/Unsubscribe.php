<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model;
class Unsubscribe extends Model { protected $fillable=['campaign_id','campaign_recipient_id','contact_id','email','token','reason','source','unsubscribed_at','metadata']; protected $casts=['metadata'=>'array','unsubscribed_at'=>'datetime']; }
