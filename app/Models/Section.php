<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Course;
use App\Models\User;
use App\Models\Semester;
use App\Models\Student;

class Section extends Model
{
    // الجدول يحتوي created_at فقط ولا يحتوي updated_at
    const UPDATED_AT = null;

    protected $fillable = [
        'section_name',
        'course_id',
        'instructor_id',
        'semester_id',
        'capacity',
    ];

    // الشعبة تتبع لمادة واحدة
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    // الشعبة لها مدرس واحد
    public function instructor()
    {//instructor_idمن جدول المستخدمين
        return $this->belongsTo(User::class, 'instructor_id');
    }

    // الشعبة تتبع لفصل دراسي واحد
    public function semester()
    {
        return $this->belongsTo(Semester::class);
    }

    //والطالب ينتمي لعدة شعب                الشعبة تضم عدة طلاب
    public function students()
    {
        return $this->belongsToMany(
            Student::class,
            'student_section',
            'section_id',
            'student_id'
        )->withPivot('registration_date');
    }
}
