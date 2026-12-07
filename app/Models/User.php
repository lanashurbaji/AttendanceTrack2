<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // الحقول المسموح تخزينها للمستخدم
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
    ];

    // الحقول التي لا نعرضها
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // أنواع البيانات
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}