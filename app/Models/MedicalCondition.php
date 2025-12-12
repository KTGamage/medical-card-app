<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedicalCondition extends Model
{
    use HasFactory;

    protected $fillable=[
        'user_id',
        'condition_name',
        'description'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
