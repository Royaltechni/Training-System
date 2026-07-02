<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'school_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Role Checkers
    public function isSuperAdmin() { return $this->role === 'super_admin'; }
    public function isTrainer() { return $this->role === 'trainer'; }
    public function isSchoolAdmin() { return $this->role === 'school_admin'; }
    public function isTeacher() { return $this->role === 'teacher'; }

    // Dynamic Permission Checker
    public function hasPermission($permissionName)
    {
        if ($this->isSuperAdmin()) {
            return true;
        }
        
        // Check the database permissions table
        $perm = \App\Models\Permission::where('role', $this->role)
            ->where('permission_name', $permissionName)
            ->first();
            
        // If defined, return its status. Otherwise, default to true for basic actions
        return $perm ? (bool)$perm->is_enabled : true;
    }

    // Relationships
    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function assignedCourses()
    {
        return $this->belongsToMany(Course::class, 'course_user');
    }

    public function managedCourses()
    {
        return $this->hasMany(Course::class, 'trainer_id');
    }

    public function progress()
    {
        return $this->hasMany(CourseProgress::class);
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }
}
