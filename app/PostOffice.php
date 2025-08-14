<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PostOffice extends Model
{
    use SoftDeletes;

    /**
    * The attributes that should be mutated to dates.
    *
    * @var array
    */
    protected $dates = ['deleted_at'];


    public function subdistrict()
    {
        return $this->belongsTo('App\Subdistrict');
    }

    public function district()
    {
        return $this->belongsTo('App\District');
    }

    public function postcodes()
    {
        return $this->hasMany('App\Postcode', 'postoffice_id');
    }
}
