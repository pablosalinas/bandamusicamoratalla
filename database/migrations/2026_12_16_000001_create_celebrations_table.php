<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('celebrations')) {
            Schema::create('celebrations', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->boolean('is_active')->default(false);
                $table->dateTime('start_date')->nullable();
                $table->dateTime('end_date')->nullable();
                $table->date('event_date')->nullable();
                $table->string('recurrence', 50)->default('none');
                $table->integer('easter_offset')->nullable();
                $table->integer('days_before')->nullable();
                $table->integer('days_after')->nullable();
                $table->integer('display_duration')->nullable();
                $table->integer('effect_duration')->nullable();
                $table->longText('html_content')->nullable();
                $table->longText('css_content')->nullable();
                $table->longText('js_content')->nullable();
                $table->softDeletes();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        // Migración aditiva: no se elimina la tabla para evitar pérdida accidental de datos.
    }
};
