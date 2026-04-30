<?php
namespace App\Http\Requests; use Illuminate\Foundation\Http\FormRequest;
class StoreWhatsAppProviderRequest extends FormRequest { public function authorize(): bool { return true; } public function rules(): array { return ['name'=>'required|string','provider_type'=>'required|in:meta_cloud,twilio,dialog360,custom','status'=>'required|in:active,inactive,needs_configuration']; }}
