<?php

namespace Segbedji\GraphqlTyped\Types\Filters;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\InputType;

class BooleanFilterInput extends InputType
{
    protected $attributes = [
        "name" => "BooleanFilter",
        "description" => "Filter conditions for boolean fields",
    ];

    public function fields(): array
    {
        return [
            "equals" => [
                "type" => Type::boolean(),
                "description" => "Exact match",
            ],
            "is_empty" => [
                "type" => Type::boolean(),
                "description" => "Field is empty/null",
            ],
        ];
    }
}
