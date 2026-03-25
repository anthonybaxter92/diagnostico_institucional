<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class State extends Model
{
    use SoftDeletes;
    
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'state_catalog';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'status', 'id_country'
    ];

    /**
     * 
     */
    public function getCities()
    {
        return $this->hasMany('App\Models\City','id_city');
    }

    /**
     * 
     */
    public function getCountryAssociated()
    {
        return $this->belongsTo('App\Models\Country','id_country');
    }
}
