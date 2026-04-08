<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ContatoAluno extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'contatoAluno';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'codigo',
        'nome',
        'foneCelular',
        'idUnidade',
        'isAluno',
    ];
}
