<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Contact extends Model { use HasFactory, SoftDeletes; protected $fillable=['full_name','arabic_name','english_name','whatsapp_number','notes','created_by','updated_by'];
public function emails(){return $this->hasMany(ContactEmail::class);} public function phones(){return $this->hasMany(ContactPhone::class);} public function lists(){return $this->belongsToMany(ContactList::class,'list_contact');} public function segments(){return $this->belongsToMany(Segment::class,'segment_contact');}}
