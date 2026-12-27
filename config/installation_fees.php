<?php

// Staff-only Installation fees page (/installation-fees and Admin -> Installation fees):
// JF's standard installation, testing and commissioning fee per complete hybrid PV system package,
// effective 5 Dec 2026. One rule for every system: a fee per watt of solar panels (kWp), in brackets
// like a tax table, so a bigger system always costs more to install but at a lower rate per watt.
// Package price = materials + fee, rounded to the nearest ₱1,000 (set on the website packages).
// The package price shown next to the fee is read live from the website package.
return [
    'effective' => '2026-12-05',
    'rule' => [
        // [up to this many kWp, ₱ per watt]; null = everything above the previous bracket.
        'brackets' => [
            [13, 19.0],
            [21, 16.5],
            [null, 10.0],
        ],
        'round_to' => 100,
    ],
    // Battery upgrade: adding 1 or 2 batteries to a system that is already installed, one fee for the job (not per battery).
    'battery_upgrade' => 25000,
    'packages' => [
        ['kw' => 6, 'slug' => '6kw-hybrid-pv-system', 'panels' => 14, 'kwp' => 9.1, 'batteries' => 1, 'fee' => 145600], // ₱16,000 per kWp (JF, 27 Dec 2026); package = Materials Only price + fee
        ['kw' => 6, 'slug' => '6kw-hybrid-pv-system-introductory', 'panels' => 10, 'kwp' => 6.5, 'batteries' => 1, 'fee' => 104000], // ₱16,000 per kWp (JF, 27 Dec 2026); package = Materials Only price + fee
        ['kw' => 8, 'slug' => '8kw-hybrid-pv-system-introductory', 'panels' => 12, 'kwp' => 7.8, 'batteries' => 1, 'fee' => 124800], // ₱16,000 per kWp (JF, 27 Dec 2026); package = Materials Only price + fee
        ['kw' => 8, 'slug' => '8kw-hybrid-pv-system', 'panels' => 16, 'kwp' => 10.4, 'batteries' => 1, 'fee' => 166400], // ₱16,000 per kWp (JF, 27 Dec 2026); package = Materials Only price + fee
        ['kw' => 10, 'slug' => '10kw-hybrid-pv-system-introductory', 'panels' => 16, 'kwp' => 10.4, 'batteries' => 1, 'fee' => 166400], // ₱16,000 per kWp (JF, 27 Dec 2026); package = Materials Only price + fee
        ['kw' => 10, 'slug' => '10kw-hybrid-pv-system', 'panels' => 20, 'kwp' => 13, 'batteries' => 2, 'fee' => 208000], // ₱16,000 per kWp (JF, 27 Dec 2026); package = Materials Only price + fee
        ['kw' => 12, 'slug' => '12kw-hybrid-pv-system-introductory', 'panels' => 20, 'kwp' => 13, 'batteries' => 2, 'fee' => 208000], // ₱16,000 per kWp (JF, 27 Dec 2026); package = Materials Only price + fee
        ['kw' => 12, 'slug' => '12kw-hybrid-pv-system', 'panels' => 27, 'kwp' => 17.55, 'batteries' => 3, 'fee' => 280800], // ₱16,000 per kWp (JF, 27 Dec 2026); package = Materials Only price + fee
        ['kw' => 16, 'slug' => '16kw-hybrid-pv-system-introductory', 'panels' => 24, 'kwp' => 15.6, 'batteries' => 2, 'fee' => 249600], // ₱16,000 per kWp (JF, 27 Dec 2026); package = Materials Only price + fee
        ['kw' => 16, 'slug' => '16kw-hybrid-pv-system', 'panels' => 32, 'kwp' => 20.8, 'batteries' => 3, 'fee' => 332800], // ₱16,000 per kWp (JF, 27 Dec 2026); package = Materials Only price + fee
        ['kw' => 18, 'slug' => '18kw-hybrid-pv-system-introductory', 'panels' => 30, 'kwp' => 19.5, 'batteries' => 3, 'fee' => 312000], // ₱16,000 per kWp (JF, 27 Dec 2026); package = Materials Only price + fee
        ['kw' => 18, 'slug' => '18kw-hybrid-pv-system', 'panels' => 40, 'kwp' => 26, 'batteries' => 4, 'fee' => 416000], // ₱16,000 per kWp (JF, 27 Dec 2026); package = Materials Only price + fee
    ],
];
