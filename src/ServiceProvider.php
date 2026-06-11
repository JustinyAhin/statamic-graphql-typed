<?php

namespace Segbedji\GraphqlTyped;

use Segbedji\GraphqlTyped\Queries\TypedEntriesQuery;
use Segbedji\GraphqlTyped\Queries\TypedEntryQuery;
use Segbedji\GraphqlTyped\Types\CollectionNameEnum;
use Segbedji\GraphqlTyped\Types\EntryStatusEnum;
use Segbedji\GraphqlTyped\Types\SelectFieldTypeGenerator;
use Segbedji\GraphqlTyped\Types\Filters\BooleanFilterInput;
use Segbedji\GraphqlTyped\Types\Filters\DateFilterInput;
use Segbedji\GraphqlTyped\Types\Filters\EntryFilterInput;
use Segbedji\GraphqlTyped\Types\Filters\NumberFilterInput;
use Segbedji\GraphqlTyped\Types\Filters\StatusFilterInput;
use Segbedji\GraphqlTyped\Types\Filters\StringFilterInput;
use Statamic\Facades\GraphQL;
use Statamic\Providers\AddonServiceProvider;

class ServiceProvider extends AddonServiceProvider
{
    public function bootAddon(): void
    {
        // Register enums
        GraphQL::addType(CollectionNameEnum::class);
        GraphQL::addType(EntryStatusEnum::class);

        // Register base filter types (order matters - these are dependencies)
        GraphQL::addType(StringFilterInput::class);
        GraphQL::addType(BooleanFilterInput::class);
        GraphQL::addType(NumberFilterInput::class);
        GraphQL::addType(DateFilterInput::class);
        GraphQL::addType(StatusFilterInput::class);

        // Register entry filter (depends on base filter types)
        GraphQL::addType(EntryFilterInput::class);

        // Register typed queries (override default entry/entries queries)
        GraphQL::addQuery(TypedEntryQuery::class);
        GraphQL::addQuery(TypedEntriesQuery::class);

        // Replace select-like fields with per-field enum types. Content may
        // be unavailable in some CLI contexts (e.g. before an install
        // finishes), in which case the generic types remain in place.
        try {
            SelectFieldTypeGenerator::register();
        } catch (\Throwable) {
            // Keep Statamic booting with the default schema.
        }
    }
}
