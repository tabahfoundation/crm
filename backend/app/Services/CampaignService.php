<?php
namespace App\Services;
use App\Jobs\SendCampaignJob; use App\Models\Campaign; use Illuminate\Validation\ValidationException;
class CampaignService {
    public function schedule(Campaign $campaign, string $scheduledAt): Campaign { if(in_array($campaign->status,['sent','cancelled'],true)) throw ValidationException::withMessages(['status'=>'Cannot schedule this campaign']); $campaign->update(['status'=>'scheduled','scheduled_at'=>$scheduledAt]); return $campaign->fresh(); }
    public function sendNow(Campaign $campaign): void { if(in_array($campaign->status,['sent','cancelled'],true)) throw ValidationException::withMessages(['status'=>'Cannot send this campaign']); if($campaign->recipients()->where('status','pending')->count()===0) throw ValidationException::withMessages(['recipients'=>'No valid recipients']); SendCampaignJob::dispatch($campaign->id); }
    public function cancel(Campaign $campaign): Campaign { $campaign->update(['status'=>'cancelled']); return $campaign->fresh(); }
}
