<?php

namespace App\Modules\Auth\User\Models;

use App\Modules\Animal\Models\Animal;
use App\Modules\Auth\Admin\Models\Admin;
use App\Modules\Auth\Notification\Models\Notification;
use App\Modules\Governorate\Models\Governorate;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use Spatie\Permission\Models\Role;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'fname',
        'mname',
        'lname',
        'email',
        'phone',
        'password',
        'fcm_token',
        'created_by',
        'address',
        'image',
        'mobile',
        'national_number',
        'revision_key',
        'governorate_id',
        'is_viewer',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    protected $appends = [
    ];

    public function created_by()
    {
        return $this->belongsTo(Admin::class, 'created_by_id');
    }

    public function updated_by()
    {
        return $this->belongsToMany(Admin::class, 'updated_by_id');
    }

    public function notifications()
    {
        return $this->belongsToMany(Notification::class, 'users_vs_notifications', 'user_id', 'notification_id');
    }

    public function animals()
    {
        return $this->hasMany(Animal::class);
    }

    public function governorate()
    {
        return $this->belongsTo(Governorate::class, 'governorate_id', 'Id');
    }
}
