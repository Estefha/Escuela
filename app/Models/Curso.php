<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Curso extends Model
{
    use SoftDeletes, HasFactory;

    protected $table = 'cursos';

    protected $fillable = [
        'grade',
        'instructor_asigned',
        'student_representative',
        'student_count',
    ];

}
