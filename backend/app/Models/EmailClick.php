<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model;
class EmailClick extends Model { protected $fillable=['campaign_id','campaign_recipient_id','contact_id','original_url','normalized_url','click_count','first_clicked_at','last_clicked_at','ip_hash','user_agent']; }
