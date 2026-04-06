<?php

namespace Segbedji\GraphqlTyped\Queries;

use GraphQL\Type\Definition\Type;
use Statamic\Facades\GraphQL;
use Statamic\GraphQL\Queries\EntryQuery;
use Statamic\GraphQL\Types\JsonArgument;

class TypedEntryQuery extends EntryQuery
{
    protected $attributes = [
        "name" => "entry",
    ];

    public function args(): array
    {
        return [
            "id" => Type::string(),
            "slug" => Type::string(),
            "collection" => GraphQL::type("CollectionName"),
            "uri" => Type::string(),
            "site" => Type::string(),
            "filter" => GraphQL::type(JsonArgument::NAME),
        ];
    }
}
