<?php
namespace App\Services;
use App\Models\ActivityLog; use App\Models\Campaign; use App\Models\Contact; use App\Models\ContactList; use App\Models\EmailTemplate; use App\Models\Segment; use App\Models\WhatsAppCampaign;
class GlobalSearchService {
public function search(string $q, array $types, $user): array { $q=trim($q); if($q==='') return []; $out=[];
if(in_array('contacts',$types,true)) foreach(Contact::where('full_name','like',"%$q%") ->limit(10)->get() as $c){$out[]=['type'=>'contact','id'=>$c->id,'title'=>$c->full_name,'subtitle'=>$c->whatsapp_number,'url'=>'/contacts/'.$c->id,'meta'=>[]];}
if(in_array('campaigns',$types,true) && $user->hasPermission('campaigns.view')) foreach(Campaign::where('name','like',"%$q%")->limit(10)->get() as $c){$out[]=['type'=>'campaign','id'=>$c->id,'title'=>$c->name,'subtitle'=>$c->status,'url'=>'/campaigns/'.$c->id,'meta'=>[]];}
if(in_array('templates',$types,true)) foreach(EmailTemplate::where('name','like',"%$q%")->limit(10)->get() as $t){$out[]=['type'=>'template','id'=>$t->id,'title'=>$t->name,'subtitle'=>$t->subject,'url'=>'/email-templates/'.$t->id,'meta'=>[]];}
if(in_array('lists',$types,true)) foreach(ContactList::where('name','like',"%$q%")->limit(10)->get() as $l){$out[]=['type'=>'list','id'=>$l->id,'title'=>$l->name,'subtitle'=>$l->description,'url'=>'/lists/'.$l->id,'meta'=>[]];}
if(in_array('segments',$types,true)) foreach(Segment::where('name','like',"%$q%")->limit(10)->get() as $s){$out[]=['type'=>'segment','id'=>$s->id,'title'=>$s->name,'subtitle'=>$s->description,'url'=>'/segments/'.$s->id,'meta'=>[]];}
if(in_array('whatsapp',$types,true) && ($user->hasPermission('whatsapp.campaigns.view') || $user->hasPermission('whatsapp.campaigns.report'))) foreach(WhatsAppCampaign::where('name','like',"%$q%")->limit(10)->get() as $w){$out[]=['type'=>'whatsapp_campaign','id'=>$w->id,'title'=>$w->name,'subtitle'=>$w->status,'url'=>'/whatsapp/campaigns/'.$w->id,'meta'=>[]];}
if(in_array('activity_logs',$types,true) && $user->hasPermission('activity_logs.view')) foreach(ActivityLog::where('action','like',"%$q%")->limit(10)->get() as $a){$out[]=['type'=>'activity_log','id'=>$a->id,'title'=>$a->action,'subtitle'=>$a->entity_type,'url'=>'/activity-logs/'.$a->id,'meta'=>[]];}
return $out; }
}
