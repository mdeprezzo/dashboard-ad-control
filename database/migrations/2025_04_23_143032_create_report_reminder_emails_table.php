<?php

use App\Models\Report;
use App\Models\ReminderEmailTemplate;
use App\Models\ReportItem;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('report_reminder_emails', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(ReportItem::class)->constrained()->onDelete('cascade');
            $table->foreignIdFor(ReminderEmailTemplate::class)->constrained()->onDelete('cascade');
            $table->string('status');
            $table->longText('body');
            $table->timestamp('expired_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('report_reminder_emails');
    }
};
