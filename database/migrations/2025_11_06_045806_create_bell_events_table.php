<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bell_events', function (Blueprint $table) {
            $table->id();
            $table->string('label');                     // event name, e.g. "Start School"
            $table->time('time');                        // HH:MM bell time
            $table->string('day');                             // day of the week
            $table->string('audio_path')->nullable();    // sound file path
            $table->boolean('enabled')->default(true);   // active/inactive
            $table->unsignedTinyInteger('day_of_week')->nullable(); // 1–7 (Mon–Sun)
            $table->date('date_override')->nullable();   // for azan or special dates
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bell_events');
    }
};
