<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ActiveCardHolderUpdate.
 *
 * @property array card_holders
 */
#[Fillable('card_holders')]
class ActiveCardHolderUpdate extends Model
{
    protected function casts(): array
    {
        return [
            'card_holders' => 'array',
        ];
    }
}
