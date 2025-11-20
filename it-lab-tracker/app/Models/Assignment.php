<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_name',
        'student_id',
        'course_code',
        'course_name',
        'assignment_title',
        'assignment_type',
        'description',
        'programming_language',
        'technologies',
        'status',
        'rating',
        'submission_date',
        'due_date',
        'code_snippet',
        'github_link',
    ];

    protected $casts = [
        'technologies' => 'array',
        'submission_date' => 'date',
        'due_date' => 'date',
    ];

    public function files()
    {
        return $this->hasMany(AssignmentFile::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function getIsLateAttribute()
    {
        if ($this->due_date) {
            return $this->submission_date->gt($this->due_date);
        }
        return false;
    }

    public function getTotalFileSizeAttribute()
    {
        return $this->files->sum('file_size');
    }

    public function getFormattedTotalSizeAttribute()
    {
        return $this->formatBytes($this->total_file_size);
    }

    private function formatBytes($bytes)
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        return round($bytes, 2) . ' ' . $units[$i];
    }

    public static function getAssignmentTypes()
    {
        return [
            'lab_report' => 'Lab Report',
            'coding_project' => 'Coding Project',
            'documentation' => 'Documentation',
            'practical_exam' => 'Practical Exam',
            'group_project' => 'Group Project',
            'research' => 'Research Paper',
        ];
    }

    public static function getProgrammingLanguages()
    {
        return [
            'PHP', 'Python', 'Java', 'JavaScript', 'C++', 'C#', 'Ruby', 
            'Go', 'Swift', 'Kotlin', 'TypeScript', 'Rust', 'SQL', 'HTML/CSS'
        ];
    }

    public static function getTechnologies()
    {
        return [
            'Laravel', 'React', 'Vue.js', 'Node.js', 'Django', 'Spring Boot',
            'MySQL', 'PostgreSQL', 'MongoDB', 'Redis', 'Docker', 'Git',
            'AWS', 'Azure', 'TensorFlow', 'Flutter', 'Angular', 'Express.js'
        ];
    }
}