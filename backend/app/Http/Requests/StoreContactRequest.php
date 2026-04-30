<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class StoreContactRequest extends FormRequest { public function authorize(): bool { return true; } public function rules(): array { return ['full_name'=>'required|string|max:255','emails'=>'array','emails.*'=>'email','phones'=>'array','phones.*'=>'string|max:30']; } }
