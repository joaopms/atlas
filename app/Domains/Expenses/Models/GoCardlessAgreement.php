<?php

namespace App\Domains\Expenses\Models;

use App\Domains\Expenses\database\factories\GoCardlessAgreementFactory;
use App\Domains\Expenses\Models\Traits\HasPublicUuid;
use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $uuid
 * @property int $user_id
 * @property int $institution_id
 * @property string $external_id
 * @property ?Carbon $created_at
 * @property ?Carbon $updated_at
 */
#[Table('gocardless_agreements')]
#[UseFactory(GoCardlessAgreementFactory::class)]
#[Fillable('user_id', 'institution_id', 'external_id')]
class GoCardlessAgreement extends Model
{
    use HasFactory;
    use HasPublicUuid;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function institution(): BelongsTo
    {
        return $this->belongsTo(GoCardlessInstitution::class);
    }

    public function requisitions(): HasMany
    {
        return $this->hasMany(GoCardlessRequisition::class, 'agreement_id');
    }
}
