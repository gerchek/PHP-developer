<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            $table->string('ip', 45);
            $table->string('city')->nullable();
            $table->string('country', 100)->nullable();
            $table->string('device_type', 20)->default('unknown');
            $table->string('browser', 50)->nullable();
            $table->string('os', 50)->nullable();
            $table->text('user_agent')->nullable();
            $table->text('page_url')->nullable();
            $table->text('referrer')->nullable();
            $table->timestamp('visited_at');
            $table->timestamps();

            $table->index('visited_at');
            $table->index('ip');
            $table->index('city');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visits');
    }
};
