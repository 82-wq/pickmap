<?php

namespace Database\Factories;

use App\Constants\BankConstant;
use App\Constants\PermissionConstant;
use App\Constants\RoleConstant;
use App\Constants\UserConstant;
use App\Models\BankAccount;
use App\Models\Country;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

class PermissionFactory extends Factory
{
    protected $model = Permission::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {

        $name =  PermissionConstant::webPermissions[rand(0,33)];
        $role =  PermissionConstant::ROLES[rand(0,5)];

        return [
            'name' => $name.'.'.$role,
            'guard_name' => 'web',
        ];
    }
}
