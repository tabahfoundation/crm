<?php
namespace App\Services;
use App\Models\Campaign; use App\Models\CampaignRecipient; use App\Models\Contact; use App\Models\EmailSuppression; use Illuminate\Support\Str;
class CampaignRecipientResolver {
    public function resolve(Campaign $campaign, array $manualEmails = []): int {
        $contacts = match($campaign->recipient_source_type){
            'all_contacts' => Contact::query()->whereNull('deleted_at')->with('emails','phones')->get(),
            'list' => Contact::query()->whereHas('lists',fn($q)=>$q->where('lists.id',$campaign->recipient_source_id))->with('emails','phones')->get(),
            'segment' => Contact::query()->whereHas('segments',fn($q)=>$q->where('segments.id',$campaign->recipient_source_id))->with('emails','phones')->get(),
            default => collect(),
        };
        $suppressed = EmailSuppression::pluck('email')->map(fn($e)=>strtolower($e))->all();
        $seen=[]; $count=0;
        CampaignRecipient::where('campaign_id',$campaign->id)->delete();
        foreach($contacts as $contact){ $emailRec=$contact->emails->sortByDesc('is_primary')->first(); $email=strtolower((string)($emailRec->email ?? '')); $status='pending'; $reason=null;
            if(!$email || !filter_var($email,FILTER_VALIDATE_EMAIL)){$status='invalid';$reason='invalid_format';}
            if($contact->do_not_contact){$status='unsubscribed';$reason='do_not_contact';}
            if(in_array($email,$suppressed,true)){$status='unsubscribed';$reason='suppressed';}
            if(isset($seen[$email])){$status='skipped';$reason='duplicate';}
            $seen[$email]=true;
            CampaignRecipient::create(['campaign_id'=>$campaign->id,'contact_id'=>$contact->id,'contact_email_id'=>$emailRec?->id,'email'=>$email,'name'=>$contact->full_name,'status'=>$status,'skip_reason'=>$reason,'tracking_token'=>Str::uuid()->toString(),'unsubscribe_token'=>Str::uuid()->toString()]);
            if($status==='pending') $count++;
        }
        foreach($manualEmails as $email){$email=strtolower(trim($email)); if(!$email||isset($seen[$email])) continue; $status=filter_var($email,FILTER_VALIDATE_EMAIL)?'pending':'invalid'; CampaignRecipient::create(['campaign_id'=>$campaign->id,'email'=>$email,'status'=>$status,'tracking_token'=>Str::uuid()->toString(),'unsubscribe_token'=>Str::uuid()->toString()]); if($status==='pending')$count++; $seen[$email]=true;}
        $campaign->update(['total_recipients'=>$count]);
        return $count;
    }
}
