<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Area extends Model
{
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'area_catalog';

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
    public function getSubareas()
    {
        return $this->hasMany('App\Models\Subarea','id_area');
    }

    /**
     * 
     */
    public function getQuestions()
    {
        return $this->hasMany('App\Models\Question','id_area');
    }
}
