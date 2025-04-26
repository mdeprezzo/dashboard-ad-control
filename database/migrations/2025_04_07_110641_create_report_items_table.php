<?php

use App\Models\Report;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('report_items', function (Blueprint $table) {
            $table->id();
            $table->string('item_id');
            $table->string('product_detailed_category_model');
            $table->longText('listing_url');        
            $table->foreignId('seller_id')->constrained()->onDelete('cascade');
            $table->string('price');
            $table->decimal('price_eur');
            $table->decimal('price_converted');
            $table->decimal('revenues_eur');
            $table->decimal('revenues_converted');
            $table->string('fiscal_year');            
            $table->string('retrieval_method'); 
            $table->string('platform'); 
            $table->string('platform_online_environment'); 
            $table->string('platform_country'); 
            $table->string('platform_market');
            $table->string('platform_type');
            $table->unsignedInteger('items_sold')->default(0);
            $table->foreignIdFor(Report::class)->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('report_items');
    }
};
