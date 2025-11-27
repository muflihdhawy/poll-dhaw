<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

    protected $fillable = ['poll_id', 'question_text', 'order'];

    public function poll()
    {
        return $this->belongsTo(Poll::class);
    }

    public function options()
    {
        return $this->hasMany(QuestionOption::class)->orderBy('order');
    }

    // ACCESSOR untuk kompatibilitas dengan view yang menggunakan 'text'
    public function getTextAttribute()
    {
        return $this->question_text;
    }

    // RELATIONSHIP alias untuk kompatibilitas
    public function answers()
    {
        return $this->options();
    }
}