<?php
namespace App\Services\WhatsApp;
use App\Models\WhatsAppTemplate; use Illuminate\Http\Request;
interface WhatsAppProviderInterface { public function sendTemplateMessage(string $to, WhatsAppTemplate $template, array $variables=[], array $metadata=[]): WhatsAppSendResult; public function parseWebhook(array $payload): array; public function verifyWebhook(Request $request): bool; }
