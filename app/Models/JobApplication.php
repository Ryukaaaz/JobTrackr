<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    protected $fillable = [
        'user_id',
        'company_name',
        'position_title',
        'application_status',
        'application_date',
    ];

    //relastionship to User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
}
