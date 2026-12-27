<?php

namespace App\Models;

use App\Support\Pricing;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Package extends Model
{
    use HasUuids;

    protected $guarded = ['id'];

    /** Packages that show the "🔥 Hot Selling" badge (list card and package page), by slug. */
    public const HOT_SELLING = ['6kw-hybrid-solar-pv-diy-kit', '6kw-duo-package-combo', '6kw-trio-package-combo', '6kw-hybrid-pv-system-introductory', '12kw-hybrid-pv-system', '16kw-hybrid-pv-system', '18kw-hybrid-pv-system', '12kw-hybrid-pv-system-introductory', '16kw-hybrid-pv-system-introductory', '18kw-hybrid-pv-system-introductory'];

    public function isHotSelling(): bool
    {
        return in_array($this->slug, self::HOT_SELLING, true);
    }

    protected function casts(): array
    {
        return [
            'components' => 'array',
            'inclusions' => 'array',
            'exclusions' => 'array',
            'inverter_kw' => 'float',
            'array_kwp' => 'float',
            'battery_kwh' => 'float',
            'price_php' => 'float',
            'price_is_sample' => 'boolean',
            'promo_start' => 'date:Y-m-d',
            'promo_end' => 'date:Y-m-d',
            'hide_when_expired' => 'boolean',
            'featured' => 'boolean',
            'is_sample' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function media(): HasMany
    {
        return $this->hasMany(MediaAsset::class)->orderBy('sort_order')->orderBy('created_at');
    }

    /**
     * A complete package's or combo's poster: its first portrait (taller than wide) image, from the
     * loaded `images`. When there is one, the package card shows only the poster.
     */
    /** The DIY Kit is sold as a fixed set: no "Build your package" choices; Add to Cart adds every part as listed. */
    public function isFixedKit(): bool
    {
        return $this->package_type === 'equipment_bundle' && str_contains((string) $this->slug, '-diy-kit');
    }

    /** Complete packages and the Duo/Trio combos use the poster, banner and boxed side-column layout. */
    public function hasPosterLayout(): bool
    {
        return in_array($this->package_type, ['installed_system', 'equipment_bundle'], true);
    }

    /** The phone version of the page's top image (file name with "-phone"): the poster without its title and price. */
    public function phoneImage(): ?MediaAsset
    {
        $images = $this->getAttribute('images');

        return $images ? collect($images)->first(fn ($m) => str_contains((string) $m->file_name, '-phone')) : null;
    }

    public function posterImage(): ?MediaAsset
    {
        $images = $this->getAttribute('images');
        if (! $this->hasPosterLayout() || ! $images) {
            return null;
        }

        return collect($images)->first(fn ($m) => $m->width && $m->height && $m->height > $m->width && ! str_contains((string) $m->file_name, '-phone') && ! str_contains((string) $m->file_name, '-card'));
    }

    /**
     * The poster shown on the package's card in the lists (e.g. /packages?type=diy): an image with "-card" in its
     * file name (a clean summary poster), else the package poster.
     */
    public function cardImage(): ?MediaAsset
    {
        $images = $this->getAttribute('images');
        if ($this->hasPosterLayout() && $images) {
            $card = collect($images)->first(fn ($m) => str_contains((string) $m->file_name, '-card') && $m->width && $m->height);
            if ($card) {
                return $card;
            }
        }

        return $this->posterImage();
    }

    /**
     * A complete package's or combo's wide banner: its first image at least 2.5 times wider than tall,
     * from the loaded `images`. Shown across the top of the package page on wider screens.
     */
    public function bannerImage(): ?MediaAsset
    {
        $images = $this->getAttribute('images');
        if (! $this->hasPosterLayout() || ! $images) {
            return null;
        }

        return collect($images)->first(fn ($m) => $m->width && $m->height && $m->width >= 2.5 * $m->height);
    }

    public function promoStart(): ?string
    {
        return $this->promo_start?->format('Y-m-d');
    }

    public function promoEnd(): ?string
    {
        return $this->promo_end?->format('Y-m-d');
    }

    public function promoState(?string $today = null): string
    {
        return Pricing::promoState($this->promoStart(), $this->promoEnd(), $today);
    }

    /** Public price display, after promotion rules. */
    public function price(?string $promo = null): array
    {
        $d = Pricing::display($this->pricing_mode, $this->price_php, $this->price_basis, $this->price_is_sample, $promo ?? $this->promoState());
        // A lowered package price: the regular price crossed out, the saving, then the discounted price (config/package_was_prices.php).
        $was = (float) (config('package_was_prices.'.$this->slug) ?? 0);
        if ($was > 0 && $d['hasAmount'] && empty($d['was']) && (float) $this->price_php > 0 && (float) $this->price_php < $was) {
            $d['was'] = Pricing::formatPhp($was);
            $d['save'] = Pricing::formatPhp($was - (float) $this->price_php);
            $d['wasLabel'] = 'Regular price';
            $d['nowLabel'] = 'Discounted package price';
        }

        return $d;
    }
}
