<?php
namespace App\Services;
class EmailTrackingLinkService {
    public function rewriteLinks(string $html, string $token): string {
        return preg_replace_callback('/href=["\']([^"\']+)["\']/i', function ($m) use ($token) {
            $url = $m[1];
            if (str_contains($url, '/t/email/') || str_contains($url, '/unsubscribe/')) return $m[0];
            return 'href="'.url('/t/email/click/'.$token).'?url='.urlencode($url).'"';
        }, $html) ?? $html;
    }
    public function isSafeRedirect(string $url): bool { $scheme=parse_url($url,PHP_URL_SCHEME); return in_array(strtolower((string)$scheme),['http','https'],true); }
}
