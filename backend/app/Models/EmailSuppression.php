<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class EmailSuppression extends Model { protected $table='email_suppression_list'; protected $fillable=['email','reason','source','created_by','notes']; }
