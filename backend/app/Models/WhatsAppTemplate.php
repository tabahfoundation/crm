<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model; use Illuminate\Database\Eloquent\SoftDeletes;
class WhatsAppTemplate extends Model { use SoftDeletes; protected $fillable=['provider_id','name','language_code','category','status','body','header','footer','buttons','variables','provider_template_id','created_by','updated_by']; protected $casts=['header'=>'array','buttons'=>'array','variables'=>'array']; }
