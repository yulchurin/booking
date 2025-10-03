<?php

namespace App\Http\Actions\Options;

use App\Models\ServiceCategory;
use App\Http\Resources\CategoryResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class GetCategoryOptions
{
    public function __invoke(): AnonymousResourceCollection
    {
        return CategoryResource::collection(ServiceCategory::all());
    }
}
