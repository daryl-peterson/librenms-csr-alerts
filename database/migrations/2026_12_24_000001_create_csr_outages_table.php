<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('csr_outages', function (Blueprint $table) {
            $table->id();
            $table->string('area');
            $table->string('severity', 24);
            $table->text('message');
            $table->dateTime('starts_at');
            $table->dateTime('estimated_end')->nullable();
            $table->dateTime('resolved_at')->nullable()->index();
            $table->string('updated_by');
            $table->unsignedInteger('revision')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('csr_outages');
    }
};
