<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model; use Illuminate\Database\Eloquent\SoftDeletes;
class ContactList extends Model { use SoftDeletes; protected $table='lists'; protected $fillable=['name','description']; public function contacts(){return $this->belongsToMany(Contact::class,'list_contact');}}
