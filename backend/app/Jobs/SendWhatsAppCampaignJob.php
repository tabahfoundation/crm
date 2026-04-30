<?php
namespace App\Jobs;
use App\Models\WhatsAppCampaign; use App\Services\ActivityLogService; use Illuminate\Contracts\Queue\ShouldQueue; use Illuminate\Foundation\Queue\Queueable;
class SendWhatsAppCampaignJob implements ShouldQueue { use Queueable; public function __construct(public int $campaignId){} public function handle(ActivityLogService $logs): void { $c=WhatsAppCampaign::findOrFail($this->campaignId); if(in_array($c->status,['sent','failed','cancelled'],true)) return; $c->update(['status'=>'sending']); $logs->log('whatsapp_campaign.send_started',$c,null,$c->toArray()); $c->recipients()->where('status','pending')->each(function($r){ SendWhatsAppCampaignRecipientJob::dispatch($r->id); $r->update(['status'=>'queued','queued_at'=>now()]); }); }}
