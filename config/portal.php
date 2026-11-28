<?php

return [
    // Student portal: the first year after admission is free; then this fee (₹) per year keeps it open.
    'activation_fee' => (float) env('PORTAL_ACTIVATION_FEE', 500),
    'free_months' => (int) env('PORTAL_FREE_MONTHS', 12),
];
