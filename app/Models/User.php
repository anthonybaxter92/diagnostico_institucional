<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password', 'institution', 'phonenumber', 'status', 'role'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * 
     */
    public function getGeneralData()
    {
        return $this->hasMany('App\Models\GeneralData','id_user');
    }

    /**
     * 
     */
    public function getAboutUs()
    {
        return $this->hasMany('App\Models\AboutUs','id_user');
    }

    /**
     * 
     */
    public function getSustainabilities()
    {
        return $this->hasMany('App\Models\Sustainability','id_user');
    }

    /**
     * 
     */
    public function getSurveyResponses()
    {
        return $this->hasMany('App\Models\SurveyResponse','id_user');
    }

    /**
     * 
     */
    public function getCouncil()
    {
        return $this->hasMany('App\Models\Council','id_user');
    }

    /**
     * 
     */
    public function getUserDoc()
    {
        return $this->hasMany('App\Models\UserDoc','id_user');
    }
}
