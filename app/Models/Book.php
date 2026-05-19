<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Book extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang digunakan model ini
     * Opsional jika nama tabel sesuai konvensi Laravel (books)
     */
    protected $table = 'books';

    /**
     * Field yang boleh diisi secara massal (mass assignment)
     * Wajib didefinisikan untuk keamanan
     */
    protected $fillable = [
        'title',
        'author',
        'publisher',
        'year',
        'category',
        'description',
        'cover',
    ];

    /**
     * Cast tipe data field
     */
    protected $casts = [
        'year' => 'integer',
    ];
}
