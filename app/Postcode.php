<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Postcode extends Model
{

    use SoftDeletes;

    /**
    * The attributes that should be mutated to dates.
    *
    * @var array
    */
    protected $dates = ['deleted_at'];

    public function district()
    {
        return $this->belongsTo('App\District');
    }

    public function postoffice()
    {
        return $this->belongsTo('App\PostOffice');
    }
}
