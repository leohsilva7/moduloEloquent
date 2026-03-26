<?php

// Aula 04.18
declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

/**
 * @property Collection $this->resource
 */
class BookCollection extends ResourceCollection
{
    // Para dados formatados, é melhor criar um API Resource comum com o mesmo nome da Resource Collection, que os dados ja serem formatados pela classe Resource comum
    // Do jeito abaixo também funciona.
    //    public $collects = BookResource::class;
    public function toArray(Request $request): array
    {
        return [
            'data' => $this->collection,
        ];
    }
}
