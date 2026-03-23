<?php

namespace Segbedji\GraphqlTyped\Queries;

use GraphQL\Type\Definition\Type;
use Segbedji\GraphqlTyped\Types\EntryStatusEnum;
use Statamic\Facades\GraphQL;
use Statamic\GraphQL\Queries\EntriesQuery;
use Statamic\GraphQL\Types\JsonArgument;

class TypedEntriesQuery extends EntriesQuery
{
    protected $attributes = [
        "name" => "entries",
    ];

    public function args(): array
    {
        return [
            "collection" => Type::listOf(GraphQL::type("CollectionName")),
            "limit" => Type::int(),
            "page" => Type::int(),
            "filter" => GraphQL::type("EntryFilter"),
            "query_scope" => GraphQL::type(JsonArgument::NAME),
            "sort" => Type::listOf(Type::string()),
            "site" => Type::string(),
        ];
    }

    public function resolve($root, $args): mixed
    {
        // Transform status filter from enum keys to values
        if (isset($args["filter"]["status"])) {
            $args["filter"]["status"] = $this->transformStatusFilter(
                $args["filter"]["status"],
            );
        }

        return parent::resolve($root, $args);
    }

    /**
     * Transform status filter enum keys to their lowercase values.
     * GraphQL sends enum keys (PUBLISHED), but Statamic expects values (published).
     *
     * @param array<string, mixed> $statusFilter
     */
    protected function transformStatusFilter(array $statusFilter): array
    {
        $statusMap = array_combine(
            array_keys(EntryStatusEnum::STATUSES),
            array_column(EntryStatusEnum::STATUSES, "value"),
        );

        foreach (["equals", "not"] as $key) {
            if (isset($statusFilter[$key])) {
                $statusFilter[$key] =
                    $statusMap[$statusFilter[$key]] ?? $statusFilter[$key];
            }
        }

        foreach (["in", "not_in"] as $key) {
            if (isset($statusFilter[$key]) && is_array($statusFilter[$key])) {
                $statusFilter[$key] = array_map(
                    fn($v) => $statusMap[$v] ?? $v,
                    $statusFilter[$key],
                );
            }
        }

        return $statusFilter;
    }
}
