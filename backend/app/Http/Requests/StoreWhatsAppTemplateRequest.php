<?php
namespace App\Http\Requests; use Illuminate\Foundation\Http\FormRequest;
class StoreWhatsAppTemplateRequest extends FormRequest { public function authorize(): bool { return true; } public function rules(): array { return ['provider_id'=>'nullable|exists:whatsapp_providers,id','name'=>'required|string','language_code'=>'required|string','status'=>'required|in:approved,pending,rejected,inactive','body'=>'required|string']; }}
