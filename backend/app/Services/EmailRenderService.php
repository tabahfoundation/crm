<?php
namespace App\Services;
use App\Models\CampaignRecipient;
class EmailRenderService {
    public function __construct(private EmailTrackingLinkService $links) {}
    public function render(string $subject, string $html, ?string $text, CampaignRecipient $recipient): array {
        $trackingPixel=url('/t/email/open/'.$recipient->tracking_token.'.png');
        $pixelTag='<img src="'.$trackingPixel.'" width="1" height="1" style="display:none" alt="" />';
        $replacements=['{name}'=>$recipient->name ?? '','{email}'=>$recipient->email,'{phone}'=>$recipient->contact?->phones()->first()?->phone ?? '','{whatsapp}'=>$recipient->contact?->whatsapp_number ?? '','{unsubscribe_url}'=>url('/unsubscribe/'.$recipient->unsubscribe_token),'{tracking_pixel}'=>$pixelTag];
        $compiledHtml=strtr($html,$replacements);
        if(!str_contains($compiledHtml,$pixelTag)){$compiledHtml=str_contains($compiledHtml,'</body>')?str_replace('</body>',$pixelTag.'</body>',$compiledHtml):$compiledHtml.$pixelTag;}
        $compiledHtml=$this->links->rewriteLinks($compiledHtml,$recipient->tracking_token);
        return ['subject'=>strtr($subject,$replacements),'html'=>$compiledHtml,'text'=>strtr($text ?? strip_tags($compiledHtml),$replacements)];
    }
}
