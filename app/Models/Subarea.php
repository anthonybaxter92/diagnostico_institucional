<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subarea extends Model
{
    use SoftDeletes;
    
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'subarea_catalog';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'status', 'id_area'
    ];

    /**
     * 
     */
    public function getAreaAssociated()
    {
        return $this->belongsTo('App\Models\Area','id_area');
    }

    /**
     * 
     */
    public function getQuestions()
    {
        return $this->hasMany('App\Models\Question','id_subarea');
    }
}
