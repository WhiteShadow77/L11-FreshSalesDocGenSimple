<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class DocumentResourceCollection extends ResourceCollection
{
    private bool $isSuccessfullResponse;
    private string $message;
    private ?array $info;

    public function __construct(bool $isSuccessfullResponse, string $message, $resource, ?array $info = null)
    {
        $this->isSuccessfullResponse = $isSuccessfullResponse;
        $this->message = $message;
        $this->info = $info;
        parent::__construct($resource);
    }

    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        $result = [
            'Success' => $this->isSuccessfullResponse,
        ];
        $result['message'] = $this->message;
        if(!is_null($this->info)){
            $result[key($this->info)] = current($this->info);
        }
        $result['data'] = $this->collection;
        return $result;
    }
}
