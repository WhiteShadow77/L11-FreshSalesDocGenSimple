<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GeneratedDocument extends Model
{
    protected $fillable = [
        'client_name',
        'deal_id',
        'file_path',
        'document_template_id'
    ];

    public function documentTemplate()
    {
        return $this->belongsTo(DocumentTemplate::class);
    }
}
