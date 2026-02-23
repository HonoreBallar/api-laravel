<?php

namespace App\Models\Format;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;

trait HasFormattedTimestamps
{
    private const DATE_FORMAT = 'Y-m-d \\à H:i:s';

    /**
     * Format the created_at attribute.
     */
    protected function createdAt(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value
                ? Carbon::parse($value)->format('Y-m-d \\à H:i:s')
                : null,
        );
    }

    /**
     * Format the updated_at attribute.
     */
    protected function updatedAt(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value
                ? Carbon::parse($value)->format(self::DATE_FORMAT)
                : null,
        );
    }

    /**
     * Format the deleted_at attribute.
     */
    protected function deletedAt(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value
                ? Carbon::parse($value)->format(self::DATE_FORMAT)
                : null,
        );
    }
}
