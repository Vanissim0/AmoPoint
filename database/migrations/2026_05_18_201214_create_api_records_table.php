<?php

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
        Schema::create('api_records', function (Blueprint $table) {
            $table->id();
            $table->string('source');
            $table->unsignedBigInteger('external_id')->nullable()->index();
            $table->string('type')->nullable();
            $table->text('setup');
            $table->text('punchline');
            $table->json('payload');
            $table->timestamp('fetched_at')->index();
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('api_records');
    }
};
