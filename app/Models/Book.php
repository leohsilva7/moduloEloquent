<?php

declare(strict_types=1);

namespace App\Models;

use App\Casts\MoneyCast;
use App\Enums\BookStatus;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int code
 * @property bool is_available
 * @property Carbon published_at
 * @property BookStatus status
 * @property MoneyCast price
 */
class Book extends Model
{
    use HasFactory;

    // Aula 04.5
    protected $casts = [
        'code' => 'integer',
        'is_available' => 'boolean',
        'published_at' => 'date:d/m/y',
        'status' => BookStatus::class,
        'price' => MoneyCast::class,
    ];

    // Aula 04.6
    protected $attributes = [
        'is_available' => false,
        'code' => 999,
        'status' => BookStatus::DRAFT,
    ];

    // Aula 04.7
    protected $guarded = [];

    // Aula 04.16
    /*protected $visible = [];
    protected $hidden = []; // Normalmente, é mais fácil definir $hidden*/

    protected $appends = [
        'code_formatted',
    ];

    public function codeFormatted(): Attribute
    {
        return new Attribute(
            get: function () {
                return 'CODIGO_FORMATADO';
            }
        );
    }

    public function authorRelationship(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author', 'id');
    }
}
