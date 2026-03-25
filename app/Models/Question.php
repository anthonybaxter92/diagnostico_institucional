<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Question extends Model
{
    use SoftDeletes;
    
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'question';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'status', 'id_area', 'id_subarea'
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
    public function getSubareaAssociated()
    {
        return $this->belongsTo('App\Models\Subarea','id_subarea');
    }

    /**
     * 
     */
    public function getResponses()
    {
        return $this->hasMany('App\Models\Response','id_question');
    }
}
