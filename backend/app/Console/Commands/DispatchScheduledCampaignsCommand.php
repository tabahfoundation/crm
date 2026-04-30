<?php
namespace App\Console\Commands;
use App\Jobs\SendCampaignJob; use App\Models\Campaign; use App\Services\ActivityLogService; use Illuminate\Console\Command;
class DispatchScheduledCampaignsCommand extends Command { protected $signature='campaigns:dispatch-scheduled'; protected $description='Dispatch scheduled campaigns';
public function handle(ActivityLogService $logs): int { $due=Campaign::where('status','scheduled')->where('scheduled_at','<=',now())->get(); foreach($due as $campaign){ SendCampaignJob::dispatch($campaign->id); $logs->log('campaign.scheduled',$campaign,null,['dispatched_at'=>now()->toISOString()]); } $this->info('Dispatched '.$due->count().' campaigns'); return self::SUCCESS; }}
