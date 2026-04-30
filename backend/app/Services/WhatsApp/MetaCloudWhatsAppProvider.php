<?php
namespace App\Services\WhatsApp;
use App\Models\WhatsAppTemplate; use Illuminate\Http\Request; use Illuminate\Support\Str;
class MetaCloudWhatsAppProvider implements WhatsAppProviderInterface {
public function sendTemplateMessage(string $to, WhatsAppTemplate $template, array $variables=[], array $metadata=[]): WhatsAppSendResult { return new WhatsAppSendResult(true,'meta_'.Str::uuid(),'sent',null,['mock'=>true]); }
public function parseWebhook(array $payload): array { return $payload['events'] ?? []; }
public function verifyWebhook(Request $request): bool { return $request->query('hub_verify_token')===env('WHATSAPP_META_WEBHOOK_VERIFY_TOKEN'); }
}
