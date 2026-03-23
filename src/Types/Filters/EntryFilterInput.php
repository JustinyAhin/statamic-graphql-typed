<?php

namespace Segbedji\GraphqlTyped\Types\Filters;

use Facades\Statamic\API\ResourceAuthorizer;
use GraphQL\Type\Definition\Type;
use Rebing\GraphQL\Support\InputType;
use Statamic\Facades\Collection;
use Statamic\Facades\GraphQL;

class EntryFilterInput extends InputType
{
    protected $attributes = [
        "name" => "EntryFilter",
        "description" => "Filter conditions for entries",
    ];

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
        "select",
        "radio",
        "button_group",
        "users",
        "entries",
        "terms",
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

    public function fields(): array
    {
        $fields = $this->commonFields();
        $blueprintFields = $this->collectBlueprintFields();

        return array_merge($fields, $blueprintFields);
    }

    /**
     * Common fields available on all entries
     */
    protected function commonFields(): array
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

    /**
     * Collect all unique fields from enabled collection blueprints
     */
    protected function collectBlueprintFields(): array
    {
        $fields = [];
        $allowedCollections = ResourceAuthorizer::allowedSubResources(
            "graphql",
            "collections",
        );

        foreach ($allowedCollections as $handle) {
            $collection = Collection::findByHandle($handle);
            if (!$collection) {
                continue;
            }

            $blueprint = $collection->entryBlueprint();
            if (!$blueprint) {
                continue;
            }

            foreach ($blueprint->fields()->all() as $field) {
                $fieldHandle = $field->handle();
                $fieldType = $field->type();

                // Skip if already defined or should be skipped
                if (
                    isset($fields[$fieldHandle]) ||
                    in_array($fieldType, self::$skipTypes)
                ) {
                    continue;
                }

                $filterType = $this->getFilterTypeForField($fieldType);
                if ($filterType) {
                    $fields[$fieldHandle] = [
                        "type" => $filterType,
                        "description" => "Filter by {$fieldHandle}",
                    ];
                }
            }
        }

        return $fields;
    }

    /**
     * Get the appropriate filter type for a field type
     */
    protected function getFilterTypeForField(string $fieldType): ?Type
    {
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
}
