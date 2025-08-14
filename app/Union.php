<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Union extends Model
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
}
