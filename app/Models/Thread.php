<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Thread extends Model
{//pregunta
    /** @use HasFactory<\Database\Factories\ThreadFactory> */
    use HasFactory;
    protected $fillable = [
        'category_id',
        'title',
        'body'
    ];
//un hilo o pregunta pertenece a un usuario
    public function category(){

        return $this->belongsTo(Category::class);
    }
    public function user(){

        return $this->belongsTo(User::class);
    }
    //Una pregunta puede tener muchas respuestas
    public function replies(){

        return $this->hasMany(Reply::class);
    }
}
