<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    protected $table = 'admins';

    // primary key tabel admins bukan "id"
    protected $primaryKey = 'id_admin';

    protected $fillable = ['username', 'password'];

    protected $hidden = ['password'];
}
