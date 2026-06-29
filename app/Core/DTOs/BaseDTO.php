<?php

namespace App\Core\DTOs;

use Illuminate\Http\Request;

abstract class BaseDTO
{
    /**
     * Create DTO instance from an HTTP Request.
     */
    abstract public static function fromRequest(Request $request): self;

    /**
     * Create DTO instance from an array of data.
     */
    abstract public static function fromArray(array $data): self;

    /**
     * Convert DTO to an array.
     */
    public function toArray(): array
    {
        return get_object_vars($this);
    }
}
