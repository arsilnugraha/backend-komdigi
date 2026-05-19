<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Requirement extends Model
{
    protected $table = 'requirements';
    protected $fillable = ['service_id', 'name'];

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id', 'id');
    }

    public function applicationDocuments()
    {
        return $this->hasMany(ApplicationDocument::class, 'requirement_id', 'id');
    }
}
