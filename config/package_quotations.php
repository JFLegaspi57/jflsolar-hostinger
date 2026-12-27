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
        'subject' => '6kW Hybrid Solar PV System with 16kWh Battery ESS (Full Package)',
        'reference' => 'GoodWe GW6000-ES-C10 6kW hybrid inverter · 14 × Jinko 650W (9.1kWp) · 1 × GoodWe Lynx A G4 16kWh battery · supply, installation & commissioning',
        'sections' => [],
        'number' => 'W06',
        'subtotals' => true,   // section subtotals, materials subtotal and installation fee (JF, 27 Dec 2026)
    ],

    // The introductory 6kW package (10 panels): its BOM comes from the package's Components field.
    '6kw-hybrid-pv-system-introductory' => [
        'subject' => '6kW Hybrid Solar PV System with 16.5kWh Battery ESS (Introductory Package)',
        'reference' => '6kW GoodWe hybrid inverter · 10 × Jinko 650W (6.5kWp) · 1 × ATE 16.5kWh battery · supply, installation & commissioning',
        'sections' => [],
        'number' => 'W06I',
        'subtotals' => true,   // show the section subtotals, materials subtotal and installation fee (JF, 27 Dec 2026)
    ],

    '8kw-hybrid-pv-system-introductory' => [
        'subject' => '8kW Hybrid Solar PV System with 16.5kWh Battery ESS (Introductory Package)',
        'reference' => '8kW GoodWe hybrid inverter · 12 × Jinko 650W (7.8kWp) · 1 × ATE 16.5kWh battery · supply, installation & commissioning',
        'sections' => [],
        'number' => 'W08I',
        'subtotals' => true,
    ],
    '10kw-hybrid-pv-system-introductory' => [
        'subject' => '10kW Hybrid Solar PV System with 16.5kWh Battery ESS (Introductory Package)',
        'reference' => '10kW GoodWe hybrid inverter · 16 × Jinko 650W (10.4kWp) · 1 × ATE 16.5kWh battery · supply, installation & commissioning',
        'sections' => [],
        'number' => 'W10I',
        'subtotals' => true,
    ],
    '12kw-hybrid-pv-system-introductory' => [
        'subject' => '12kW Hybrid Solar PV System with 33kWh Battery ESS (Introductory Package)',
        'reference' => '12kW GoodWe hybrid inverter · 20 × Jinko 650W (13kWp) · 2 × ATE 16.5kWh batteries · supply, installation & commissioning',
        'sections' => [],
        'number' => 'W12I',
        'subtotals' => true,
    ],
    '16kw-hybrid-pv-system-introductory' => [
        'subject' => '16kW Hybrid Solar PV System with 33kWh Battery ESS (Introductory Package)',
        'reference' => 'Solis S6-EH1P16K03 16kW hybrid inverter · 24 × Jinko 650W (15.6kWp) · 2 × ATE 16.5kWh batteries · supply, installation & commissioning',
        'sections' => [],
        'number' => 'W16I',
        'subtotals' => true,
    ],
    '18kw-hybrid-pv-system-introductory' => [
        'subject' => '18kW Hybrid Solar PV System with 48kWh Battery ESS (Introductory Package)',
        'reference' => 'Solis S6-EH1P18K03 18kW hybrid inverter · 30 × Jinko 650W (19.5kWp) · 3 × Dyness 16kWh batteries · supply, installation & commissioning',
        'sections' => [],
        'number' => 'W18I',
        'subtotals' => true,
    ],

    // The other complete packages: their BOM comes from the package's Components field
    // (and the visitor's Customize choices); only the subject, reference and number are set here.
    '8kw-hybrid-pv-system' => [
        'subject' => '8kW Hybrid Solar PV System with 16kWh Battery ESS (Full Package)',
        'reference' => 'GoodWe GW8000-ES-C10 8kW hybrid inverter · 16 × Jinko 650W (10.4kWp) · 1 × GoodWe Lynx A G4 16kWh battery · supply, installation & commissioning',
        'sections' => [],
        'number' => 'W08',
        'subtotals' => true,
    ],
    '10kw-hybrid-pv-system' => [
        'subject' => '10kW Hybrid Solar PV System with 32kWh Battery ESS (Full Package)',
        'reference' => 'GoodWe GW10000-ES-C10 10kW hybrid inverter · 20 × Jinko 650W (13kWp) · 2 × GoodWe Lynx A G4 16kWh batteries · supply, installation & commissioning',
        'sections' => [],
        'number' => 'W10',
        'subtotals' => true,
    ],
    '12kw-hybrid-pv-system' => [
        'subject' => '12kW Hybrid Solar PV System with 48kWh Battery ESS (Full Package)',
        'reference' => 'GoodWe GW12000-ES-C10 12kW hybrid inverter · 27 × Jinko 650W (17.55kWp) · 3 × GoodWe Lynx A G4 16kWh batteries · supply, installation & commissioning',
        'sections' => [],
        'number' => 'W12',
        'subtotals' => true,
    ],
    '16kw-hybrid-pv-system' => [
        'subject' => '16kW Hybrid Solar PV System with 48kWh Battery ESS (Full Package)',
        'reference' => 'GoodWe GW16K-ES-G30 16kW hybrid inverter · 32 × Jinko 650W (20.8kWp) · 3 × GoodWe Lynx A G4 16kWh batteries · supply, installation & commissioning',
        'sections' => [],
        'number' => 'W16',
        'subtotals' => true,
    ],
    '18kw-hybrid-pv-system' => [
        'subject' => '18kW Hybrid Solar PV System with 64kWh Battery ESS (Full Package)',
        'reference' => 'Solis S6-EH1P18K03 18kW hybrid inverter · 40 × Jinko 650W (26kWp) · 4 × Dyness 16kWh batteries · supply, installation & commissioning',
        'sections' => [],
        'number' => 'W18',
        'subtotals' => true,
    ],
    // Equipment bundles (supply only, pickup price): the items listed here are the whole quotation.
    // The 6kW DIY Kit (materials only, fixed parts): its BOM comes from the package's Components field.
    '6kw-hybrid-solar-pv-diy-kit' => [
        'subject' => '6kW Hybrid Solar PV DIY Kit (Materials Only)',
        'reference' => 'GoodWe GW6000-ES-C10 6kW hybrid inverter · 10 × Jinko 650W (6.5kWp) · GoodWe Lynx A G4 16.1kWh battery · supply only, pickup',
        'sections' => [],
        'number' => 'K06',
    ],
    '8kw-hybrid-solar-pv-diy-kit' => [
        'subject' => '8kW Hybrid Solar PV DIY Kit (Materials Only)',
        'reference' => 'GoodWe GW8000-ES-C10 8kW hybrid inverter · 12 × Jinko 650W (7.8kWp) · GoodWe Lynx A G4 16.1kWh battery · supply only, pickup',
        'sections' => [],
        'number' => 'K08',
    ],
    '10kw-hybrid-solar-pv-diy-kit' => [
        'subject' => '10kW Hybrid Solar PV DIY Kit (Materials Only)',
        'reference' => 'GoodWe GW10K-ES-C10 10kW hybrid inverter · 16 × Jinko 650W (10.4kWp) · GoodWe Lynx A G4 16.1kWh battery · supply only, pickup',
        'sections' => [],
        'number' => 'K10',
    ],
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
    '8kw-duo-package-combo' => [
        'subject' => '8kW Duo Package Combo: GoodWe Hybrid Inverter and GoodWe Battery (Equipment Only)',
        'reference' => 'GoodWe GW8000-ES-C10 8kW hybrid inverter · GoodWe Lynx A G4 16.1kWh battery · equipment only, pickup',
        'sections' => [
            'Main Components' => [
                ['GoodWe 8kW Single Phase Hybrid Inverter (GW8000-ES-C10)', '', 1, 'unit'],
                ['GoodWe Lynx A G4 16kWh LiFePO4 Battery (GW16.1-BAT-LV-G10)', '16.1kWh', 1, 'unit'],
            ],
        ],
        'number' => 'D08',
    ],
    '10kw-duo-package-combo' => [
        'subject' => '10kW Duo Package Combo: GoodWe Hybrid Inverter and GoodWe Battery (Equipment Only)',
        'reference' => 'GoodWe GW10000-ES-C10 10kW hybrid inverter · GoodWe Lynx A G4 16.1kWh battery · equipment only, pickup',
        'sections' => [
            'Main Components' => [
                ['GoodWe 10kW Single Phase Hybrid Inverter (GW10000-ES-C10)', '', 1, 'unit'],
                ['GoodWe Lynx A G4 16kWh LiFePO4 Battery (GW16.1-BAT-LV-G10)', '16.1kWh', 1, 'unit'],
            ],
        ],
        'number' => 'D10',
    ],
    '12kw-duo-package-combo' => [
        'subject' => '12kW Duo Package Combo: GoodWe Hybrid Inverter and GoodWe Battery (Equipment Only)',
        'reference' => 'GoodWe GW12000-ES-C10 12kW hybrid inverter · GoodWe Lynx A G4 16.1kWh battery · equipment only, pickup',
        'sections' => [
            'Main Components' => [
                ['GoodWe 12kW Single Phase Hybrid Inverter (GW12000-ES-C10)', '', 1, 'unit'],
                ['GoodWe Lynx A G4 16kWh LiFePO4 Battery (GW16.1-BAT-LV-G10)', '16.1kWh', 1, 'unit'],
            ],
        ],
        'number' => 'D12',
    ],
    '16kw-duo-package-combo' => [
        'subject' => '16kW Duo Package Combo: Solis Hybrid Inverter and Dyness or ATE Battery (Equipment Only)',
        'reference' => 'Solis S6-EH1P16K03 16kW hybrid inverter · 2 × Dyness PowerBrick 314Ah or AllTopElec 16.5kWh battery · equipment only, pickup',
        'sections' => [
            'Main Components' => [
                ['Solis 16kW Single Phase Hybrid Inverter (S6-EH1P16K03)', '', 1, 'unit'],
                ['AllTopElec 324Ah / 16.5kWh or Dyness PowerBrick 314Ah LiFePO4 Battery', '2 units', 2, 'units'],
            ],
        ],
        'number' => 'D16',
    ],
    '18kw-duo-package-combo' => [
        'subject' => '18kW Duo Package Combo: Solis Hybrid Inverter and Dyness or ATE Battery (Equipment Only)',
        'reference' => 'Solis S6-EH1P18K03 18kW hybrid inverter · 2 × Dyness PowerBrick 314Ah or AllTopElec 16.5kWh battery · equipment only, pickup',
        'sections' => [
            'Main Components' => [
                ['Solis 18kW Single Phase Hybrid Inverter (S6-EH1P18K03)', '', 1, 'unit'],
                ['AllTopElec 324Ah / 16.5kWh or Dyness PowerBrick 314Ah LiFePO4 Battery', '2 units', 2, 'units'],
            ],
        ],
        'number' => 'D18',
    ],
    '6kw-trio-package-combo' => [
        'subject' => '6kW Trio Package Combo: Hybrid Inverter, Battery and Solar Panels (Equipment Only)',
        'reference' => '6kW hybrid inverter · 10 × Jinko 650W (6.5kWp) · 1 × 16kWh battery · equipment only, pickup',
        'sections' => [
            'Main Components' => [
                ['6kW Hybrid Inverter: LuxPower SNA PRO-EU 6.5K (off-grid), GoodWe GW6000-ES-C10 or LuxPower GEN2-LB-EU-6K', '', 1, 'unit'],
                ['Jinko Solar 650W Bifacial N-Type Solar Panel (JKM650N-66QL6-BDV)', '10 panels = 6.5kWp', 10, 'pcs'],
                ['AllTopElec 324Ah / 16.5kWh or GoodWe Lynx A G4 16kWh LiFePO4 Battery', '', 1, 'unit'],
            ],
        ],
        'number' => 'T06',
    ],
    '8kw-trio-package-combo' => [
        'subject' => '8kW Trio Package Combo: Hybrid Inverter, Battery and Solar Panels (Equipment Only)',
        'reference' => '8kW hybrid inverter · 12 × Jinko 650W (7.8kWp) · 1 × 16kWh battery · equipment only, pickup',
        'sections' => [
            'Main Components' => [
                ['8kW Hybrid Inverter: GoodWe GW8000-ES-C10 or LuxPower GEN3-LB-EU-8K', '', 1, 'unit'],
                ['Jinko Solar 650W Bifacial N-Type Solar Panel (JKM650N-66QL6-BDV)', '12 panels = 7.8kWp', 12, 'pcs'],
                ['AllTopElec 324Ah / 16.5kWh or GoodWe Lynx A G4 16kWh LiFePO4 Battery', '', 1, 'unit'],
            ],
        ],
        'number' => 'T08',
    ],
    '10kw-trio-package-combo' => [
        'subject' => '10kW Trio Package Combo: Hybrid Inverter, Battery and Solar Panels (Equipment Only)',
        'reference' => '10kW hybrid inverter · 16 × Jinko 650W (10.4kWp) · 1 × 16kWh battery · equipment only, pickup',
        'sections' => [
            'Main Components' => [
                ['10kW Hybrid Inverter: GoodWe GW10000-ES-C10 or LuxPower GEN-LB-EU-10K', '', 1, 'unit'],
                ['Jinko Solar 650W Bifacial N-Type Solar Panel (JKM650N-66QL6-BDV)', '16 panels = 10.4kWp', 16, 'pcs'],
                ['AllTopElec 324Ah / 16.5kWh or GoodWe Lynx A G4 16kWh LiFePO4 Battery', '', 1, 'unit'],
            ],
        ],
        'number' => 'T10',
    ],
    '12kw-trio-package-combo' => [
        'subject' => '12kW Trio Package Combo: Hybrid Inverter, Battery and Solar Panels (Equipment Only)',
        'reference' => '12kW hybrid inverter · 20 × Jinko 650W (13kWp) · 2 × 16kWh battery · equipment only, pickup',
        'sections' => [
            'Main Components' => [
                ['12kW Hybrid Inverter: GoodWe GW12000-ES-C10 or LuxPower GEN2-LB-EU-12K', '', 1, 'unit'],
                ['Jinko Solar 650W Bifacial N-Type Solar Panel (JKM650N-66QL6-BDV)', '20 panels = 13kWp', 20, 'pcs'],
                ['AllTopElec 324Ah / 16.5kWh or GoodWe Lynx A G4 16kWh LiFePO4 Battery', '2 units', 2, 'units'],
            ],
        ],
        'number' => 'T12',
    ],
    '16kw-trio-package-combo' => [
        'subject' => '16kW Trio Package Combo: Hybrid Inverter, Battery and Solar Panels (Equipment Only)',
        'reference' => 'Solis S6-EH1P16K03 16kW hybrid inverter · 24 × Jinko 650W (15.6kWp) · 2 × 16kWh battery · equipment only, pickup',
        'sections' => [
            'Main Components' => [
                ['Solis 16kW Single Phase Hybrid Inverter (S6-EH1P16K03)', '', 1, 'unit'],
                ['Jinko Solar 650W Bifacial N-Type Solar Panel (JKM650N-66QL6-BDV)', '24 panels = 15.6kWp', 24, 'pcs'],
                ['AllTopElec 324Ah / 16.5kWh or Dyness PowerBrick 314Ah LiFePO4 Battery', '2 units', 2, 'units'],
            ],
        ],
        'number' => 'T16',
    ],
    '18kw-trio-package-combo' => [
        'subject' => '18kW Trio Package Combo: Hybrid Inverter, Battery and Solar Panels (Equipment Only)',
        'reference' => 'Solis S6-EH1P18K03 18kW hybrid inverter · 28 × Jinko 650W (18.2kWp) · 2 × 16kWh battery · equipment only, pickup',
        'sections' => [
            'Main Components' => [
                ['Solis 18kW Single Phase Hybrid Inverter (S6-EH1P18K03)', '', 1, 'unit'],
                ['Jinko Solar 650W Bifacial N-Type Solar Panel (JKM650N-66QL6-BDV)', '28 panels = 18.2kWp', 28, 'pcs'],
                ['AllTopElec 324Ah / 16.5kWh or Dyness PowerBrick 314Ah LiFePO4 Battery', '2 units', 2, 'units'],
            ],
        ],
        'number' => 'T18',
    ],
];
