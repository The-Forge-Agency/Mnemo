<?php

use App\Enums\MemorySource;
use App\Enums\MemoryType;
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
        Schema::create('memories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('type')->default(MemoryType::Fact->value)->index();
            // Encrypted at rest (Laravel `encrypted` cast) — hence text, not varchar
            $table->text('title');
            $table->text('content');
            $table->json('tags')->nullable();
            $table->string('source')->default(MemorySource::Ai->value);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('memories');
    }
};
