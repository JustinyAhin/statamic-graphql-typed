<?php

namespace Segbedji\GraphqlTyped\Types;

use Facades\Statamic\API\ResourceAuthorizer;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Rebing\GraphQL\Support\EnumType;
use Rebing\GraphQL\Support\Type as GraphQLType;
use Statamic\Facades\Collection;
use Statamic\Facades\GraphQL;
use Statamic\Fields\Field;
use Statamic\Fields\LabeledValue;
use Statamic\GraphQL\Types\EntryType;

class SelectFieldTypeGenerator
{
    /**
     * Field types whose options can be expressed as a GraphQL enum
     */
    protected static array $selectTypes = ["select", "radio", "button_group"];

    /**
     * Replace the generic LabeledValue type of select-like fields with
     * per-field types whose `value` is an enum of the blueprint options.
     */
    public static function register(): void
    {
        $allowedCollections = ResourceAuthorizer::allowedSubResources(
            "graphql",
            "collections",
        );

        foreach ($allowedCollections as $handle) {
            $collection = Collection::findByHandle($handle);
            if (!$collection) {
                continue;
            }

            foreach ($collection->entryBlueprints() as $blueprint) {
                $typeName = EntryType::buildName($collection, $blueprint);
                $baseName =
                    Str::studly($handle) .
                    "_" .
                    Str::studly($blueprint->handle());

                foreach ($blueprint->fields()->all() as $field) {
                    self::registerField($typeName, $baseName, $field);
                }
            }
        }
    }

    protected static function registerField(
        string $typeName,
        string $baseName,
        Field $field,
    ): void {
        if (!in_array($field->type(), self::$selectTypes)) {
            return;
        }

        // Boolean-cast values can't be represented as enum values
        if ($field->get("cast_booleans")) {
            return;
        }

        $values = self::enumValues($field);
        if ($values === null) {
            return;
        }

        $fieldBaseName = $baseName . "_" . Str::studly($field->handle());
        $enumName = $fieldBaseName . "Enum";
        $labeledValueName = $fieldBaseName . "LabeledValue";

        GraphQL::addType(self::makeEnum($enumName, $values));
        GraphQL::addType(
            self::makeLabeledValue($labeledValueName, $enumName),
        );

        $multiple = (bool) $field->get("multiple");

        GraphQL::addField($typeName, $field->handle(), function () use (
            $labeledValueName,
            $multiple,
        ) {
            return $multiple
                ? self::multiSelectField($labeledValueName)
                : self::singleSelectField($labeledValueName);
        });
    }

    /**
     * Build enum values from the field's options. Returns null when the
     * options can't be represented as a valid GraphQL enum.
     *
     * @return array<string, array{value: string, description: string}>|null
     */
    protected static function enumValues(Field $field): ?array
    {
        $options = self::normalizeOptions($field->get("options"));

        if (empty($options)) {
            return null;
        }

        $values = [];

        foreach ($options as $value => $label) {
            $value = (string) $value;
            $name = strtoupper(
                preg_replace("/[^A-Za-z0-9_]/", "_", $value),
            );

            if ($name === "" || preg_match("/^[0-9]/", $name)) {
                $name = "_" . $name;
            }

            // Two options collapsing to the same enum name (e.g. "free-tool"
            // and "free_tool"), or an empty value — keep the generic type.
            if ($name === "_" || isset($values[$name])) {
                return null;
            }

            $values[$name] = [
                "value" => $value,
                "description" => is_string($label) ? $label : $value,
            ];
        }

        return $values;
    }

    /**
     * Options can be a list of values, an assoc array of value => label,
     * or a list of key/value pairs (as saved by the control panel).
     *
     * @return array<string, mixed>
     */
    protected static function normalizeOptions($options): array
    {
        $options = collect($options ?? [])->all();

        if (array_is_list($options) && !is_array(Arr::first($options))) {
            return collect($options)
                ->mapWithKeys(fn($value) => [(string) $value => $value])
                ->all();
        }

        if (array_is_list($options)) {
            return collect($options)
                ->mapWithKeys(
                    fn($option) => [
                        (string) ($option["key"] ?? "") =>
                            $option["value"] ?? null,
                    ],
                )
                ->all();
        }

        return $options;
    }

    protected static function makeEnum(string $name, array $values): EnumType
    {
        return new class ($name, $values) extends EnumType {
            public function __construct(string $name, array $values)
            {
                $this->attributes = [
                    "name" => $name,
                    "description" => "Available options for the field",
                    "values" => $values,
                ];
            }
        };
    }

    protected static function makeLabeledValue(
        string $name,
        string $enumName,
    ): GraphQLType {
        return new class ($name, $enumName) extends GraphQLType {
            protected string $enumName;

            public function __construct(string $name, string $enumName)
            {
                $this->enumName = $enumName;
                $this->attributes = [
                    "name" => $name,
                    "description" => "A label/value pair with a typed value",
                ];
            }

            public function fields(): array
            {
                return [
                    "value" => [
                        "type" => GraphQL::type($this->enumName),
                        "resolve" => fn($item) => $item->value(),
                    ],
                    "label" => [
                        "type" => GraphQL::string(),
                        "resolve" => fn($item) => $item->label(),
                    ],
                ];
            }
        };
    }

    protected static function singleSelectField(string $labeledValueName): array
    {
        return [
            "type" => GraphQL::type($labeledValueName),
            "resolve" => function ($item, $args, $context, $info) {
                $resolved = $item->resolveGqlValue($info->fieldName);

                return is_null($resolved?->value()) ? null : $resolved;
            },
        ];
    }

    protected static function multiSelectField(string $labeledValueName): array
    {
        return [
            "type" => GraphQL::listOf(GraphQL::type($labeledValueName)),
            "resolve" => function ($item, $args, $context, $info) {
                $resolved = $item->resolveGqlValue($info->fieldName);

                if (empty($resolved)) {
                    return null;
                }

                return collect($resolved)
                    ->map(
                        fn($item) => new LabeledValue(
                            $item["value"],
                            $item["label"],
                        ),
                    )
                    ->all();
            },
        ];
    }
}
