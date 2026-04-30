<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ContactEmail extends Model { protected $fillable=['contact_id','email','email_normalized','is_primary']; }
