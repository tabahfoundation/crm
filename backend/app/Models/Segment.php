<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model; use Illuminate\Database\Eloquent\SoftDeletes;
class Segment extends Model { use SoftDeletes; protected $fillable=['name','description']; public function contacts(){return $this->belongsToMany(Contact::class,'segment_contact');}}
