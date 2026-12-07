<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    protected $table = 'tbl_admin';

    protected $primaryKey = 'admin_id';

    protected $authPasswordName = 'admin_password';

    protected $hidden = ['admin_password', 'remember_token'];
}
