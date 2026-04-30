<?php
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('private-user.{userId}', fn($user, $userId) => (int)$user->id === (int)$userId);
Broadcast::channel('private-admin', fn($user) => $user->roles()->whereIn('name',['Admin','Super Admin'])->exists());
Broadcast::channel('private-crm', fn($user) => $user->roles()->whereIn('name',['Admin','Super Admin'])->exists());
Broadcast::channel('private-campaign.{campaignId}', fn($user, $campaignId) => $user->hasPermission('campaigns.view') || $user->hasPermission('campaigns.report'));
Broadcast::channel('private-whatsapp-campaign.{campaignId}', fn($user, $campaignId) => $user->hasPermission('whatsapp.campaigns.view') || $user->hasPermission('whatsapp.campaigns.report'));
