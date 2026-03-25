<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SurveyResponse extends Model
{
    use SoftDeletes;
    
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'survey_reponse';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'weighing', 'comment', 'id_response', 'id_user'
    ];

    /**
     * 
     */
    public function getResponseAssociated()
    {
        return $this->belongsTo('App\Models\Response','id_response');
    }

    /**
     * 
     */
    public function getUserAssociated()
    {
        return $this->belongsTo('App\Models\User','id_user');
    }
}
