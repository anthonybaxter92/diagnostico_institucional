<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AboutUs extends Model
{
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'about_us';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'mission', 'vision', 'values', 'brief_history', 'organization_awards', 'id_user'
    ];

    /**
     * Join each area to directions.
     */
    public function getUserAssociated()
    {
        return $this->belongsTo('App\Models\User','id_user');
    }

}
