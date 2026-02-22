<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expert_person extends Model
{
    protected $table = 'expert_person';
    protected $fillable = ['fname', 'lname', 'description', 'community_id',];

    public function community()
    {
        return $this->belongsTo(Community::class, 'community_id');
    }
}
