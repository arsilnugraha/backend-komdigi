<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $table = 'applications';
    protected $fillable = ['user_id', 'service_id', 'status', 'rejection_reason'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id', 'id');
    }

    public function applicationDocuments()
    {
        return $this->hasMany(ApplicationDocument::class, 'application_id', 'id');
    }
}
