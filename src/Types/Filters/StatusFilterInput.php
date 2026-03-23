<?php

namespace Segbedji\GraphqlTyped\Types\Filters;

use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\InputType;
use Statamic\Facades\GraphQL;

class StatusFilterInput extends InputType
{
    protected $attributes = [
        "name" => "StatusFilter",
        "description" => "Filter conditions for entry status",
    ];

    public function fields(): array
    {
        return [
            "equals" => [
                "type" => GraphQL::type("EntryStatus"),
                "description" => "Exact status match",
            ],
            "not" => [
                "type" => GraphQL::type("EntryStatus"),
                "description" => "Not equal to status",
            ],
            "in" => [
                "type" => Type::listOf(GraphQL::type("EntryStatus")),
                "description" => "Status is in list",
            ],
            "not_in" => [
                "type" => Type::listOf(GraphQL::type("EntryStatus")),
                "description" => "Status is not in list",
            ],
        ];
    }
}
