<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Usuario2 extends Authenticatable
{
     protected $table = 'usuarios';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = ['nombre', 'clave'];
    protected $hidden = ['clave'];

    public function getAuthPassword()
    {
        return $this->clave;
    }
}
