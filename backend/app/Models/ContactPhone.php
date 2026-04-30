<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ContactPhone extends Model { protected $fillable=['contact_id','phone','phone_e164','is_primary']; }
