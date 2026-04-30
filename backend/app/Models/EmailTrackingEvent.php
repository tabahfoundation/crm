<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model;
class EmailTrackingEvent extends Model { protected $fillable=['campaign_id','campaign_recipient_id','contact_id','event_type','url','ip_hash','user_agent','metadata','occurred_at']; protected $casts=['metadata'=>'array','occurred_at'=>'datetime']; }
