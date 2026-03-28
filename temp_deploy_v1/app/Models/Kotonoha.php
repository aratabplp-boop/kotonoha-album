<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kotonoha extends Model
{
    protected $fillable = [
        'user_id',
        'room_type',
        'interviewer_id',
        'interviewee_id',
        'audio_path',
        'transcription_json',
        'award_name',
        'award_comment',
        'is_active',
        'is_favorite',
    ];

    protected $casts = [
        'transcription_json' => 'array',
        'is_active' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function interviewer()
    {
        return $this->belongsTo(Speaker::class, 'interviewer_id');
    }

    public function interviewee()
    {
        return $this->belongsTo(Speaker::class, 'interviewee_id');
    }
}
