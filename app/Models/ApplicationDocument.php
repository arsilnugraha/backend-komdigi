<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplicationDocument extends Model
{
    protected $table = 'application_documents';
    protected $fillable = ['application_id', 'requirement_id', 'file_path'];

    public function application()
    {
        return $this->belongsTo(Application::class, 'application_id', 'id');
    }

    public function requirement()
    {
        return $this->belongsTo(Requirement::class, 'requirement_id', 'id');
    }
}
