<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Country extends Model
{
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'country_catalog';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'status'
    ];

    /**
     * 
     */
    public function getStates()
    {
        return $this->hasMany('App\Models\State','id_country');
    }

    /**
     * 
     */
    public function getGeneralData()
    {
        return $this->hasMany('App\Models\GeneralData','id_city');
    }
}
