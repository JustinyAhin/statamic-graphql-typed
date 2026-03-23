<?php

namespace Segbedji\GraphqlTyped\Types;

use Rebing\GraphQL\Support\EnumType;

class EntryStatusEnum extends EnumType
{
    /**
     * Valid Statamic entry statuses.
     * @see \Statamic\Stache\Query\QueriesEntryStatus::whereStatus()
     */
    public const STATUSES = [
        "PUBLISHED" => [
            "value" => "published",
            "description" => "Published entries",
        ],
        "DRAFT" => [
            "value" => "draft",
            "description" => "Draft entries",
        ],
        "SCHEDULED" => [
            "value" => "scheduled",
            "description" => "Scheduled entries",
        ],
        "EXPIRED" => [
            "value" => "expired",
            "description" => "Expired entries",
        ],
    ];

    public function attributes(): array
    {
        return [
            "name" => "EntryStatus",
            "description" => "Entry publication status",
            "values" => self::STATUSES,
        ];
    }
}
