<?php
namespace App\Http\Requests; use Illuminate\Foundation\Http\FormRequest;
class StoreSenderIdentityRequest extends FormRequest { public function authorize(): bool { return true; } public function rules(): array { return ['sender_name'=>'required|string|max:255','sender_email'=>'required|email','domain'=>'nullable|string|max:255','provider'=>'required|in:smtp,resend,brevo,mailgun,custom','status'=>'required|in:active,inactive,needs_verification']; }}
