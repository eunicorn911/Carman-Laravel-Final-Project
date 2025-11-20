<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = [
        'assignment_id',
        'commenter_name',
        'comment',
        'type',
    ];

    public function assignment()
    {
        return $this->belongsTo(Assignment::class);
    }
}