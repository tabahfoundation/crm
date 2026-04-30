<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model; use Illuminate\Database\Eloquent\SoftDeletes;
class SenderIdentity extends Model { use SoftDeletes; protected $fillable=['sender_name','sender_email','domain','provider','status','is_default','created_by','updated_by']; protected $casts=['is_default'=>'boolean']; public function creator(){return $this->belongsTo(User::class,'created_by');}}
