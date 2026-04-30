<?php
namespace App\Http\Requests; use Illuminate\Foundation\Http\FormRequest;
class SuppressionRequest extends FormRequest { public function authorize(): bool { return true; } public function rules(): array { return ['email'=>'required|email','reason'=>'required|in:unsubscribed,hard_bounce,complaint,do_not_contact,manual','source'=>'nullable|string','notes'=>'nullable|string']; }}
