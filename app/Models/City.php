<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class City extends Model
{
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'city_catalog';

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
    public function getStateAssociated()
    {
        return $this->belongsTo('App\Models\State','id_state');
    }

    /**
     * 
     */
    public function getGeneralData()
    {
        return $this->hasMany('App\Models\GeneralData','id_city');
    }
}
