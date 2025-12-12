<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersonalInformation extends Model
{
    use HasFactory;

    protected $fillable =[
        'user_id',
        'title',
        'fullname',
        'gender',
        'date_of_birth',
        'address',
        'blood_group'
    ];

    protected $casts=[
        'date_of_birth' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
