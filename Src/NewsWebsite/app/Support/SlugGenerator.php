<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SlugGenerator
{
    /**
     * Generate a unique slug/username for the given Eloquent model.
     *
     * @param  class-string<Model>  $modelClass
     */
    public static function unique(
        string $modelClass,
        string $source,
        ?int $ignoreId = null,
        string $fallbackPrefix = 'item',
        string $column = 'slug',
        int $startCounter = 2
    ): string {
        $base = Str::slug($source) ?: $fallbackPrefix.'-'.strtolower(Str::random(5));
        $candidate = $base;
        $counter = $startCounter;

        while (
            $modelClass::where($column, $candidate)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $candidate = $base.'-'.$counter++;
        }

        return $candidate;
    }
}
