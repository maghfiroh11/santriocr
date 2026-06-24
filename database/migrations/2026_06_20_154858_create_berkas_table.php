<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('berkas', function (Blueprint $table) {

        $table->id();

        $table->foreignId('santri_id')
              ->constrained('santris')
              ->onDelete('cascade');

        $table->string('nama_file');

        $table->string('file_path');

        $table->longText('ground_truth')->nullable();

        $table->longText('ocr_result')->nullable();

        $table->decimal('cer', 8, 4)->nullable();

        $table->decimal('accuracy', 8, 2)->nullable();

        $table->timestamps();
    });
}
};
