<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $table = 'blog';

    protected $fillable = ['titulo', 'contenido', 'autor', 'fecha_publicacion', 'cover', 'cover_description'];
}
