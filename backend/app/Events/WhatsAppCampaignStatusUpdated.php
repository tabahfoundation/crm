<?php
namespace App\Events;
use Illuminate\Broadcasting\PrivateChannel; use Illuminate\Contracts\Broadcasting\ShouldBroadcast; use Illuminate\Foundation\Events\Dispatchable; use Illuminate\Queue\SerializesModels;
class WhatsAppCampaignStatusUpdated implements ShouldBroadcast {
    use Dispatchable, SerializesModels;
    public function __construct(public array $payload = [], public ?int $userId = null, public ?int $campaignId = null) {}
    public function broadcastOn(): array {
        if ('WhatsAppCampaignStatusUpdated' === 'NotificationCreated' && $this->userId) return [new PrivateChannel('private-user.'.$this->userId)];
        if (str_contains('WhatsAppCampaignStatusUpdated','WhatsAppCampaign')) return [new PrivateChannel('private-whatsapp-campaign.'.($this->campaignId ?? 0))];
        if (str_contains('WhatsAppCampaignStatusUpdated','Campaign')) return [new PrivateChannel('private-campaign.'.($this->campaignId ?? 0))];
        return [new PrivateChannel('private-crm')];
    }
    public function broadcastWith(): array {
        $deny = ['before_snapshot','after_snapshot','api_key','access_token','token','provider_secret'];
        return array_filter($this->payload, fn($v,$k)=>!in_array((string)$k,$deny,true), ARRAY_FILTER_USE_BOTH);
    }
}
