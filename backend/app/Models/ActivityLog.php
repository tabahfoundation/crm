<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ActivityLog extends Model { protected $fillable=['user_id','action','entity_type','entity_id','before_snapshot','after_snapshot','ip_hash','user_agent']; protected $casts=['before_snapshot'=>'array','after_snapshot'=>'array']; }
