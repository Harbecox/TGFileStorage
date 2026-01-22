<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoredFile extends Model
{
    protected $fillable = [
        'original_name',
        'tg_file_id',
        'tg_message_id',
        'mime_type',
        'size',
    ];
}
