<?php
namespace App\Http\Requests; use Illuminate\Foundation\Http\FormRequest;
class StoreWhatsAppCampaignRequest extends FormRequest { public function authorize(): bool { return true; } public function rules(): array { return ['name'=>'required|string','provider_id'=>'nullable|exists:whatsapp_providers,id','whatsapp_template_id'=>'nullable|exists:whatsapp_templates,id','recipient_source_type'=>'required|in:all_contacts,list,segment,manual_selection','recipient_source_id'=>'nullable|integer']; }}
