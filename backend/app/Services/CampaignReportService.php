<?php
namespace App\Services;
use App\Models\Campaign; use App\Models\EmailClick; use App\Models\EmailTrackingEvent;
class CampaignReportService {
    public function build(Campaign $campaign): array {
        $total=$campaign->recipients()->count(); $openedUnique=$campaign->recipients()->whereNotNull('opened_at')->count(); $clickedUnique=$campaign->recipients()->whereNotNull('clicked_at')->count();
        return ['campaign'=>$campaign,'total_recipients'=>$total,'sent_count'=>$campaign->sent_count,'failed_count'=>$campaign->failed_count,'skipped_count'=>$campaign->recipients()->where('status','skipped')->count(),'opened_count'=>$campaign->opened_count,'unique_open_rate'=>$total?round($openedUnique/$total*100,2):0,'total_opens'=>$campaign->recipients()->sum('open_count'),'clicked_count'=>$campaign->clicked_count,'unique_click_rate'=>$total?round($clickedUnique/$total*100,2):0,'total_clicks'=>$campaign->recipients()->sum('click_count'),'bounced_count'=>$campaign->bounced_count,'unsubscribed_count'=>$campaign->unsubscribed_count,'recipient_breakdown'=>$campaign->recipients()->selectRaw('status,count(*) total')->groupBy('status')->get(),'top_clicked_links'=>EmailClick::where('campaign_id',$campaign->id)->selectRaw('normalized_url,sum(click_count) clicks')->groupBy('normalized_url')->orderByDesc('clicks')->limit(10)->get(),'failures'=>$campaign->recipients()->where('status','failed')->select('email','last_error')->get(),'timeline'=>EmailTrackingEvent::where('campaign_id',$campaign->id)->orderByDesc('occurred_at')->limit(200)->get()];
    }
}
