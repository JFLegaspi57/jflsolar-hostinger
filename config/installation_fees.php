<?php

// Admin → Installation fees (staff only): JF's installation, testing and commissioning fee per
// complete hybrid PV system package, set 5 Dec 2026. One rule for every package:
// base fee + per solar panel + per battery after the first + extra for 12kW and up.
// "materials" = the Office Copy selling prices on 5 Dec 2026, with the "1 lot" items estimated the way
// Ayop's 8kW quotation (JFL-Q-20261204-03) lists them; "current" = the website price for the same set-up.
return [
    'as_of' => '2026-12-05',
    'rule' => [
        'base' => 100000,          // per site: assessment, design, enclosure and AC wiring, ATS, testing, commissioning, app set-up, handover
        'per_panel' => 5000,       // roof work: railings, L-feet, clamps, string wiring, PV cable runs, RSD
        'per_extra_battery' => 5000,
        'large_extra' => 20000,    // 12kW and up: two enclosures, two battery MCCBs, heavier cables, 2m cable tray
        'large_from_kw' => 12,
    ],
    'packages' => [
        ['kw' => 6, 'slug' => '6kw-hybrid-pv-system', 'panels' => 14, 'kwp' => 9.1, 'batteries' => 1, 'materials' => 295940, 'current' => 468100],
        ['kw' => 8, 'slug' => '8kw-hybrid-pv-system', 'panels' => 16, 'kwp' => 10.4, 'batteries' => 1, 'materials' => 330785, 'current' => 556400],
        ['kw' => 10, 'slug' => '10kw-hybrid-pv-system', 'panels' => 20, 'kwp' => 13, 'batteries' => 2, 'materials' => 474975, 'current' => 678000,
            'note' => 'Set with 2 batteries; current price = website 10kW package (₱573,000, 1 battery) + ₱105,000 for the second battery.'],
        ['kw' => 12, 'slug' => '12kw-hybrid-pv-system', 'panels' => 27, 'kwp' => 17.55, 'batteries' => 3, 'materials' => 669040, 'current' => 890800],
        ['kw' => 16, 'slug' => '16kw-hybrid-pv-system', 'panels' => 32, 'kwp' => 20.8, 'batteries' => 3, 'materials' => 774220, 'current' => 1150000],
        ['kw' => 18, 'slug' => '18kw-hybrid-pv-system', 'panels' => 40, 'kwp' => 26, 'batteries' => 4, 'materials' => 957600, 'current' => 1300000],
    ],
];
