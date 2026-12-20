<?php

namespace App\Domains\Expenses\Models;

use App\Domains\Expenses\database\factories\GoCardlessInstitutionFactory;
use App\Domains\Expenses\Models\Traits\HasPublicUuid;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $uuid
 * @property string $external_id
 * @property string $name
 * @property string $bic
 * @property bool $has_logo
 * @property int $transaction_days
 * @property int $expiration_days
 * @property ?Carbon $created_at
 * @property ?Carbon $updated_at
 */
#[Table('gocardless_institutions')]
#[UseFactory(GoCardlessInstitutionFactory::class)]
#[Fillable('external_id', 'name', 'bic', 'has_logo', 'transaction_days', 'expiration_days')]
class GoCardlessInstitution extends Model
{
    use HasFactory;
    use HasPublicUuid;

    protected function casts(): array
    {
        return [
            'has_logo' => 'boolean',
        ];
    }

    public function accounts(): HasMany
    {
        return $this->hasMany(GoCardlessAccount::class, 'institution_id');
    }

    public function agreements(): HasMany
    {
        return $this->hasMany(GoCardlessAgreement::class, 'institution_id');
    }
}
