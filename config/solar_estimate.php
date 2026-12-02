<?php

/*
 * Assumptions behind the "Solar PV System Overview" on complete package pages,
 * following JFL Solar's "Production Forecast & Financial Analysis" method.
 * Update the tariff when Meralco announces a new rate.
 */
return [
    // Meralco overall rate for a typical household, November 2026 (₱/kWh).
    'tariff' => 15.5510,
    'tariff_label' => 'Meralco typical-household rate, November 2026',
    // Peak sun hours per day (equivalent hours of full sun) used for the annual production.
    'sun_hours' => 4,
    // Performance ratio: the PV production is multiplied by this to allow for weather, the panels'
    // temperature coefficient in the summer months, the rainy season, cable and conversion losses, etc.
    'performance_ratio' => 0.8,
    // Inverter self-consumption in watts, running 24 hours a day (check the inverter datasheet).
    'inverter_w' => 50,
    // Assessment period for the production cost (years).
    'years' => 20,
    // Grid CO2 emission factor, kg per kWh.
    'co2_per_kwh' => 0.691,
    // Jinko 650W panel: 2.382 m × 1.134 m.
    'panel_length' => 2.382,
    'panel_width' => 1.134,
    'panel_kw' => 0.65,
];
