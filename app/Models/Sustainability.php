<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sustainability extends Model
{
    use SoftDeletes;
    
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'sustainability';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'benefactor', 'comments', 'annual_percentage', 'id_response', 'id_user', 'id_income_source'
    ];

    /**
     * 
     */
    public function getResponseAssociated()
    {
        return $this->belongsTo('App\Models\Reponse','id_response');
    }

    /**
     * 
     */
    public function getUserAssociated()
    {
        return $this->belongsTo('App\Models\User','id_user');
    }

    /**
     * 
     */
    public function getIncomeSourceAssociated()
    {
        return $this->belongsTo('App\Models\User','id_income_source');
    }
}
