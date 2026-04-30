<?php
namespace App\Services;
use App\Jobs\SendWhatsAppCampaignJob; use App\Models\WhatsAppCampaign; use Illuminate\Validation\ValidationException;
class WhatsAppCampaignService { public function schedule(WhatsAppCampaign $c,string $at): WhatsAppCampaign { if(in_array($c->status,['sent','cancelled'],true)) throw ValidationException::withMessages(['status'=>'invalid']); $c->update(['status'=>'scheduled','scheduled_at'=>$at]); return $c->fresh(); }
public function sendNow(WhatsAppCampaign $c): void { if(in_array($c->status,['sent','cancelled'],true)) throw ValidationException::withMessages(['status'=>'invalid']); if($c->recipients()->where('status','pending')->count()===0) throw ValidationException::withMessages(['recipients'=>'none']); SendWhatsAppCampaignJob::dispatch($c->id); }
public function cancel(WhatsAppCampaign $c): WhatsAppCampaign { $c->update(['status'=>'cancelled']); return $c->fresh(); }}
