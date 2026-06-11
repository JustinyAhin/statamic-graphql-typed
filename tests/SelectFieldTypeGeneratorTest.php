<?php

namespace Segbedji\GraphqlTyped\Tests;

use Segbedji\GraphqlTyped\Types\SelectFieldTypeGenerator;
use Statamic\Facades\Blueprint;
use Statamic\Facades\Collection;
use Statamic\Facades\GraphQL;

class SelectFieldTypeGeneratorTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config(["statamic.graphql.resources.collections" => true]);
    }

    protected function makeCollection(array $fields): void
    {
        Collection::make("articles")->save();

        Blueprint::make("article")
            ->setNamespace("collections.articles")
            ->setContents([
                "fields" => array_merge(
                    [
                        [
                            "handle" => "title",
                            "field" => ["type" => "text"],
                        ],
                    ],
                    $fields,
                ),
            ])
            ->save();
    }

    public function test_select_field_gets_enum_and_labeled_value_types(): void
    {
        $this->makeCollection([
            [
                "handle" => "tag",
                "field" => [
                    "type" => "select",
                    "options" => [
                        "new" => "New",
                        "improvement" => "Improvement",
                        "free-tool" => "Free tool",
                    ],
                ],
            ],
        ]);

        SelectFieldTypeGenerator::register();

        $enum = GraphQL::type("Articles_Article_TagEnum");
        $this->assertSame(
            ["NEW", "IMPROVEMENT", "FREE_TOOL"],
            array_keys($enum->config["values"]),
        );
        $this->assertSame(
            "free-tool",
            $enum->config["values"]["FREE_TOOL"]["value"],
        );

        $labeledValue = GraphQL::type("Articles_Article_TagLabeledValue");
        $this->assertNotNull($labeledValue);

        $extraFields = GraphQL::getExtraTypeFields("Entry_Articles_Article");
        $this->assertArrayHasKey("tag", $extraFields);

        $field = $extraFields["tag"]();
        $this->assertSame(
            "Articles_Article_TagLabeledValue",
            $field["type"]->name,
        );
    }

    public function test_multi_select_field_gets_list_type(): void
    {
        $this->makeCollection([
            [
                "handle" => "topics",
                "field" => [
                    "type" => "select",
                    "multiple" => true,
                    "options" => ["food" => "Food", "drink" => "Drink"],
                ],
            ],
        ]);

        SelectFieldTypeGenerator::register();

        $field = GraphQL::getExtraTypeFields("Entry_Articles_Article")[
            "topics"
        ]();
        $this->assertSame(
            "[Articles_Article_TopicsLabeledValue]",
            (string) $field["type"],
        );
    }

    public function test_list_options_use_value_as_label(): void
    {
        $this->makeCollection([
            [
                "handle" => "size",
                "field" => [
                    "type" => "radio",
                    "options" => ["small", "large"],
                ],
            ],
        ]);

        SelectFieldTypeGenerator::register();

        $enum = GraphQL::type("Articles_Article_SizeEnum");
        $this->assertSame(
            ["SMALL", "LARGE"],
            array_keys($enum->config["values"]),
        );
        $this->assertSame("small", $enum->config["values"]["SMALL"]["value"]);
    }

    public function test_cast_booleans_fields_are_skipped(): void
    {
        $this->makeCollection([
            [
                "handle" => "featured",
                "field" => [
                    "type" => "select",
                    "cast_booleans" => true,
                    "options" => ["true" => "Yes", "false" => "No"],
                ],
            ],
        ]);

        SelectFieldTypeGenerator::register();

        $this->assertArrayNotHasKey(
            "featured",
            GraphQL::getExtraTypeFields("Entry_Articles_Article"),
        );
    }

    public function test_colliding_option_names_are_skipped(): void
    {
        $this->makeCollection([
            [
                "handle" => "kind",
                "field" => [
                    "type" => "select",
                    "options" => [
                        "free-tool" => "Free tool",
                        "free_tool" => "Also free tool",
                    ],
                ],
            ],
        ]);

        SelectFieldTypeGenerator::register();

        $this->assertArrayNotHasKey(
            "kind",
            GraphQL::getExtraTypeFields("Entry_Articles_Article"),
        );
    }

    public function test_fields_without_options_are_skipped(): void
    {
        $this->makeCollection([
            [
                "handle" => "empty_select",
                "field" => ["type" => "select"],
            ],
        ]);

        SelectFieldTypeGenerator::register();

        $this->assertArrayNotHasKey(
            "empty_select",
            GraphQL::getExtraTypeFields("Entry_Articles_Article"),
        );
    }
}
