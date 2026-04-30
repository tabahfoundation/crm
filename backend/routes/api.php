<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EmailTrackingController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\SearchController;
use App\Http\Controllers\Api\WhatsAppCampaignController;
use App\Http\Controllers\Api\WhatsAppProviderController;
use App\Http\Controllers\Api\WhatsAppTemplateController;
use App\Http\Controllers\Api\WhatsAppWebhookController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::get('/t/email/open/{token}.png', [EmailTrackingController::class, 'openPixel']);
Route::get('/t/email/click/{token}', [EmailTrackingController::class, 'click']);
Route::get('/unsubscribe/{token}', [EmailTrackingController::class, 'unsubscribeView']);
Route::post('/unsubscribe/{token}', [EmailTrackingController::class, 'unsubscribe']);
Route::post('/webhooks/email-provider/{provider}', [EmailTrackingController::class, 'webhook']);

Route::get('/webhooks/whatsapp/{provider}', [WhatsAppWebhookController::class, 'verify']);
Route::post('/webhooks/whatsapp/{provider}', [WhatsAppWebhookController::class, 'receive']);

Route::middleware('auth:sanctum')->group(function (): void {
    Route::get('/whatsapp/providers', [WhatsAppProviderController::class, 'index'])->middleware('permission:whatsapp.providers.view');
    Route::post('/whatsapp/providers', [WhatsAppProviderController::class, 'store'])->middleware('permission:whatsapp.providers.create');
    Route::get('/whatsapp/providers/{provider}', [WhatsAppProviderController::class, 'show'])->middleware('permission:whatsapp.providers.view');
    Route::put('/whatsapp/providers/{provider}', [WhatsAppProviderController::class, 'update'])->middleware('permission:whatsapp.providers.update');
    Route::delete('/whatsapp/providers/{provider}', [WhatsAppProviderController::class, 'destroy'])->middleware('permission:whatsapp.providers.delete');
    Route::post('/whatsapp/providers/{id}/restore', [WhatsAppProviderController::class, 'restore'])->middleware('permission:whatsapp.providers.update');
    Route::post('/whatsapp/providers/{provider}/set-default', [WhatsAppProviderController::class, 'setDefault'])->middleware('permission:whatsapp.providers.update');

    Route::get('/whatsapp/templates', [WhatsAppTemplateController::class, 'index'])->middleware('permission:whatsapp.templates.view');
    Route::post('/whatsapp/templates', [WhatsAppTemplateController::class, 'store'])->middleware('permission:whatsapp.templates.create');
    Route::get('/whatsapp/templates/{template}', [WhatsAppTemplateController::class, 'show'])->middleware('permission:whatsapp.templates.view');
    Route::put('/whatsapp/templates/{template}', [WhatsAppTemplateController::class, 'update'])->middleware('permission:whatsapp.templates.update');
    Route::delete('/whatsapp/templates/{template}', [WhatsAppTemplateController::class, 'destroy'])->middleware('permission:whatsapp.templates.delete');
    Route::post('/whatsapp/templates/{id}/restore', [WhatsAppTemplateController::class, 'restore'])->middleware('permission:whatsapp.templates.update');

    Route::get('/whatsapp/campaigns', [WhatsAppCampaignController::class, 'index'])->middleware('permission:whatsapp.campaigns.view');
    Route::post('/whatsapp/campaigns', [WhatsAppCampaignController::class, 'store'])->middleware('permission:whatsapp.campaigns.create');
    Route::get('/whatsapp/campaigns/{campaign}', [WhatsAppCampaignController::class, 'show'])->middleware('permission:whatsapp.campaigns.view');
    Route::put('/whatsapp/campaigns/{campaign}', [WhatsAppCampaignController::class, 'update'])->middleware('permission:whatsapp.campaigns.update');
    Route::delete('/whatsapp/campaigns/{campaign}', [WhatsAppCampaignController::class, 'destroy'])->middleware('permission:whatsapp.campaigns.delete');
    Route::post('/whatsapp/campaigns/{id}/restore', [WhatsAppCampaignController::class, 'restore'])->middleware('permission:whatsapp.campaigns.update');
    Route::post('/whatsapp/campaigns/{campaign}/resolve-recipients', [WhatsAppCampaignController::class, 'resolveRecipients'])->middleware('permission:whatsapp.campaigns.update');
    Route::post('/whatsapp/campaigns/{campaign}/schedule', [WhatsAppCampaignController::class, 'schedule'])->middleware('permission:whatsapp.campaigns.schedule');
    Route::post('/whatsapp/campaigns/{campaign}/send-now', [WhatsAppCampaignController::class, 'sendNow'])->middleware('permission:whatsapp.campaigns.send');
    Route::post('/whatsapp/campaigns/{campaign}/cancel', [WhatsAppCampaignController::class, 'cancel'])->middleware('permission:whatsapp.campaigns.update');
    Route::get('/whatsapp/campaigns/{campaign}/recipients', [WhatsAppCampaignController::class, 'recipients'])->middleware('permission:whatsapp.campaigns.report');
    Route::get('/whatsapp/campaigns/{campaign}/report', [WhatsAppCampaignController::class, 'report'])->middleware('permission:whatsapp.campaigns.report');

    Route::get('/notifications', [NotificationController::class, 'index'])->middleware('permission:notifications.view');
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount'])->middleware('permission:notifications.view');
    Route::post('/notifications/{id}/mark-read', [NotificationController::class, 'markRead'])->middleware('permission:notifications.update');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->middleware('permission:notifications.update');
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->middleware('permission:notifications.update');

    Route::get('/search', [SearchController::class, 'index'])->middleware('permission:search.view');
});
