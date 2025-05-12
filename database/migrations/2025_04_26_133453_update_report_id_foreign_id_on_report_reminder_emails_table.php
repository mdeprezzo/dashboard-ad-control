<?php

use App\Models\Report;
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
        /*
        Schema::table('report_reminder_emails', function (Blueprint $table) {
            $table->dropForeign(['report_id']);
        });
        */

        Schema::table('report_reminder_emails', function (Blueprint $table) {
            $table->foreignIdFor(ReportItem::class)->after('id')->constrained()->onDelete('cascade');
        });        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('report_reminder_emails', function (Blueprint $table) {
            $table->dropForeign(['report_item_id']);
        });

        /*
        Schema::table('report_reminder_emails', function (Blueprint $table) {
            $table->foreignIdFor(Report::class)->after('id')->constrained()->onDelete('cascade');
        });
        */ 
    }
};
