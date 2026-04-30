<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model; use Illuminate\Database\Eloquent\SoftDeletes;
class WhatsAppProvider extends Model { use SoftDeletes; protected $fillable=['name','provider_type','status','phone_number_id','business_account_id','from_number','webhook_verify_token','config','is_default','created_by','updated_by']; protected $casts=['config'=>'array','is_default'=>'boolean']; }
