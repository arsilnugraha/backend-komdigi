<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $table = 'services';
    protected $fillable = ['name', 'description'];

    public function requirements()
    {
        return $this->hasMany(Requirement::class, 'service_id', 'id');
    }

    public function applications()
    {
        return $this->hasMany(Application::class, 'service_id', 'id');
    }
}
