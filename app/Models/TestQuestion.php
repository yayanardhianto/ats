<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestQuestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'question_text',
        'question_image',
        'question_type',
        'points',
        'order'
    ];

    protected $casts = [
        'points' => 'integer',
        'order' => 'integer',
    ];

    public function packages()
    {
        return $this->belongsToMany(TestPackage::class, 'test_package_question', 'test_question_id', 'test_package_id')
                    ->withPivot('order')
                    ->orderBy('test_package_question.order');
    }

    // Keep the old relationship for backward compatibility
    public function package()
    {
        return $this->belongsTo(TestPackage::class, 'package_id');
    }

    public function options()
    {
        return $this->hasMany(TestQuestionOption::class, 'question_id')->orderBy('order');
    }

    public function answers()
    {
        return $this->hasMany(TestAnswer::class, 'question_id');
    }

    public function getImageUrlAttribute()
    {
        if ($this->question_image) {
            return asset('storage/' . $this->question_image);
        }
        return null;
    }

    public function isMultipleChoice()
    {
        return $this->question_type === 'multiple_choice';
    }

    public function isEssay()
    {
        return $this->question_type === 'essay';
    }

    public function isScale()
    {
        return $this->question_type === 'scale';
    }

    public function isVideoRecord()
    {
        return $this->question_type === 'video_record';
    }
}