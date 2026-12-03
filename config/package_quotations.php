<?php

/*
 * Downloadable quotations for complete packages, by package slug.
 * The package price, inclusions, exclusions and warranty come live from the package;
 * this file only lists the itemized materials (quantity and unit, no unit prices).
 * Counts follow JF's BOM rules: railings 1.5 per panel, L-feet 3 per railing,
 * mid clamps 3 per panel, end clamps 4 per string, MC4 2 pairs per string plus spares,
 * 1 DC MCB + 1 DC SPD per string, 1 battery MCCB and 1 enclosure for 6–10kW.
 */
return [
    '6kw-hybrid-pv-system' => [
        'subject' => '6kW Hybrid Solar PV System with 16.5kWh Battery ESS (Complete Package)',
        'reference' => '6kW GoodWe hybrid inverter · 14 × Jinko 650W (9.1kWp) · 1 × ATE 16.5kWh battery · supply, installation & commissioning',
        'sections' => [
            'Main Components' => [
                ['GoodWe 6kW Single Phase Hybrid Inverter (GW6000-ES-C10)', 'with FREE CT sensor', 1, 'unit'],
                ['Jinko Solar 650W Bifacial N-Type Solar Panel (JKM650N-66QL6-BDV)', '14 panels = 9.1kWp', 14, 'pcs'],
                ['Alltopelec (ATE) 16.5kWh LiFePO4 Battery (324Ah, 51.2V)', '', 1, 'unit'],
            ],
            'Safety Devices' => [
                ['Projoy Rapid Shutdown Device (RSD), 2 strings', 'with push button', 1, 'set'],
                ['DC MCB, 2-pole', '1 per string', 2, 'pcs'],
                ['DC SPD', '1 per string', 2, 'pcs'],
                ['DC MCCB for the battery', '', 1, 'pc'],
                ['AC MCB, grid input', '', 1, 'pc'],
                ['AC SPD, grid input', '', 1, 'pc'],
                ['AC MCB, backup output', '', 1, 'pc'],
                ['Automatic Transfer Switch (ATS)', '', 1, 'pc'],
            ],
            'Mounting System (Jinlai)' => [
                ['Railing', '1.5 per panel', 21, 'pcs'],
                ['L-Foot', '3 per railing', 63, 'pcs'],
                ['Mid Clamp', '3 per panel', 42, 'pcs'],
                ['End Clamp', '4 per string', 8, 'pcs'],
                ['Splice connectors and ground lugs', '', 1, 'lot'],
            ],
            'Cables & Wires' => [
                ['PV Cable 6mm², red and black', '', 1, 'lot'],
                ['MC4 Connector', '2 pairs per string + spares', 6, 'pairs'],
                ['Battery Cables with lugs', '', 1, 'set'],
                ['AC Wires (THHN) and grounding wire', '', 1, 'lot'],
            ],
            'Accessories' => [
                ['Powder-Coated Metal Enclosure Box', 'for all DC and AC safety devices and the ATS', 1, 'pc'],
                ['Hinged-Type Cable Tray, 1.4m', '', 1, 'pc'],
                ['Grounding Rod with clamp', '', 1, 'set'],
                ['Conduits, cable glands, DIN rail and fittings', '', 1, 'lot'],
            ],
            'Services' => [
                ['Installation, testing and commissioning', '', 1, 'lot'],
            ],
        ],
        'number' => 'W06',
    ],

    // The other complete packages: their BOM comes from the package's Components field
    // (and the visitor's Customize choices); only the subject, reference and number are set here.
    '8kw-hybrid-pv-system' => [
        'subject' => '8kW Hybrid Solar PV System with 16.5kWh Battery ESS (Complete Package)',
        'reference' => '8kW GoodWe hybrid inverter · 16 × Jinko 650W (10.4kWp) · 1 × ATE 16.5kWh battery · supply, installation & commissioning',
        'sections' => [],
        'number' => 'W08',
    ],
    '10kw-hybrid-pv-system' => [
        'subject' => '10kW Hybrid Solar PV System with 16.5kWh Battery ESS (Complete Package)',
        'reference' => '10kW GoodWe hybrid inverter · 20 × Jinko 650W (13kWp) · 1 × ATE 16.5kWh battery · supply, installation & commissioning',
        'sections' => [],
        'number' => 'W10',
    ],
    '12kw-hybrid-pv-system' => [
        'subject' => '12kW Hybrid Solar PV System with 49.5kWh Battery ESS (Complete Package)',
        'reference' => '12kW GoodWe hybrid inverter · 27 × Jinko 650W (17.55kWp) · 3 × ATE 16.5kWh batteries · supply, installation & commissioning',
        'sections' => [],
        'number' => 'W12',
    ],
    '16kw-hybrid-pv-system' => [
        'subject' => '16kW Hybrid Solar PV System with 49.5kWh Battery ESS (Complete Package)',
        'reference' => '16kW hybrid inverter · 32 × Jinko 650W (20.8kWp) · 3 × ATE 16.5kWh batteries · supply, installation & commissioning',
        'sections' => [],
        'number' => 'W16',
    ],
    '18kw-hybrid-pv-system' => [
        'subject' => '18kW Hybrid Solar PV System with 66kWh Battery ESS (Complete Package)',
        'reference' => '18kW hybrid inverter · 40 × Jinko 650W (26kWp) · 4 × ATE 16.5kWh batteries · supply, installation & commissioning',
        'sections' => [],
        'number' => 'W18',
    ],
    // Equipment bundles (supply only, pickup price): the items listed here are the whole quotation.
    '6kw-duo-package-combo' => [
        'subject' => '6kW Duo Package Combo: GoodWe Hybrid Inverter and GoodWe Battery (Equipment Only)',
        'reference' => 'GoodWe GW6000-ES-C10 6kW hybrid inverter · GoodWe Lynx A G4 16.1kWh battery · equipment only, pickup',
        'sections' => [
            'Main Components' => [
                ['GoodWe 6kW Single Phase Hybrid Inverter (GW6000-ES-C10)', '', 1, 'unit'],
                ['GoodWe Lynx A G4 16kWh LiFePO4 Battery (GW16.1-BAT-LV-G10)', '16.1kWh', 1, 'unit'],
            ],
        ],
        'number' => 'D06',
    ],
];
