<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\AppraiserOrganization
 *
 * @property int $id
 * @property string $code
 * @property string $name
 * @property string|null $website
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Database\Factories\AppraiserOrganizationFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|AppraiserOrganization newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AppraiserOrganization newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AppraiserOrganization query()
 * @method static \Illuminate\Database\Eloquent\Builder|AppraiserOrganization whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AppraiserOrganization whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AppraiserOrganization whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AppraiserOrganization whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AppraiserOrganization whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AppraiserOrganization whereWebsite($value)
 * @mixin \Eloquent
 */
class AppraiserOrganization extends Model
{
    use HasFactory;
    protected $table = 'appraiser_organizations';
    protected $guarded = [''];
    protected $fillable = ['id','code','name','website'];
}
