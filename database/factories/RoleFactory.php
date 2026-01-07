<?php

namespace Database\Factories;

use App\Constants\BankConstant;
use App\Constants\RoleConstant;
use App\Constants\UserConstant;
use App\Models\BankAccount;
use App\Models\Country;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class RoleFactory extends Factory
{
    protected $model = Role::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {

        return [
            'name' => RoleConstant::SUPER_ADMIN,
            'guard_name' => 'web',
        ];
    }
}
