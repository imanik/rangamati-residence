<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use SoftDeletes;

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = ['deleted_at'];

    public function users() {
        return $this->hasMany('App\User');
    }
    public function district()
    {
        return $this->belongsTo('App\District');
    }
    public function notices()
    {
        return $this->hasMany('App\Notice', 'project_id');
    }
}
