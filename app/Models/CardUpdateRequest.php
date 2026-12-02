<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class CardUpdateRequest.
 *
 * @property string type
 * @property int customer_id
 * @property string card
 * @property Customer customer
 */
#[Fillable('type', 'customer_id', 'card')]
class CardUpdateRequest extends Model
{
    public const string ACTIVATION_TYPE = 'enable';

    public const string DEACTIVATION_TYPE = 'disable';

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
