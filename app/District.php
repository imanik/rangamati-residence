<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class District extends Model
{
    use SoftDeletes;

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = ['deleted_at'];

    public function offices()
    {
        return $this->hasMany('App\Office');
    }

    public function subdistricts()
    {
        return $this->hasMany('App\Subdistrict');
    }

    public function postoffices()
    {
        return $this->hasMany('App\PostOffice');
    }

    public function dc()
    {
        return $this->belongsTo('App\User', 'dc_id');
    }

    public function unions()
    {
        return $this->hasMany('App\Union');
    }

}
