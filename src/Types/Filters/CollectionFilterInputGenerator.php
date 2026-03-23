<?php

namespace Segbedji\GraphqlTyped\Types\Filters;

use Facades\Statamic\API\ResourceAuthorizer;
use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\InputType;
use Statamic\Facades\Collection;
use Statamic\Facades\GraphQL;
use Illuminate\Support\Str;

class CollectionFilterInputGenerator
{
    /**
     * Field types that map to StringFilter
     */
    protected static array $stringTypes = [
        "text",
        "textarea",
        "slug",
        "markdown",
        "code",
        "color",
        "link",
        "video",
        "template",
        "html",
    ];

    /**
     * Field types that map to BooleanFilter
     */
    protected static array $booleanTypes = ["toggle"];

    /**
     * Field types that map to NumberFilter
     */
    protected static array $numberTypes = ["integer", "float", "range"];

    /**
     * Field types that map to DateFilter
     */
    protected static array $dateTypes = ["date", "time"];

    /**
     * Field types to skip (complex types that don't filter well)
     */
    protected static array $skipTypes = [
        "bard",
        "replicator",
        "grid",
        "table",
        "assets",
        "structures",
        "form",
        "yaml",
        "section",
    ];

    /**
     * Generate filter input types for all enabled collections
     */
    public static function generate(): array
    {
        $types = [];
        $allowedCollections = ResourceAuthorizer::allowedSubResources(
            "graphql",
            "collections",
        );

        foreach ($allowedCollections as $handle) {
            $collection = Collection::findByHandle($handle);
            if (!$collection) {
                continue;
            }

            $filterType = self::createFilterType($collection);
            if ($filterType) {
                $types[] = $filterType;
            }
        }

        return $types;
    }

    /**
     * Create a filter input type for a collection
     */
    protected static function createFilterType($collection): ?InputType
    {
        $handle = $collection->handle();
        $blueprint = $collection->entryBlueprint();

        if (!$blueprint) {
            return null;
        }

        $fields = self::buildFilterFields($blueprint);

        // Always add common entry fields
        $fields = array_merge($fields, self::commonEntryFields());

        $className = Str::studly($handle) . "FilterInput";

        return new class ($handle, $className, $fields) extends InputType {
            protected string $collectionHandle;
            protected array $filterFields;

            public function __construct(
                string $handle,
                string $name,
                array $fields,
            ) {
                $this->collectionHandle = $handle;
                $this->attributes = [
                    "name" => $name,
                    "description" => "Filter conditions for {$handle} entries",
                ];
                $this->filterFields = $fields;
            }

            public function fields(): array
            {
                return $this->filterFields;
            }
        };
    }

    /**
     * Build filter fields from blueprint
     */
    protected static function buildFilterFields($blueprint): array
    {
        $fields = [];

        foreach ($blueprint->fields()->all() as $field) {
            $handle = $field->handle();
            $type = $field->type();

            $filterType = self::getFilterTypeForField($type);
            if ($filterType) {
                $fields[$handle] = [
                    "type" => $filterType,
                    "description" => "Filter by {$handle}",
                ];
            }
        }

        return $fields;
    }

    /**
     * Get the appropriate filter type for a field type
     */
    protected static function getFilterTypeForField(string $fieldType): ?Type
    {
        if (in_array($fieldType, self::$skipTypes)) {
            return null;
        }

        if (in_array($fieldType, self::$stringTypes)) {
            return GraphQL::type("StringFilter");
        }

        if (in_array($fieldType, self::$booleanTypes)) {
            return GraphQL::type("BooleanFilter");
        }

        if (in_array($fieldType, self::$numberTypes)) {
            return GraphQL::type("NumberFilter");
        }

        if (in_array($fieldType, self::$dateTypes)) {
            return GraphQL::type("DateFilter");
        }

        // Default to StringFilter for unknown types
        return GraphQL::type("StringFilter");
    }

    /**
     * Common fields available on all entries
     */
    protected static function commonEntryFields(): array
    {
        return [
            "status" => [
                "type" => GraphQL::type("StatusFilter"),
                "description" => "Filter by publication status",
            ],
            "published" => [
                "type" => GraphQL::type("BooleanFilter"),
                "description" => "Filter by published state",
            ],
            "id" => [
                "type" => GraphQL::type("StringFilter"),
                "description" => "Filter by entry ID",
            ],
            "slug" => [
                "type" => GraphQL::type("StringFilter"),
                "description" => "Filter by slug",
            ],
            "uri" => [
                "type" => GraphQL::type("StringFilter"),
                "description" => "Filter by URI",
            ],
            "date" => [
                "type" => GraphQL::type("DateFilter"),
                "description" => "Filter by date",
            ],
        ];
    }
}
