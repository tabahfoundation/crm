<?php
namespace App\Jobs;
use App\Models\Campaign; use App\Services\ActivityLogService; use Illuminate\Contracts\Queue\ShouldQueue; use Illuminate\Foundation\Queue\Queueable;
class SendCampaignJob implements ShouldQueue { use Queueable; public function __construct(public int $campaignId){}
public function handle(ActivityLogService $logs): void { $campaign=Campaign::findOrFail($this->campaignId); $campaign->update(['status'=>'sending']); $logs->log('campaign.send_started',$campaign,null,$campaign->toArray()); $campaign->recipients()->where('status','pending')->chunkById(100,function($recipients){foreach($recipients as $r){SendCampaignRecipientJob::dispatch($r->id); $r->update(['status'=>'queued','queued_at'=>now()]);}}); }
}
