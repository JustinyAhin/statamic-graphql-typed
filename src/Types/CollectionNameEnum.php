<?php

namespace Segbedji\GraphqlTyped\Types;

use Facades\Statamic\API\ResourceAuthorizer;
use Rebing\GraphQL\Support\EnumType;

class CollectionNameEnum extends EnumType
{
    protected $attributes = [
        "name" => "CollectionName",
        "description" => "Available collection handles",
    ];

    public function __construct()
    {
        $allowedCollections = ResourceAuthorizer::allowedSubResources(
            "graphql",
            "collections",
        );

        $this->attributes["values"] = collect($allowedCollections)
            ->mapWithKeys(function ($handle) {
                return [
                    strtoupper($handle) => [
                        "value" => $handle,
                        "description" => "The {$handle} collection",
                    ],
                ];
            })
            ->all();
    }
}
