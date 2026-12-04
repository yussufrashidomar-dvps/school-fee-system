<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    //
    protected $fillable = [
        'student_id',
        'receipt_number',
        'amount',
        'bank_name',
        'status',
    ];
    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
