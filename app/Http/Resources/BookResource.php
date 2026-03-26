<?php

// Aula 04.18
declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property Book $this->resource
 */
class BookResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        //        dump($request);
        return [
            'id' => $this->resource->id,
            'book_title' => $this->resource->title,
            'subtitle' => $this->resource->subtitle,
            'author' => new UserResource($this->whenLoaded('authorRelationship')),
        ];
        // Para trabalhar com relações na classe API Resource, criar uma classe para cada model, carregar a relação com with no controller e aqui usar por exemplo: 'authors' => AuthorResource($this->whenloaded('authors'))
    }
}
