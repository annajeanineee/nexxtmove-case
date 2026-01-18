<?php

namespace App\Http\Controllers\Api\Property;

use App\Http\Resources\PropertyResource;
use App\Models\Property;

class ShowPropertyController
{
    public function __invoke(Property $property): PropertyResource
    {
        return new PropertyResource($property);
    }
}
