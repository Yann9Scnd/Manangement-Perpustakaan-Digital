<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration - membuat tabel books
     */
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();                           // Primary key auto increment
            $table->string('title');                // Judul buku
            $table->string('author');               // Nama pengarang
            $table->string('publisher');            // Penerbit
            $table->integer('year');                // Tahun terbit
            $table->string('category');             // Kategori buku
            $table->text('description');            // Deskripsi buku
            $table->string('cover')->nullable();    // Path gambar cover (boleh kosong)
            $table->timestamps();                   // created_at dan updated_at
        });
    }

    /**
     * Batalkan migration - hapus tabel books
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
