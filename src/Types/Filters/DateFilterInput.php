<?php

namespace Segbedji\GraphqlTyped\Types\Filters;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\InputType;

class DateFilterInput extends InputType
{
    protected $attributes = [
        "name" => "DateFilter",
        "description" => "Filter conditions for date fields",
    ];

    public function fields(): array
    {
        return [
            "equals" => [
                "type" => Type::string(),
                "description" => "Exact date match (YYYY-MM-DD)",
            ],
            "not" => [
                "type" => Type::string(),
                "description" => "Not equal to date",
            ],
            "is_before" => [
                "type" => Type::string(),
                "description" => "Before date (YYYY-MM-DD)",
            ],
            "is_after" => [
                "type" => Type::string(),
                "description" => "After date (YYYY-MM-DD)",
            ],
            "gt" => [
                "type" => Type::string(),
                "description" => "Greater than (alias for is_after)",
            ],
            "gte" => [
                "type" => Type::string(),
                "description" => "Greater than or equal to",
            ],
            "lt" => [
                "type" => Type::string(),
                "description" => "Less than (alias for is_before)",
            ],
            "lte" => [
                "type" => Type::string(),
                "description" => "Less than or equal to",
            ],
            "is_empty" => [
                "type" => Type::boolean(),
                "description" => "Field is empty/null",
            ],
        ];
    }
}
