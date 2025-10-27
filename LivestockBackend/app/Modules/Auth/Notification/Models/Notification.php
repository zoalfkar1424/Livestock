<?php

namespace App\Modules\Auth\Notification\Models;

use App\Modules\Auth\Admin\Models\Admin;
use App\Modules\Auth\User\Models\User;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;

class Notification extends Authenticatable
{
  use HasFactory, Notifiable, HasApiTokens;

  /**
   * The attributes that are mass assignable.
   *
   * @var string[]
   */
  protected $fillable = [
    'title', 'body'
  ];

  public function created_by()
  {
    return $this->belongsTo(Admin::class, 'created_by_id');
  }

  public function responsibles()
  {
    return $this->belongsToMany(User::class, 'users_vs_notifications', 'notification_id', 'user_id');
  }
}
