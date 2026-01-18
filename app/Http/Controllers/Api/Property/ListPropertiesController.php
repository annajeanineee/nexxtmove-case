<?php

namespace App\Http\Controllers\Api\Property;

use App\Http\Requests\ListPropertiesRequest;
use App\Http\Resources\PropertyResource;
use App\Models\Property;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ListPropertiesController
{
    public function __invoke(ListPropertiesRequest $request): AnonymousResourceCollection
    {
        $properties = Property::query()
            ->search($request->input('q'))
            ->city($request->input('city'))
            ->status($request->input('status'))
            ->priceRange($request->input('min_price'), $request->input('max_price'))
            ->orderBy($request->input('sort', 'price_cents'), $request->input('dir', 'asc'))
            ->paginate($request->input('per_page', 10))
            ->withQueryString();

        return PropertyResource::collection($properties);
    }
}
