<?php

namespace App\Models;

use App\Support\Pricing;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasUuids;

    protected $guarded = ['id'];

    /** Products that show the "🔥 Hot Selling" badge (card and product page), by slug. Separate from the admin "Featured" flag. */
    public const HOT_SELLING = ['jinko-solar-650w-bifacial-panel', 'dyness-314ah-powerbrick-max', 'dyness-314ah-powerbrick-sc', 'goodwe-lynx-a-g4-16kwh-battery', 'goodwe-gw6000-es-c10-hybrid-inverter', 'goodwe-gw12000-es-c10-hybrid-inverter', 'luxpower-sna-pro-eu-6-5k-off-grid-inverter', 'luxpower-gen3-lb-eu-8k-hybrid-inverter', 'jinko-solar-640w-bifacial-panel', 'jinko-solar-635w-bifacial-panel', 'alltopelec-16-5kwh-battery'];

    public function isHotSelling(): bool
    {
        return in_array($this->slug, self::HOT_SELLING, true);
    }

    /** Products that show the "✨ Latest" badge (card and product page), by slug: newly added models. */
    public const LATEST = ['goodwe-gw16k-es-g30-hybrid-inverter', 'alpsolarr-livo-16e-16kwh-battery'];

    /** Old prices shown crossed out above the new one (Dec 26, 2026: GoodWe 16kW from ₱106,000 to ₱99,500). */
    public const WAS_PRICES = ['goodwe-gw16k-es-g30-hybrid-inverter' => 106000];

    public function isLatest(): bool
    {
        return in_array($this->slug, self::LATEST, true);
    }

    protected function casts(): array
    {
        return [
            'specs' => 'array',
            'price_php' => 'float',
            'price_is_sample' => 'boolean',
            'featured' => 'boolean',
            'is_sample' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'category_id');
    }

    public function media(): HasMany
    {
        return $this->hasMany(MediaAsset::class)->orderBy('sort_order')->orderBy('created_at');
    }

    public function price(): array
    {
        $d = Pricing::display($this->pricing_mode, $this->price_php, $this->price_basis, $this->price_is_sample);
        // A lowered price keeps the old one on show, crossed out in red (only while it is really lower).
        $was = self::WAS_PRICES[$this->slug] ?? null;
        $d['was'] = ($was && $d['hasAmount'] && (float) $this->price_php < $was) ? Pricing::formatPhp($was) : null;

        return $d;
    }
}
