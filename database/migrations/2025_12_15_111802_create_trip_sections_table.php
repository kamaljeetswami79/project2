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
        Schema::create('trip_sections', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('trip_id')->nullable();
            $table->string('remember_name')->nullable();
            $table->string('key')->nullable();
            $table->longtext('content')->nullable();
            $table->integer('position')->nullable();
            $table->boolean('status')->default(1);
            $table->timestamps();

            $table->foreign('trip_id')
                  ->references('id')->on('trips')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trip_sections');
    }
};
