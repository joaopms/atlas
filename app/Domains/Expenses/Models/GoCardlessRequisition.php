<?php

namespace App\Domains\Expenses\Models;

use App\Domains\Expenses\database\factories\GoCardlessRequisitionFactory;
use App\Domains\Expenses\Models\Traits\HasPublicUuid;
use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $uuid
 * @property int $user_id
 * @property int $agreement_id
 * @property string $external_id
 * @property string $status
 * @property string $link
 * @property ?Carbon $created_at
 * @property ?Carbon $updated_at
 */
#[Table('gocardless_requisitions')]
#[UseFactory(GoCardlessRequisitionFactory::class)]
#[Fillable('user_id', 'agreement_id', 'external_id', 'status', 'link')]
class GoCardlessRequisition extends Model
{
    use HasFactory;
    use HasPublicUuid;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function agreement(): BelongsTo
    {
        return $this->belongsTo(GoCardlessAgreement::class);
    }

    public function accounts(): BelongsToMany
    {
        return $this->belongsToMany(
            GoCardlessAccount::class,
            'gocardless_accounts_requisitions',
            'requisition_id',
            'account_id',
        );
    }
}
