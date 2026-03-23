<?php

namespace Segbedji\GraphqlTyped\Types\Filters;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\InputType;

class NumberFilterInput extends InputType
{
    protected $attributes = [
        "name" => "NumberFilter",
        "description" => "Filter conditions for numeric fields",
    ];

    public function fields(): array
    {
        return [
            "equals" => [
                "type" => Type::float(),
                "description" => "Exact match",
            ],
            "not" => [
                "type" => Type::float(),
                "description" => "Not equal to",
            ],
            "gt" => [
                "type" => Type::float(),
                "description" => "Greater than",
            ],
            "gte" => [
                "type" => Type::float(),
                "description" => "Greater than or equal to",
            ],
            "lt" => [
                "type" => Type::float(),
                "description" => "Less than",
            ],
            "lte" => [
                "type" => Type::float(),
                "description" => "Less than or equal to",
            ],
            "in" => [
                "type" => Type::listOf(Type::float()),
                "description" => "Value is in list",
            ],
            "not_in" => [
                "type" => Type::listOf(Type::float()),
                "description" => "Value is not in list",
            ],
            "is_empty" => [
                "type" => Type::boolean(),
                "description" => "Field is empty/null",
            ],
        ];
    }
}
