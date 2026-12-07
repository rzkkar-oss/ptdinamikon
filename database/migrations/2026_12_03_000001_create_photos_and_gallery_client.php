<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Foto tambahan untuk slider (galeri dan artikel). Foto utama tetap di kolom image_path.
        Schema::create('photos', function (Blueprint $table) {
            $table->id();
            $table->string('photoable_type', 30);
            $table->unsignedBigInteger('photoable_id');
            $table->string('path');
            $table->unsignedSmallInteger('position')->default(0);
            $table->timestamps();
            $table->index(['photoable_type', 'photoable_id']);
        });

        Schema::table('gallery_items', function (Blueprint $table) {
            $table->string('client_name', 150)->nullable()->after('caption');
        });
    }

    public function down(): void
    {
        Schema::table('gallery_items', function (Blueprint $table) {
            $table->dropColumn('client_name');
        });
        Schema::dropIfExists('photos');
    }
};
