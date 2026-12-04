<?php

declare(strict_types=1);

namespace Gingerminds\LaravelCore\Repositories\Filters;

use Gingerminds\LaravelCore\Support\DisplayTimezone;
use Illuminate\Database\Eloquent\Builder;

class DateFacetCalculator
{
    /**
     * @param  Builder<*>  $query
     * @return object{min: ?string, max: ?string, years: list<int>}
     */
    public static function compute(Builder $query, string $column): object
    {
        $base = $query->toBase()->whereNotNull($column);

        // Aggregates through the builder (rather than a raw MIN/MAX select)
        // so the column name is quoted by the grammar.
        $min = (clone $base)->min($column);
        $max = (clone $base)->max($column);

        $years = array_values(
            (clone $base)
                ->select($column)
                ->distinct()
                ->pluck($column)
                ->map(static fn (mixed $value): int => (int) DisplayTimezone::toDisplay((string) $value)?->year)
                ->unique()
                ->sortDesc()
                ->all()
        );

        return (object) [
            'min'   => $min !== null ? DisplayTimezone::toDisplay((string) $min)?->toDateString() : null,
            'max'   => $max !== null ? DisplayTimezone::toDisplay((string) $max)?->toDateString() : null,
            'years' => $years,
        ];
    }
}
