<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserDoc extends Model
{
    use SoftDeletes;
    
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'user_doc';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'file_name', 'doc_name', 'comments', 'doc_type', 'byte_doc', 'id_user', 'id_document'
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
    public function getDocumentAssociated()
    {
        return $this->belongsTo('App\Models\Document','id_document');
    }
}
