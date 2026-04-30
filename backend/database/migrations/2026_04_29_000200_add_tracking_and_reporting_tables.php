<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration {
public function up(): void {
Schema::table('campaign_recipients', function (Blueprint $table): void {
$table->timestamp('opened_at')->nullable(); $table->unsignedInteger('open_count')->default(0);
$table->timestamp('clicked_at')->nullable(); $table->unsignedInteger('click_count')->default(0);
$table->timestamp('unsubscribed_at')->nullable(); $table->timestamp('bounced_at')->nullable(); $table->timestamp('complained_at')->nullable();
$table->string('provider_message_id')->nullable();
});
Schema::create('email_tracking_events', function (Blueprint $table): void {
$table->id(); $table->foreignId('campaign_id')->nullable()->constrained()->nullOnDelete(); $table->foreignId('campaign_recipient_id')->nullable()->constrained('campaign_recipients')->nullOnDelete(); $table->foreignId('contact_id')->nullable()->constrained()->nullOnDelete();
$table->enum('event_type',['opened','clicked','delivered','bounced','complained','unsubscribed']); $table->text('url')->nullable(); $table->string('ip_hash',64)->nullable(); $table->text('user_agent')->nullable(); $table->json('metadata')->nullable(); $table->timestamp('occurred_at'); $table->timestamps();
});
Schema::create('email_clicks', function (Blueprint $table): void {
$table->id(); $table->foreignId('campaign_id')->constrained()->cascadeOnDelete(); $table->foreignId('campaign_recipient_id')->constrained('campaign_recipients')->cascadeOnDelete(); $table->foreignId('contact_id')->nullable()->constrained()->nullOnDelete();
$table->text('original_url'); $table->text('normalized_url')->nullable(); $table->unsignedInteger('click_count')->default(1); $table->timestamp('first_clicked_at')->nullable(); $table->timestamp('last_clicked_at')->nullable(); $table->string('ip_hash',64)->nullable(); $table->text('user_agent')->nullable(); $table->timestamps();
});
Schema::create('unsubscribes', function (Blueprint $table): void {
$table->id(); $table->foreignId('campaign_id')->nullable()->constrained()->nullOnDelete(); $table->foreignId('campaign_recipient_id')->nullable()->constrained('campaign_recipients')->nullOnDelete(); $table->foreignId('contact_id')->nullable()->constrained()->nullOnDelete();
$table->string('email'); $table->string('token')->unique(); $table->string('reason')->nullable(); $table->enum('source',['email_link','manual','provider_webhook'])->default('email_link'); $table->timestamp('unsubscribed_at'); $table->json('metadata')->nullable(); $table->timestamps();
});
Schema::create('provider_webhook_events', function (Blueprint $table): void {
$table->id(); $table->string('provider'); $table->string('event_type'); $table->string('external_message_id')->nullable(); $table->foreignId('campaign_id')->nullable()->constrained()->nullOnDelete(); $table->foreignId('campaign_recipient_id')->nullable()->constrained('campaign_recipients')->nullOnDelete(); $table->string('email')->nullable(); $table->json('payload'); $table->timestamp('processed_at')->nullable(); $table->timestamps();
});
}
public function down(): void { Schema::dropIfExists('provider_webhook_events'); Schema::dropIfExists('unsubscribes'); Schema::dropIfExists('email_clicks'); Schema::dropIfExists('email_tracking_events'); }
};
