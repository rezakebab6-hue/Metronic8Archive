<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('archives', function (Blueprint $table) {
            $table->id();

            // Informasi utama arsip
            $table->string('title');                                        // Judul arsip
            $table->text('description')->nullable();                        // Deskripsi / isi ringkas
            $table->enum('type', ['document', 'letter_in', 'letter_out', 'image', 'other'])
                  ->default('document');                                    // Jenis arsip
            $table->enum('letter_type', ['masuk', 'keluar'])->nullable();  // Khusus surat

            // Informasi file
            $table->string('file_path')->nullable();                        // Path file di storage
            $table->string('file_name')->nullable();                        // Nama file asli
            $table->string('file_type')->nullable();                        // MIME type, misal application/pdf
            $table->unsignedBigInteger('file_size')->nullable();            // Ukuran file dalam bytes

            // Metadata arsip
            $table->string('reference_number')->nullable()->unique();       // Nomor referensi/surat
            $table->date('document_date')->nullable();                      // Tanggal dokumen/surat
            $table->string('sender')->nullable();                           // Pengirim (untuk surat masuk)
            $table->string('recipient')->nullable();                        // Penerima (untuk surat keluar)
            $table->string('tags')->nullable();                             // Tag CSV, misal "penting,rahasia"

            // Relasi
            $table->foreignId('category_id')
                  ->nullable()
                  ->constrained('archive_categories')
                  ->nullOnDelete();                                          // Jika kategori dihapus, set null
            $table->foreignId('uploaded_by')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // Akses kontrol
            $table->enum('visibility', ['public', 'admin_only'])->default('public'); // Hak akses

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('archives');
    }
};
