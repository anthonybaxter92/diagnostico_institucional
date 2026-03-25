<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Council extends Model
{
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'council';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'full_name', 'birthday', 'rfc', 'begin_date', 'end_date', 'id_user', 'id_position'
    ];

    /**
     * 
     */
    public function getUserAssociated()
    {
        return $this->belongsTo('App\Models\User','id_state');
    }

    /**
     * 
     */
    public function getPositionAssociated()
    {
        return $this->belongsTo('App\Models\State','id_position');
    }
}
