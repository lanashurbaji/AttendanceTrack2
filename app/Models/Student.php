<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Department;
use App\Models\Section;

class Student extends Model
{
    //مصفوفة بتحدد الحقول المسموح لـ Laravel تعبئتها
    protected $fillable = [
        'full_name',
        'university_id',
        'national_id',
        'birth_date',
        'phone',
        'email',
        'department_id',
        'academic_year',
        'photo',
        'status',
     // 'major',
      //'year',
];
//بتحدد نوع البيانات اللي Laravel يتعامل معه عند قراءة قيمة الحقل
protected $casts = [
   // 'year' => 'string',
        'birth_date' => 'date',
        'academic_year' => 'string',
];
 // الطالب يتبع لقسم واحد
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    // الطالب يمكن أن يسجل في عدة شعب
    public function sections()
    {
        return $this->belongsToMany(
            Section::class,
            'student_section',
            'student_id',
            'section_id'
        )->withPivot('registration_date');
}
}
