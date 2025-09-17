<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestPackage extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'duration_minutes',
        'total_questions',
        'passing_score',
        'show_score_to_user',
        'is_active',
        'applicant_flow_order',
        'is_applicant_flow',
        'is_screening_test'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'show_score_to_user' => 'boolean',
        'duration_minutes' => 'integer',
        'total_questions' => 'integer',
        'passing_score' => 'integer',
        'applicant_flow_order' => 'integer',
        'is_applicant_flow' => 'boolean',
        'is_screening_test' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function category()
    {
        return $this->belongsTo(TestCategory::class, 'category_id');
    }

    public function questions()
    {
        return $this->belongsToMany(TestQuestion::class, 'test_package_question', 'test_package_id', 'test_question_id')
                    ->withPivot('order')
                    ->orderBy('test_package_question.order');
    }

    // Keep the old relationship for backward compatibility
    public function directQuestions()
    {
        return $this->hasMany(TestQuestion::class, 'package_id')->orderBy('order');
    }

    public function sessions()
    {
        return $this->hasMany(TestSession::class, 'package_id');
    }

    public function getDurationFormattedAttribute()
    {
        $hours = floor($this->duration_minutes / 60);
        $minutes = $this->duration_minutes % 60;
        
        if ($hours > 0) {
            return $hours . ' jam ' . $minutes . ' menit';
        }
        
        return $minutes . ' menit';
    }

    // Applicant Flow Methods
    public function isScreeningTest()
    {
        return $this->is_screening_test;
    }

    public function isApplicantFlowTest()
    {
        return $this->is_applicant_flow;
    }

    public function getApplicantFlowOrder()
    {
        return $this->applicant_flow_order;
    }
}