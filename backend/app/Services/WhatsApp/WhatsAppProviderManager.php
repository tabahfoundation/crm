<?php
namespace App\Services\WhatsApp;
use App\Models\WhatsAppProvider;
class WhatsAppProviderManager {
public function driver(?WhatsAppProvider $provider=null): WhatsAppProviderInterface { $type=$provider?->provider_type ?? env('WHATSAPP_PROVIDER','meta_cloud'); return match($type){'twilio'=>app(TwilioWhatsAppProvider::class),'dialog360'=>app(Dialog360WhatsAppProvider::class),default=>app(MetaCloudWhatsAppProvider::class)}; }
}
