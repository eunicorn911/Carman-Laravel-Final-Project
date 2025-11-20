<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class AssignmentFile extends Model
{
    use HasFactory;

    protected $fillable = [
        'assignment_id',
        'file_name',
        'file_path',
        'file_type',
        'file_extension',
        'file_size',
    ];

    public function assignment()
    {
        return $this->belongsTo(Assignment::class);
    }

    public function getFileUrlAttribute()
    {
        return Storage::url($this->file_path);
    }

    public function getFormattedSizeAttribute()
    {
        $bytes = $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB'];
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        return round($bytes, 2) . ' ' . $units[$i];
    }

    public function getIconAttribute()
    {
        $icons = [
            'php' => 'bi-filetype-php text-primary',
            'py' => 'bi-filetype-py text-success',
            'java' => 'bi-filetype-java text-danger',
            'js' => 'bi-filetype-js text-warning',
            'html' => 'bi-filetype-html text-danger',
            'css' => 'bi-filetype-css text-info',
            'sql' => 'bi-filetype-sql text-primary',
            'pdf' => 'bi-filetype-pdf text-danger',
            'doc' => 'bi-file-earmark-word text-primary',
            'docx' => 'bi-file-earmark-word text-primary',
            'zip' => 'bi-file-earmark-zip text-warning',
            'jpg' => 'bi-filetype-jpg text-success',
            'png' => 'bi-filetype-png text-info',
        ];

        return $icons[$this->file_extension] ?? 'bi-file-earmark text-secondary';
    }
}