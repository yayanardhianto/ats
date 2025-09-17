<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'applicant_id',
        'job_vacancy_id',
        'test_session_id',
        'status',
        'notes',
        'test_sent_at',
        'test_completed_at',
        'test_score',
        'whatsapp_message',
    ];

    protected $casts = [
        'test_sent_at' => 'datetime',
        'test_completed_at' => 'datetime',
    ];

    public function applicant(): BelongsTo
    {
        return $this->belongsTo(Applicant::class);
    }

    public function jobVacancy(): BelongsTo
    {
        return $this->belongsTo(JobVacancy::class);
    }

    public function testSession(): BelongsTo
    {
        return $this->belongsTo(TestSession::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'pending' => 'warning',
            'sent' => 'info',
            'check' => 'primary',
            'short_call' => 'success',
            'group_interview' => 'success',
            'test_psychology' => 'info',
            'ojt' => 'warning',
            'final_interview' => 'primary',
            'sent_offering_letter' => 'success',
            'onboard' => 'success',
            'rejected' => 'danger',
            'rejected_by_applicant' => 'danger',
            default => 'secondary'
        };
    }

    public function getStatusTextAttribute(): string
    {
        return match($this->status) {
            'pending' => 'Pending',
            'sent' => 'Test Screening',
            'check' => 'Check',
            'short_call' => 'Short Call',
            'group_interview' => 'Group Interview',
            'test_psychology' => 'Test Psychology',
            'ojt' => 'OJT',
            'final_interview' => 'Final Interview',
            'sent_offering_letter' => 'Sent Offering Letter',
            'onboard' => 'Onboard',
            'rejected' => 'Rejected',
            'rejected_by_applicant' => 'Rejected by Applicant',
            default => 'Unknown'
        };
    }
}
