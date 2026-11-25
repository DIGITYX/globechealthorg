<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdmissionAcademicDetails extends Model
{
    use HasFactory;
    public $table = 'admission_academicdetails';
    protected $fillable = [
        'application_no', 'last_qualification', 'class_tenth', 'class_tenth_percentage', 'class_tenth_board_council',
        'class_twelveth', 'class_twelveth_percentage', 'class_twelveth_board_council', 'diploma', 'diploma_percentage', 'diploma_board_council',
        'master', 'master_percentage', 'master_board_council',
        // Columns of the printed form's "Academic Qualification" table.
        'class_tenth_school', 'class_tenth_passing', 'class_tenth_marks',
        'class_twelveth_school', 'class_twelveth_passing', 'class_twelveth_marks',
        'diploma_school', 'diploma_passing', 'diploma_marks',
        'master_school', 'master_passing', 'master_marks',
        'professional_name', 'professional_school', 'professional_board_council', 'professional_passing', 'professional_marks', 'professional_percentage',
        'others_name', 'others_school', 'others_board_council', 'others_passing', 'others_marks', 'others_percentage',
        'professional_document', 'experience_document',
    ];

    /**
     * Rows of the printed form's qualification table, in its order. Rows the
     * applicant left empty are skipped.
     */
    public function qualificationRows(): array
    {
        $rows = [
            ['Std. 10th', 'class_tenth', 'class_tenth_board_council', 'class_tenth_percentage'],
            ['Std. 12th', 'class_twelveth', 'class_twelveth_board_council', 'class_twelveth_percentage'],
            ['Graduation / Diploma', 'diploma', 'diploma_board_council', 'diploma_percentage'],
            ['Post Graduation', 'master', 'master_board_council', 'master_percentage'],
            ['Professional', 'professional', 'professional_board_council', 'professional_percentage'],
            ['Others', 'others', 'others_board_council', 'others_percentage'],
        ];

        $out = [];
        foreach ($rows as [$label, $p, $board, $pct]) {
            $row = [
                'label' => $label,
                'name' => in_array($p, ['professional', 'others'], true) ? $this->{$p . '_name'} : null,
                'school' => $this->{$p . '_school'},
                'board' => $this->{$board},
                'passing' => self::formatPassing($this->{$p . '_passing'}),
                'marks' => $this->{$p . '_marks'},
                'percentage' => $this->{$pct},
            ];
            if (collect($row)->except('label')->filter(fn ($v) => $v !== null && $v !== '')->isNotEmpty()) {
                $out[] = $row;
            }
        }

        return $out;
    }

    /** "2019-03" → "March 2019". */
    public static function formatPassing(?string $value): ?string
    {
        if (!$value) {
            return null;
        }
        try {
            return \Illuminate\Support\Carbon::createFromFormat('Y-m', $value)->format('F Y');
        } catch (\Throwable $e) {
            return $value;
        }
    }

    public function onlineApplication()
    {
        return $this->belongsTo(OnlineApplication::class, 'application_no', 'online_applicant_applicstion_no');
    }
}
