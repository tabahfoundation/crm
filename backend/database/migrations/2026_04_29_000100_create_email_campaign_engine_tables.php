<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('contacts', function (Blueprint $table): void {
            $table->boolean('do_not_contact')->default(false);
            $table->string('whatsapp_number')->nullable()->change();
        });

        Schema::create('email_templates', function (Blueprint $table): void {
            $table->id(); $table->string('name'); $table->string('subject'); $table->longText('html_body');
            $table->text('text_body')->nullable(); $table->json('builder_schema')->nullable(); $table->json('variables')->nullable();
            $table->enum('status',['active','inactive'])->default('active');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes(); $table->timestamps();
        });

        Schema::create('sender_identities', function (Blueprint $table): void {
            $table->id(); $table->string('sender_name'); $table->string('sender_email'); $table->string('domain')->nullable();
            $table->string('provider')->default('smtp'); $table->enum('status',['active','inactive','needs_verification'])->default('needs_verification');
            $table->boolean('is_default')->default(false);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes(); $table->timestamps();
        });

        Schema::create('campaigns', function (Blueprint $table): void {
            $table->id(); $table->string('name'); $table->string('type')->default('email'); $table->string('subject');
            $table->foreignId('email_template_id')->nullable()->constrained('email_templates')->nullOnDelete();
            $table->foreignId('sender_identity_id')->nullable()->constrained('sender_identities')->nullOnDelete();
            $table->enum('recipient_source_type',['all_contacts','list','segment','manual_selection']);
            $table->unsignedBigInteger('recipient_source_id')->nullable();
            $table->enum('status',['draft','scheduled','sending','sent','partially_failed','failed','cancelled'])->default('draft');
            $table->timestamp('scheduled_at')->nullable();
            $table->unsignedInteger('total_recipients')->default(0); $table->unsignedInteger('sent_count')->default(0); $table->unsignedInteger('failed_count')->default(0);
            $table->unsignedInteger('opened_count')->default(0); $table->unsignedInteger('clicked_count')->default(0); $table->unsignedInteger('bounced_count')->default(0); $table->unsignedInteger('unsubscribed_count')->default(0);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('sent_at')->nullable(); $table->text('notes')->nullable(); $table->softDeletes(); $table->timestamps();
            $table->index(['status','scheduled_at']);
        });

        Schema::create('campaign_recipients', function (Blueprint $table): void {
            $table->id(); $table->foreignId('campaign_id')->constrained()->cascadeOnDelete();
            $table->foreignId('contact_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('contact_email_id')->nullable()->constrained('contact_emails')->nullOnDelete();
            $table->string('email'); $table->string('name')->nullable();
            $table->enum('status',['pending','queued','sent','failed','skipped','unsubscribed','invalid'])->default('pending');
            $table->string('skip_reason')->nullable(); $table->unsignedInteger('send_attempts')->default(0); $table->text('last_error')->nullable();
            $table->timestamp('queued_at')->nullable(); $table->timestamp('sent_at')->nullable(); $table->timestamp('failed_at')->nullable();
            $table->string('tracking_token')->nullable()->unique(); $table->string('unsubscribe_token')->nullable()->unique();
            $table->json('metadata')->nullable(); $table->timestamps();
            $table->unique(['campaign_id','email']);
        });

        Schema::create('email_send_logs', function (Blueprint $table): void {
            $table->id(); $table->foreignId('campaign_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('campaign_recipient_id')->nullable()->constrained('campaign_recipients')->nullOnDelete();
            $table->foreignId('contact_id')->nullable()->constrained()->nullOnDelete();
            $table->string('email'); $table->string('subject'); $table->string('provider')->nullable();
            $table->enum('status',['queued','sent','failed','skipped']); $table->text('error_message')->nullable();
            $table->foreignId('sent_by')->nullable()->constrained('users')->nullOnDelete(); $table->timestamp('sent_at')->nullable(); $table->json('metadata')->nullable(); $table->timestamps();
        });

        Schema::create('email_suppression_list', function (Blueprint $table): void {
            $table->id(); $table->string('email')->unique();
            $table->enum('reason',['unsubscribed','hard_bounce','complaint','do_not_contact','manual']);
            $table->string('source')->nullable(); $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable(); $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('email_suppression_list'); Schema::dropIfExists('email_send_logs'); Schema::dropIfExists('campaign_recipients');
        Schema::dropIfExists('campaigns'); Schema::dropIfExists('sender_identities'); Schema::dropIfExists('email_templates');
        Schema::table('contacts', function (Blueprint $table): void { $table->dropColumn('do_not_contact'); });
    }
};
