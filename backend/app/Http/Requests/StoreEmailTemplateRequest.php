<?php
namespace App\Http\Requests; use Illuminate\Foundation\Http\FormRequest;
class StoreEmailTemplateRequest extends FormRequest { public function authorize(): bool { return true; } public function rules(): array { return ['name'=>'required|string|max:255','subject'=>'required|string|max:255','html_body'=>'required|string','text_body'=>'nullable|string','builder_schema'=>'nullable|array','variables'=>'nullable|array','status'=>'in:active,inactive']; }}
