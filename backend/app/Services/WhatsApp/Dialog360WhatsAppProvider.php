<?php
namespace App\Services\WhatsApp;
use App\Models\WhatsAppTemplate; use Illuminate\Http\Request;
class Dialog360WhatsAppProvider implements WhatsAppProviderInterface { public function sendTemplateMessage(string $to, WhatsAppTemplate $template, array $variables=[], array $metadata=[]): WhatsAppSendResult { return new WhatsAppSendResult(false,null,'failed','TODO 360dialog implementation'); } public function parseWebhook(array $payload): array { return [$payload]; } public function verifyWebhook(Request $request): bool { return true; }}
