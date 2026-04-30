<?php
namespace App\Console\Commands;
use App\Jobs\SendWhatsAppCampaignJob; use App\Models\WhatsAppCampaign; use Illuminate\Console\Command;
class DispatchScheduledWhatsAppCampaignsCommand extends Command { protected $signature='whatsapp:dispatch-scheduled'; protected $description='Dispatch scheduled whatsapp campaigns'; public function handle(): int { WhatsAppCampaign::where('status','scheduled')->where('scheduled_at','<=',now())->each(fn($c)=>SendWhatsAppCampaignJob::dispatch($c->id)); return self::SUCCESS; }}
