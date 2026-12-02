<?php

/*
 * Assumptions behind the "Solar PV System Overview" on complete package pages.
 * Update the tariff when Meralco announces a new rate.
 */
return [
    // Meralco overall rate for a typical household, November 2026 (₱/kWh).
    'tariff' => 15.5510,
    'tariff_label' => 'Meralco typical-household rate, November 2026',
    // Credit for exported solar power under net metering (about the generation charge), ₱/kWh.
    'export_credit' => 7.7471,
    // Share of the solar output used at home in the conservative payback case.
    'self_use' => 0.70,
    // First-year output per kWp (kWh): Global Solar Atlas GHI for Cavite (1,824.5 kWh/m²) × ~0.75 performance ratio ≈ 1,370, rounded down.
    'yield' => 1300,
    // Panel degradation (Jinko N-type warranty): 1% in year 1, then 0.35% a year.
    'first_year_loss' => 0.01,
    'yearly_loss' => 0.0035,
    'years' => 25,
    // DOE Luzon-Visayas grid emission factor for solar projects (combined margin), kg CO2 per kWh.
    'co2_per_kwh' => 0.6836,
    // Area of one Jinko 650W panel (2382 × 1134 mm), m².
    'panel_area' => 2.701,
    'panel_kw' => 0.65,
];
