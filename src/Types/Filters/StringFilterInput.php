<?php

namespace Segbedji\GraphqlTyped\Types\Filters;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\InputType;

class StringFilterInput extends InputType
{
    protected $attributes = [
        "name" => "StringFilter",
        "description" => "Filter conditions for string fields",
    ];

    public function fields(): array
    {
        return [
            "equals" => [
                "type" => Type::string(),
                "description" => "Exact match",
            ],
            "not" => [
                "type" => Type::string(),
                "description" => "Not equal to",
            ],
            "contains" => [
                "type" => Type::string(),
                "description" => "Contains substring",
            ],
            "doesnt_contain" => [
                "type" => Type::string(),
                "description" => "Does not contain substring",
            ],
            "starts_with" => [
                "type" => Type::string(),
                "description" => "Starts with string",
            ],
            "doesnt_start_with" => [
                "type" => Type::string(),
                "description" => "Does not start with string",
            ],
            "ends_with" => [
                "type" => Type::string(),
                "description" => "Ends with string",
            ],
            "doesnt_end_with" => [
                "type" => Type::string(),
                "description" => "Does not end with string",
            ],
            "in" => [
                "type" => Type::listOf(Type::string()),
                "description" => "Value is in list",
            ],
            "not_in" => [
                "type" => Type::listOf(Type::string()),
                "description" => "Value is not in list",
            ],
            "is_empty" => [
                "type" => Type::boolean(),
                "description" => "Field is empty",
            ],
        ];
    }
}
