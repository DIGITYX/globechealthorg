<?php

/**
 * Single source of truth for the Document Authentication system
 * (docs/DOCUMENT_AUTHENTICATION_SYSTEM.md).
 *
 * Nothing in this file changes document CONTENT — it only maps the logical
 * section + document type to the 2-letter codes that make up an
 * Authentication No. (`SS DD YY XXXXXX`).
 */
return [

    /*
    |--------------------------------------------------------------------------
    | Issuer/section codes (characters 1-2 of the Auth No.)
    |--------------------------------------------------------------------------
    | key     → the logical student_section stored on the registry row.
    | org_code→ organisation abbreviation used in the Document Serial No.
    |           Historical issuer names are preserved (RA docs keep RAHSC).
    */
    'sections' => [
        'RA' => [
            'code' => 'RA',
            'key' => 'old',
            'label' => 'Old Students',
            'organisation' => 'Rural Allied Healthcare Skill Council of India',
            'org_code' => 'RAHSC',
        ],
        'G2' => [
            'code' => 'G2',
            'key' => '22_26',
            'label' => '2022-2026 Students',
            'organisation' => 'Globe Allied Healthcare Skill Council',
            'org_code' => 'GAHSC',
        ],
        'GN' => [
            'code' => 'GN',
            'key' => 'new',
            'label' => 'New Students',
            'organisation' => 'Globe Allied Healthcare Skill Council',
            'org_code' => 'GAHSC',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Document master codes (characters 3-4 of the Auth No.)
    |--------------------------------------------------------------------------
    */
    'documents' => [
        'TR' => 'Transcript',
        'LR' => 'LOR',
        'MI' => 'MOI',
        'MG' => 'Migration',
        'CM' => 'Consolidated Marksheet',
        'PC' => 'Provisional Certificate',
        'CC' => 'Character Certificate',
        'BC' => 'Bonafide Certificate',
        'TC' => 'Transfer Certificate',
        'CT' => 'Course Completion Certificate',
        'AT' => 'Attendance Certificate',
        'DF' => 'Document Fee',
        'DP' => 'Duplicate',
    ],

    /*
    |--------------------------------------------------------------------------
    | Formatting
    |--------------------------------------------------------------------------
    */
    'auth_no_length' => 12,
    'random_suffix_length' => 6,
    'serial_year_pad' => 6,

    /*
    |--------------------------------------------------------------------------
    | Public verify URL — the QR encodes {base}/{auth_no}
    |--------------------------------------------------------------------------
    | Defaults to the production origin so printed/scan-able codes always
    | resolve on the public site, regardless of the environment that minted
    | them. Override with DOCUMENT_VERIFY_URL when needed.
    */
    'verify_url_base' => rtrim((string) env(
        'DOCUMENT_VERIFY_URL',
        rtrim((string) env('APP_URL', 'https://globechealth.ac.in'), '/') . '/verify'
    ), '/'),
];
