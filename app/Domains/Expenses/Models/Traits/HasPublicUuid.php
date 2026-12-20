<?php

namespace App\Domains\Expenses\Models\Traits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * @mixin Model
 */
trait HasPublicUuid
{
    protected static function bootHasPublicUuid(): void
    {
        static::creating(fn (Model $model) => $model->forceFill([
            'uuid' => (string) Str::uuid(),
        ]));
    }

    protected function initializeHasPublicUuid(): void
    {
        $this->mergeCasts([
            'uuid' => 'string',
        ]);
    }
}
