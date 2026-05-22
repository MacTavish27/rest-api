<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin Model
 *
 * @property int|string $id
 */
trait ModelHelpers
{
    public function matches(self $model): bool
    {
        return $this->id === $model->id;
    }
}
