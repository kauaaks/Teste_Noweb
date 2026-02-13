<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Postagem extends Model
{
    protected $table = 'postagens';

    protected $fillable = [
        'titulo',
        'tag',
        'resumo',
        'conteudo',
        'categoria_id',
        'user_id'
     ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
