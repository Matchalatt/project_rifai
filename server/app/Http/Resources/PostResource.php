<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    public static $wrap = null;

    public bool $status;

    public string $message;

    public ?array $meta;

    public function __construct(bool $status, string $message, mixed $resource = null, ?array $meta = null)
    {
        parent::__construct($resource);
        $this->status = $status;
        $this->message = $message;
        $this->meta = $meta;
    }

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $payload = [
            'status' => $this->status,
            'message' => $this->message,
            'data' => $this->resource,
        ];

        if ($this->meta !== null) {
            $payload['meta'] = $this->meta;
        }

        return $payload;
    }
}
