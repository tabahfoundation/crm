<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model; use Illuminate\Database\Eloquent\SoftDeletes;
class EmailTemplate extends Model { use SoftDeletes; protected $fillable=['name','subject','html_body','text_body','builder_schema','variables','status','created_by','updated_by']; protected $casts=['builder_schema'=>'array','variables'=>'array']; public function creator(){return $this->belongsTo(User::class,'created_by');}}
