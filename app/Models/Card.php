<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * Class Card.
 *
 * @property string number
 * @property bool active
 * @property bool member_has_card
 * @property int customer_id
 * @property Customer customer
 * @property Carbon created_at
 * @property Carbon updated_at
 */
#[Fillable('number', 'active', 'member_has_card', 'customer_id')]
class Card extends Model
{
    use HasFactory;

    protected $casts = [
        'active' => 'boolean',
        'member_has_card' => 'boolean',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
