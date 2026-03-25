<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    // Aula 04.1
    use HasUuids;

    // Aula 04.4
    protected $table = 'artigos';

    /*public const CREATED_AT = 'criado_em';

    public const UPDATED_AT = 'atualizado_em';

    protected $dateFormat = 'U';*/

    public $timestamps = false;

    protected $fillable = [
        'headline',
    ];
}
