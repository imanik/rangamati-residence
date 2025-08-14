<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Certificate extends Model
{
    use SoftDeletes;

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = ['deleted_at'];

    public function office()
    {
        return $this->belongsTo('App\Office');
    }

    public function union()
    {
        return $this->belongsTo('App\Union');
    }

    public function postCodeNo()
    {
        return $this->belongsTo('App\Postcode', 'postcode');
    }
    public function project()
    {
        return $this->belongsTo('App\Project');
    }
}
