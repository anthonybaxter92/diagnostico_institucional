<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GeneralData extends Model
{
    use SoftDeletes;
    
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'general_data';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
            'name', 'business_name', 'rfc', 'recent_project', 'constitution_date', 'operation_start', 'comments', 'street', 'number', 'suburb', 'postal_code', 'office_phone', 'website', 'email', 'contact_name', 'contact_phone', 'contact_email', 'id_user', 'id_clasification', 'id_property_type', 'id_city', 'id_state', 'id_country'
    ];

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
    public function getClasificationAssociated()
    {
        return $this->belongsTo('App\Models\Clasification','id_clasification');
    }

    /**
     * 
     */
    public function getPropertyTypeAssociated()
    {
        return $this->belongsTo('App\Models\PropertyType','id_property_type');
    }

    /**
     * 
     */
    public function getCityAssociated()
    {
        return $this->belongsTo('App\Models\City','id_city');
    }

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
    public function getCountryAssociated()
    {
        return $this->belongsTo('App\Models\Country','id_country');
    }
}
