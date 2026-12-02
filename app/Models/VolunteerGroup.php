<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

/**
 * @property int id
 * @property string name
 * @property int plan_id
 * @property int max_people
 * @property Collection channels
 *
 * @method static Builder wherePlanId($planId)
 */
#[Fillable('name', 'plan_id', 'max_people')]
class VolunteerGroup extends Model
{
    use HasFactory;

    public function channels(): HasMany
    {
        return $this->hasMany(VolunteerGroupChannel::class);
    }
}
