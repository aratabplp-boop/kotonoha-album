<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Speaker extends Model
{
    protected $fillable = [
        'name',
        'role',
        'icon_path',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kotonohasAsInterviewer()
    {
        return $this->hasMany(Kotonoha::class, 'interviewer_id');
    }

    public function kotonohasAsInterviewee()
    {
        return $this->hasMany(Kotonoha::class, 'interviewee_id');
    }
}
