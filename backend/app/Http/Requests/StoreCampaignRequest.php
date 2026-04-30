<?php
namespace App\Http\Requests; use Illuminate\Foundation\Http\FormRequest;
class StoreCampaignRequest extends FormRequest { public function authorize(): bool { return true; } public function rules(): array { return ['name'=>'required|string|max:255','subject'=>'required|string|max:255','email_template_id'=>'nullable|exists:email_templates,id','sender_identity_id'=>'nullable|exists:sender_identities,id','recipient_source_type'=>'required|in:all_contacts,list,segment,manual_selection','recipient_source_id'=>'nullable|integer','notes'=>'nullable|string']; }}
