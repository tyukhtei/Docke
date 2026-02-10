<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('zones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('office_id')->constrained('offices')->onDelete('cascade');
            $table->string('name')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('priority')->default(0)->comment('Приоритет зоны (больше = выше приоритет)');
            $table->timestamps();
            $table->softDeletes();
        });

        DB::statement('ALTER TABLE zones ADD COLUMN geometry geometry(POLYGON, 4326);');
        DB::statement('CREATE INDEX zones_geometry_idx ON zones USING GIST (geometry);');
    }

    public function down(): void
    {
        Schema::dropIfExists('zones');
    }
};

