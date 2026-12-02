<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('serve_shifts', function (Blueprint $table) {
            $table->id();
            $table->string('volunteer');
            $table->date('serves_on')->nullable();
            $table->string('ministry');
            $table->boolean('confirmed')->default(false);
            $table->string('slot');
            $table->string('backup');
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('serve_shifts');
    }
};
