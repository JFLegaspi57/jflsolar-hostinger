<?php

// Staff-only Installation fees page (/installation-fees and Admin -> Installation fees):
// JF's standard installation, testing and commissioning fee per complete hybrid PV system package,
// effective 5 Dec 2026. One rule for every package:
// base fee + per solar panel + per battery after the first + extra for 12kW and up.
// The package price shown next to it is read live from the website package.
return [
    'effective' => '2026-12-05',
    'rule' => [
        'base' => 100000,          // per site: assessment, design, enclosure and AC wiring, ATS, testing, commissioning, app set-up, handover
        'per_panel' => 5000,       // roof work: railings, L-feet, clamps, string wiring, PV cable runs, RSD
        'per_extra_battery' => 5000,
        'large_extra' => 20000,    // 12kW and up: two enclosures, two battery MCCBs, heavier cables, 2m cable tray
        'large_from_kw' => 12,
    ],
    // Battery upgrade: adding 1 or 2 batteries to a system that is already installed, one fee for the job (not per battery).
    'battery_upgrade' => 25000,
    'packages' => [
        ['kw' => 6, 'slug' => '6kw-hybrid-pv-system', 'panels' => 14, 'kwp' => 9.1, 'batteries' => 1],
        ['kw' => 8, 'slug' => '8kw-hybrid-pv-system', 'panels' => 16, 'kwp' => 10.4, 'batteries' => 1],
        ['kw' => 10, 'slug' => '10kw-hybrid-pv-system', 'panels' => 20, 'kwp' => 13, 'batteries' => 2],
        ['kw' => 12, 'slug' => '12kw-hybrid-pv-system', 'panels' => 27, 'kwp' => 17.55, 'batteries' => 3],
        ['kw' => 16, 'slug' => '16kw-hybrid-pv-system', 'panels' => 32, 'kwp' => 20.8, 'batteries' => 3,
            // Set by JF (5 Dec 2026): package price ₱1,150,000 → fee = price − materials (₱774,220), rounded.
            'fee' => 376000, 'note' => 'Fee set from the ₱1,150,000 package price, not the rule'],
        ['kw' => 18, 'slug' => '18kw-hybrid-pv-system', 'panels' => 40, 'kwp' => 26, 'batteries' => 4],
    ],
];
