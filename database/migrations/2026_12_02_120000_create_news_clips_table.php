<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('news_clips', function (Blueprint $table) {
            $table->id();
            $table->string('headline');
            $table->string('source_name');
            $table->string('region_name');
            $table->date('filed_on')->nullable();
            $table->boolean('scholar_note')->default(false);
            $table->string('topic');
            $table->text('clip')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('news_clips');
    }
};
