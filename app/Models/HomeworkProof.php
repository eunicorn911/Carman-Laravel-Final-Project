<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class HomeworkProof extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_name',
        'subject',
        'description',
        'file_path',
        'file_type',
        'homework_date',
    ];

    protected $casts = [
        'homework_date' => 'date',
    ];

    public function getFileUrlAttribute()
    {
        return Storage::url($this->file_path);
    }

    public function getFileSizeAttribute()
    {
        if (Storage::exists($this->file_path)) {
            return Storage::size($this->file_path);
        }
        return 0;
    }

    public function getFormattedFileSizeAttribute()
    {
        $bytes = $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }
}