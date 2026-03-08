<?php

namespace Modules\Core\Transformers;

use Illuminate\Http\Resources\Json\ResourceCollection;

class PaginatedResource extends ResourceCollection
{
    protected ?string $resourceClass;
    
        public function __construct($resource, ?string $resourceClass = null)
        {
            parent::__construct($resource);
            $this->resourceClass = $resourceClass;
        }
    
        public function toArray($request): array
        {
            return [
                'data' => $this->resourceClass ? $this->resourceClass::collection($this->collection) : $this->collection,
                'meta' => [
                    'current_page' => $this->currentPage(),
                    'first_page_url' => $this->url(1),
                    'from' => $this->firstItem(),
                    'last_page' => $this->lastPage(),
                    'last_page_url' => $this->url($this->lastPage()),
                    'next_page_url' => $this->nextPageUrl(),
                    'path' => $this->path(),
                    'per_page' => $this->perPage(),
                    'prev_page_url' => $this->previousPageUrl(),
                    'to' => $this->lastItem(),
                    'total' => $this->total(),
                ],
            ];
        }
}
