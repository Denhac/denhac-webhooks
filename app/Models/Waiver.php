<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property string waiver_id
 * @property string template_id
 * @property string template_version
 * @property string first_name
 * @property string last_name
 * @property string email
 * @property int customer_id
 * @property Customer customer
 * @property Carbon created_at
 * @property Carbon updated_at
 */
#[Fillable('waiver_id', 'template_id', 'template_version', 'status', 'email', 'first_name', 'last_name', 'customer_id')]
class Waiver extends Model
{
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public static function getValidMembershipWaiverId()  // TODO Just turn this into a property with a magic get method
    {
        return config('denhac.waiver.membership_waiver_template_id');
    }
}
