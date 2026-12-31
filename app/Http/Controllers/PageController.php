<?php

namespace App\Http\Controllers;

use App\Support\Catalog;
use App\Support\Compare;
use App\Support\PublicContent;
use App\Support\Site;
use App\Support\SolarCalculator;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        $s = PublicContent::snapshot();
        // Home page "Start from a package": one of each kind, in this order (Duo, Trio, Complete). The complete one is
        // the 6kW Introductory Package (the entry-level installed system), or the 6kW Full Package if it is not published.
        $featured = collect(['6kw-duo-package-combo', '6kw-trio-package-combo', ['6kw-hybrid-pv-system-introductory', '6kw-hybrid-pv-system']])
            ->map(fn ($slugs) => collect((array) $slugs)->map(fn ($slug) => $s['packages']->firstWhere('slug', $slug))->filter()->first())
            ->filter()->values();
        if ($featured->isEmpty()) {
            $featured = $s['packages']->where('featured', true);
        }

        return view('pages.home', [
            'settings' => $s['settings'],
            'categories' => $s['categories'],
            'products' => $s['products'],
            'featuredPackages' => ($featured->isNotEmpty() ? $featured : $s['packages'])->take(3),
            // "DIYer's Favorite", right under "Start from a package": the materials-only 6kW kit (hidden until published).
            'diyKit' => $s['packages']->firstWhere('slug', '6kw-hybrid-solar-pv-diy-kit'),
            'featuredProjects' => $s['projects']->where('featured', true)->take(3),
            // "Project installations" under the two pathways: a slideshow of all projects, starting with the latest
            // one added (a new project leads automatically), then the rest in the Projects page order.
            'installProjects' => self::latestFirst($s['projects']),
            // The 8 newest blog posts, on the scrolling strip under "Start from a package"; new posts lead automatically.
            'latestPosts' => rescue(fn () => \App\Support\Blog::published()->take(8)->values(), collect(), false),
            'why' => $s['blocks']->where('section', 'why')->values(),
        ]);
    }

    /** All projects in their usual order, with the most recently added one moved to the front. */
    private static function latestFirst(\Illuminate\Support\Collection $projects): \Illuminate\Support\Collection
    {
        $latest = $projects->sortByDesc(fn ($p) => $p->created_at?->getTimestamp() ?? 0)->first();
        if (! $latest) {
            return $projects->values();
        }

        return collect([$latest])->concat($projects->reject(fn ($p) => $p->getKey() === $latest->getKey()))->values();
    }

    public function services(): View
    {
        return view('pages.services', ['settings' => PublicContent::settings(), 'projects' => self::latestFirst(PublicContent::snapshot()['projects'])->take(6)]);
    }

    /** Services sub-pages (Services menu): Consultation, Training & Seminars, SLD & Block Diagram. */
    public function serviceInstallation(): View
    {
        return view('pages.services.installation', ['settings' => PublicContent::settings(), 'projects' => self::latestFirst(PublicContent::snapshot()['projects'])->take(6)]);
    }

    public function serviceSupply(): View
    {
        $s = PublicContent::snapshot();

        return view('pages.services.supply', ['settings' => PublicContent::settings(), 'categories' => $s['categories'], 'products' => $s['products'], 'brands' => Catalog::brands($s['products'])]);
    }

    public function serviceConsultation(): View
    {
        return view('pages.services.consultation', ['settings' => PublicContent::settings()]);
    }

    public function serviceTraining(): View
    {
        return view('pages.services.training-seminars', ['settings' => PublicContent::settings()]);
    }

    public function seminar(string $slug): View
    {
        $seminar = \App\Support\Seminars::find($slug);
        abort_unless($seminar, 404);

        return view('pages.services.seminar', ['s' => $seminar, 'settings' => PublicContent::settings()]);
    }

    public function serviceSld(): View
    {
        $member = \App\Support\Members::current();

        return view('pages.services.sld-block-diagram', ['settings' => PublicContent::settings(), 'member' => $member, 'pay' => $member ? \App\Support\QuotationPayment::get() : [], 'sldPrice' => \App\Support\SldRequests::price(), 'sldSlots' => \App\Support\SldRequests::slotsLeft()]);
    }

    public function about(): View
    {
        $s = PublicContent::snapshot();

        return view('pages.about', ['settings' => $s['settings'], 'blocks' => $s['blocks'], 'blockImages' => $s['blockImages']]);
    }

    public function calculator(Request $request): View
    {
        $in = SolarCalculator::input($request->query());
        $submitted = $request->query('type') !== null;
        $result = $submitted ? SolarCalculator::calculate($in) : null;

        return view('pages.calculator', [
            'in' => $in,
            'result' => $result,
            'price' => $result ? SolarCalculator::priceRange($in, $result, PublicContent::snapshot()['packages']) : null,
            'submitted' => $submitted,
            'buildUrl' => $result && ($preset = \App\Support\PackageBuilder::presetFromCalculator($in, $result))
                ? \App\Support\PackageBuilder::presetUrl($preset, ['kwp' => round($result['kwp'], 2), 'type' => $in['type']]) : null,
        ]);
    }

    public function packages(Request $request): View|\Illuminate\Http\RedirectResponse
    {
        $type = $request->query('type');
        // Old addresses of the "Complete Packages" and "Materials Only" filters.
        if (in_array($type, ['installed', 'equipment'], true)) {
            return redirect('/packages?type='.($type === 'installed' ? 'complete' : 'materials'), 301);
        }
        // Duo and Trio are the two kinds of Materials Only bundle (sub-menu under Materials Only).
        // Introductory and Full are the two kinds of Complete package (sub-menu under Complete Packages).
        // The DIY Kit (a complete Solar PV System's materials, install it yourself) is the third kind of Materials Only bundle.
        $active = in_array($type, ['complete', 'introductory', 'full', 'materials', 'duo', 'trio', 'diy'], true) ? $type : 'all';
        $shown = PublicContent::snapshot()['packages']->filter(fn ($p) => match ($active) {
            'all' => true,
            'complete' => $p->package_type === 'installed_system',
            'introductory' => $p->package_type === 'installed_system' && str_ends_with((string) $p->slug, '-introductory'),
            'full' => $p->package_type === 'installed_system' && ! str_ends_with((string) $p->slug, '-introductory'),
            'materials' => $p->package_type === 'equipment_bundle',
            'diy' => $p->package_type === 'equipment_bundle' && str_contains((string) $p->slug, '-diy-kit'),
            default => $p->package_type === 'equipment_bundle' && str_contains((string) $p->slug, '-'.$active.'-package'),
        })->values();

        return view('pages.packages', ['active' => $active, 'shown' => $shown]);
    }

    /** Why the complete (installed) packages cost what they do: per-kWp value, inclusions, what to compare. */
    public function packagePricing(): View
    {
        $packages = PublicContent::snapshot()['packages']
            ->filter(fn ($p) => $p->package_type === 'installed_system' && $p->price_php > 0 && $p->array_kwp > 0)
            ->sortBy('inverter_kw')->values();
        $cover = $packages->map(fn ($p) => $p->images->firstWhere('is_cover', true) ?? $p->images->first())->filter()->last();

        return view('pages.package-pricing', ['packages' => $packages, 'cover' => $cover]);
    }

    public function compare(Request $request): View
    {
        // The compare form submits one "p" per ticked checkbox (?p=a&p=b). PHP keeps
        // only the last repeated key, so read every "p" from the raw query string
        // (also accepts p[]=… and a comma-separated list).
        $values = [];
        foreach (explode('&', (string) $request->server('QUERY_STRING')) as $pair) {
            [$k, $v] = array_pad(explode('=', $pair, 2), 2, '');
            if (in_array(urldecode($k), ['p', 'p[]'], true)) {
                array_push($values, ...explode(',', urldecode($v)));
            }
        }
        $requested = collect($values)->map(fn ($s) => mb_substr(trim($s), 0, 80))->filter()->unique()->values();
        $packages = PublicContent::snapshot()['packages'];
        $selected = $requested->map(fn ($slug) => $packages->firstWhere('slug', $slug))->filter()->values();

        return view('pages.compare', [
            'shown' => $selected->take(Compare::MAX),
            'truncated' => $selected->count() > Compare::MAX,
            'missing' => $requested->count() - $selected->count(),
        ]);
    }

    public function buildYourOwn(Request $request): View
    {
        $preset = \App\Support\PackageBuilder::presetFromQuery($request->query());
        $fromCalc = $preset && is_string($request->query('kwp')) && is_numeric($request->query('kwp'))
            ? ['kwp' => (float) $request->query('kwp'), 'type' => (string) $request->query('type', '')] : null;

        return view('pages.build-your-own', ['lines' => \App\Support\PackageBuilder::customLines($preset), 'settings' => PublicContent::settings(), 'fromCalc' => $fromCalc]);
    }

    public function package(string $slug): View
    {
        $pkg = PublicContent::package($slug) ?? abort(404);

        return view('pages.package', ['pkg' => $pkg, 'settings' => PublicContent::settings()]);
    }

    /**
     * The BOM of a package quotation: from the package's components and the visitor's
     * Customize choices (q, p, a in the query), or from config when the package has no linked parts.
     *
     * @return array{0: array<string, list<array{0: string, 1: string, 2: int|string, 3: string}>>, 1: float, 2: bool}
     */
    public static function quotationItems($pkg, array $q, array $query): array
    {
        $lines = \App\Support\PackageCustomizer::lines($pkg);
        if (! $lines) {
            return [$q['sections'], (float) $pkg->price_php, false];
        }
        $choice = \App\Support\PackageCustomizer::choose($pkg, $lines, $query);
        $byIndex = [];
        foreach ($lines as $n => $line) {
            $byIndex[$line['index']] = $choice['lines'][$n];
        }
        $group = function (string $label): string {
            $l = mb_strtolower($label);

            return match (true) {
                // Main Components: only the inverter, the solar panels and the batteries (not battery cables, lugs or breakers).
                (bool) preg_match('/inverter|solar panel|^batter(y|ies)$/', $l) => 'Main Components',
                (bool) preg_match('/rsd|rapid|breaker|surge|spd|mcb|mccb|transfer|ats|push button/', $l) => 'Safety Devices',
                (bool) preg_match('/ground clamp|cable tray|gland/', $l) => 'Accessories',
                (bool) preg_match('/railing|l-foot|clamp|splice|mount/', $l) => 'Mounting System (Jinlai)',
                (bool) preg_match('/cable|wire|mc4/', $l) => 'Cables & Wires',
                default => 'Accessories',
            };
        };
        $name = fn ($p) => trim(($p->brand && $p->brand !== 'Generic' && ! str_starts_with($p->name, $p->brand) ? $p->brand.' ' : '').$p->name.($p->model && ! str_contains($p->name, $p->model) ? ' ('.$p->model.')' : ''));
        $sections = ['Main Components' => [], 'Safety Devices' => [], 'Mounting System (Jinlai)' => [], 'Cables & Wires' => [], 'Accessories' => []];
        $sums = [];   // website price of the parts in each section, to split the materials price between the sections
        foreach (array_values($pkg->components) as $i => $c) {
            $label = (string) ($c['label'] ?? '');
            if (isset($byIndex[$i])) {
                $l = $byIndex[$i];
                if ($l['quantity'] === 0) {
                    continue;
                }
                // Cables, wires and conduits sold by the metre: unit "m" (the component's detail says "metres").
                $unit = preg_match('/\bmet(re|er)s?\b/i', (string) ($c['detail'] ?? '')) ? 'm' : ($l['quantity'] === 1 ? 'pc' : 'pcs');
                $sections[$group($label)][] = [$name($l['product']), $label, $l['quantity'], $unit];
                $sums[$group($label)] = ($sums[$group($label)] ?? 0) + (float) $l['product']->price_php * $l['quantity'];
            } else {
                $qty = trim((string) ($c['quantity'] ?? ''));
                $isNum = preg_match('/^\d+$/', $qty);
                $sections[$group($label)][] = [$label, (string) ($c['detail'] ?? ''), $isNum ? (int) $qty : 1, $isNum ? ((int) $qty === 1 ? 'pc' : 'pcs') : ($qty !== '' ? $qty : 'lot')];
            }
        }
        foreach ($choice['added'] as $a) {
            $sections['Added Parts'][] = [$name($a['product']), 'added by the client', $a['quantity'], $a['quantity'] === 1 ? 'pc' : 'pcs'];
            $sums['Added Parts'] = ($sums['Added Parts'] ?? 0) + (float) $a['product']->price_php * $a['quantity'];
        }
        $sections['Services'] = [['Installation, testing and commissioning', '', 1, 'lot']];

        return [array_filter($sections), $choice['total'], $choice['changed'], $sums];
    }

    /**
     * Price breakdown of an installed package's quotation: the installation fee (Admin → Installation fees), the
     * materials (price minus the fee), and the materials split between the sections in proportion to the website
     * price of their parts, so the section subtotals add up exactly to the materials. Null when there is no fee.
     *
     * @return array{fee: float, materials: float, sections: array<string, float>}|null
     */
    private function quotationBreakdown(string $slug, float $price, array $sums): ?array
    {
        $row = collect(config('installation_fees.packages'))->firstWhere('slug', $slug);
        if (! $row || $price <= 0) {
            return null;
        }
        $fee = (float) \App\Support\InstallationFees::fee($row, config('installation_fees.rule'));
        $materials = $price - $fee;
        $sums = array_filter($sums, fn ($v) => $v > 0);
        $total = array_sum($sums);
        if ($materials <= 0 || $total <= 0) {
            return null;
        }
        $parts = [];
        foreach ($sums as $sec => $v) {
            $parts[$sec] = round($materials * $v / $total);
        }
        // Rounding: the largest section takes the difference, so the subtotals add up to the materials exactly.
        $big = array_search(max($parts), $parts, true);
        $parts[$big] += $materials - array_sum($parts);

        return ['fee' => $fee, 'materials' => $materials, 'sections' => $parts];
    }

    /** Installation fee per package: a page on the website for staff only (everyone else gets 404). */
    public function installationFees(): View
    {
        auth('web')->check() || abort(404);

        return view('pages.installation-fees', \App\Support\InstallationFees::data());
    }

    /** How the Solar PV System Overview figures of a complete package are calculated. Staff only. */
    public function solarAnalysis(string $slug): View
    {
        auth('web')->check() || abort(404);
        $pkg = PublicContent::package($slug) ?? abort(404);
        $est = \App\Support\SolarEstimate::for($pkg) ?? abort(404);

        return view('pages.solar-analysis', ['pkg' => $pkg, 'est' => $est, 'c' => config('solar_estimate')]);
    }

    /** Printable quotation for a complete package (Download PDF = the browser's Save as PDF). */
    public function packageQuotation(string $slug): View
    {
        $pkg = PublicContent::package($slug) ?? abort(404);
        $q = config('package_quotations.'.$slug) ?? abort(404);
        $bundle = $pkg->package_type === 'equipment_bundle';
        if (! in_array($pkg->package_type, ['installed_system', 'equipment_bundle'], true) || ! $pkg->price_php) {
            abort(404);
        }
        $today = now('Asia/Manila');
        // An equipment bundle (Duo/Trio) is quoted exactly as listed in the config, at its pickup price.
        // A kit with no items in the config (e.g. the DIY Kit) lists its materials from the package's components,
        // so the quotation follows every change made to the package in the admin.
        [$sections, $price, $customized, $sums] = $bundle
            ? [$q['sections'] ?: \App\Support\StaffQuotes::bundleMaterials($pkg), (float) $pkg->price_php, false, []]
            : self::quotationItems($pkg, $q, request()->query()) + [3 => []];

        return view('pages.package-quotation', [
            'pkg' => $pkg, 'q' => $q, 'settings' => PublicContent::settings(),
            'sections' => $sections, 'price' => $price, 'customized' => $customized,
            'date' => $today, 'validUntil' => $today->copy()->addWeek(),
            'number' => 'JFL-Q-'.$today->format('Ymd').'-'.$q['number'].($customized ? 'C' : ''),
            'pay' => \App\Support\QuotationPayment::get(),
            'est' => $bundle ? null : \App\Support\SolarEstimate::for($pkg, (float) $price),
            'bundle' => $bundle,
            // Section subtotals, materials subtotal and installation fee: only on packages marked 'subtotals' => true.
            'breakdown' => ($bundle || empty($q['subtotals'])) ? null : $this->quotationBreakdown($pkg->slug, (float) $price, (array) $sums),
            // "Send to JFL Solar": posts to the inquiry form, which needs its anti-spam token.
            'inquiryToken' => \App\Support\Inquiries::issueToken(),
        ]);
    }

    public function products(Request $request): View
    {
        $s = PublicContent::snapshot();
        $filters = Catalog::filters($request);

        return view('pages.products', [
            'filters' => $filters,
            'categories' => $s['categories'],
            'brands' => Catalog::brands($s['products']),
            'results' => Catalog::filter($s['products'], $filters),
            'activeCategory' => $s['categories']->firstWhere('slug', $filters['category']),
        ]);
    }

    public function product(string $slug): View
    {
        $product = PublicContent::product($slug) ?? abort(404);

        return view('pages.product', ['product' => $product, 'settings' => PublicContent::settings()]);
    }

    public function projects(): View
    {
        return view('pages.projects', ['projects' => PublicContent::snapshot()['projects']]);
    }

    public function project(string $slug): View
    {
        return $this->projectView($slug, false);
    }

    /** Filipino version of a project page: same photos and videos as the English one. */
    public function projectTagalog(string $slug): View
    {
        return $this->projectView($slug, true);
    }

    private function projectView(string $slug, bool $tagalog): View
    {
        \App\Support\ProjectTl::ensureColumns();
        $project = PublicContent::project($slug) ?? abort(404);
        $tl = \App\Support\ProjectTl::tagalog($project);
        abort_if($tagalog && ! $tl, 404);

        return view('pages.project', ['project' => $project, 'tagalog' => $tagalog, 'tl' => $tl]);
    }

    public function faq(): View
    {
        $settings = PublicContent::settings();

        return view('pages.faq', ['settings' => $settings, 'items' => \App\Support\Faq::items($settings), 'tl' => false]);
    }

    /** Tagalog version of the FAQ. */
    public function faqTagalog(): View
    {
        $settings = PublicContent::settings();

        return view('pages.faq', ['settings' => $settings, 'items' => \App\Support\FaqTagalog::items($settings), 'tl' => true]);
    }

    /** Estimated delivery fees from the warehouse to towns within about 100 km. */
    public function deliveryRates(): View
    {
        return view('pages.delivery-rates', ['settings' => PublicContent::settings(), 'areas' => \App\Support\DeliveryRates::areas(), 'range' => \App\Support\DeliveryRates::range()]);
    }

    /** How customers can pay (under About JFL Solar in the menu). */
    public function paymentMethods(): View
    {
        return view('pages.payment-methods', ['settings' => PublicContent::settings()]);
    }

    public function netMetering(): View
    {
        return view('pages.net-metering', ['settings' => PublicContent::settings()]);
    }

    /** Tagalog version of the net metering guide. */
    public function netMeteringTagalog(): View
    {
        return view('pages.net-metering-tl', ['settings' => PublicContent::settings()]);
    }

    /** JF Legaspi's blog. */
    public function blog(): View
    {
        $posts = \App\Support\Blog::published();
        // Banner: one picture per published post (its cover), a random post on each visit; small photos would
        // look blurry, and step-by-step posters are left out (Blog::bannerPhotos).
        $photos = \App\Support\Blog::bannerPhotos($posts);

        $banner = $photos->isNotEmpty() ? $photos->random() : null;

        // The banner photo links to the post it comes from.
        // Signed-in staff see how many times each post was read (never shown to the public).
        $views = auth('web')->check() ? rescue(fn () => \App\Support\Visitors::blogViews(), [], false) : null;

        return view('pages.blog', ['posts' => $posts, 'banner' => $banner, 'bannerPost' => $banner ? $posts->firstWhere('id', $banner->blog_post_id) : null, 'views' => $views]);
    }

    public function blogPost(string $slug): View
    {
        return $this->blogPostView($slug, false);
    }

    /** Filipino version of a post: same photos, reactions and comments as the English one. */
    public function blogPostTagalog(string $slug): View
    {
        return $this->blogPostView($slug, true);
    }

    private function blogPostView(string $slug, bool $tagalog): View
    {
        // Signed-in staff can also open a draft post at its own address (a staff-only preview).
        $post = \App\Support\Blog::find($slug)
            ?? (auth('web')->check() ? \App\Support\Blog::findUnpublished($slug) : null);
        if (! $post) {
            // Visitors who open a scheduled (upcoming) post see a "coming soon" page with its planned date, not the post.
            $upcoming = \App\Support\Blog::upcoming()->firstWhere('slug', $slug) ?? abort(404);
            $utl = \App\Support\Blog::tagalog($upcoming);
            abort_if($tagalog && ! $utl, 404);

            return view('pages.blog-upcoming', ['post' => $upcoming, 'tagalog' => $tagalog, 'tl' => $utl]);
        }
        $tl = \App\Support\Blog::tagalog($post);
        abort_if($tagalog && ! $tl, 404);

        $member = \App\Support\Members::current();
        // Posts are public; a post marked members only shows visitors just the opening and an invitation to sign up.
        $fullAccess = ! $post->members_only || $member !== null || auth('web')->check();

        return view('pages.blog-post', [
            'post' => $post, 'settings' => PublicContent::settings(), 'member' => $member, 'fullAccess' => $fullAccess,
            'tagalog' => $tagalog, 'tl' => $tl,
            // Staff only: how many times this post was read (English and Filipino together).
            'viewStats' => auth('web')->check() ? (rescue(fn () => \App\Support\Visitors::blogViews(), [], false)[$post->slug] ?? ['views' => 0, 'readers' => 0]) : null,
            'reactions' => \App\Support\BlogComments::counts($post), 'myReaction' => \App\Support\BlogComments::memberReaction($post, $member),
            'comments' => \App\Support\BlogComments::visible($post, $member),
            // Every other published post, newest first, listed under Reactions & comments for easy browsing.
            'morePosts' => rescue(fn () => \App\Support\Blog::published()->reject(fn ($p) => $p->getKey() === $post->getKey())->values(), collect(), false),
            // Drafts waiting for their planned date, listed under "More from the blog": staff see every draft,
            // members and visitors only the scheduled ones (opening one shows its planned date, not the post).
            'draftPosts' => rescue(fn () => (auth('web')->check() ? \App\Support\Blog::drafts() : \App\Support\Blog::upcoming())->reject(fn ($p) => $p->getKey() === $post->getKey())->values(), collect(), false),
        ]);
    }

    /** Technical guide: how a hybrid Solar PV System works. */
    public function hybridGuide(): View
    {
        return view('pages.hybrid-pv-guide', ['settings' => PublicContent::settings()]);
    }

    /** Tagalog version of the hybrid guide. */
    public function hybridGuideTagalog(): View
    {
        return view('pages.hybrid-pv-guide-tl', ['settings' => PublicContent::settings()]);
    }

    /** Technical guide: how a grid-tied Solar PV System works. */
    public function gridTiedGuide(): View
    {
        return view('pages.grid-tied-pv-guide', ['settings' => PublicContent::settings()]);
    }

    /** Technical support: hours, channels, what we help with. */
    public function technicalSupport(): View
    {
        return view('pages.technical-support', ['settings' => PublicContent::settings()]);
    }

    /** Off-grid (independent power) guide. */
    public function offGridGuide(): View
    {
        return view('pages.off-grid-pv-guide', ['settings' => PublicContent::settings()]);
    }

    public function offGridGuideTagalog(): View
    {
        return view('pages.off-grid-pv-guide-tl', ['settings' => PublicContent::settings()]);
    }

    /** Tagalog version of the grid-tied guide. */
    public function gridTiedGuideTagalog(): View
    {
        return view('pages.grid-tied-pv-guide-tl', ['settings' => PublicContent::settings()]);
    }

    /** Brand articles (/brands/{slug}); the brand logos on /products link here. */
    /** Our Brands: every brand we carry, grouped by product type, linking to its article and products. */
    public function brands(): View
    {
        $products = PublicContent::snapshot()['products'];
        $available = \App\Support\BrandArticles::available();
        $groups = [];
        foreach (\App\Support\BrandArticles::GROUPS as $key => [$heading, $line]) {
            $items = [];
            $entries = [];
            foreach (\App\Support\BrandArticles::OVERVIEW as $slug => [$group, $summary]) {
                $entries[] = [$slug, $group, $summary, null, null, null];
            }
            foreach ([...$entries, ...\App\Support\BrandArticles::OVERVIEW_EXTRA] as [$key2, $group, $summary, $category, $section, $tier]) {
                if ($group !== $key) {
                    continue;
                }
                $a = $available[$key2] ?? null;
                if (! $a && isset(\App\Support\BrandArticles::ARTICLES[$key2])) {
                    continue;   // article not written yet
                }
                $filter = $a ? $a['filter'] : $key2;
                $list = $products->filter(fn ($p) => strcasecmp((string) $p->brand, $filter) === 0);
                if ($category) {
                    $list = $list->filter(fn ($p) => $p->category?->slug === $category);
                }
                if (! $a && $list->isEmpty()) {
                    continue;   // brand without an article is shown only while it has products
                }
                $items[] = [
                    'brand' => $a ? $a['brand'] : $key2,
                    'slug' => $a ? $key2 : null,
                    'summary' => $summary,
                    // Only Tier 1 is shown (owner's choice); other tier labels stay hidden.
                    'tier' => $tier ?? ($a && ! $category && (\App\Support\BrandArticles::TIERS[$key2][1] ?? false) ? \App\Support\BrandArticles::TIERS[$key2][0] : null),
                    'count' => $list->count(),
                    'article' => $a ? '/brands/'.$key2.($section ? '#'.$section : '') : null,
                    'productsHref' => '/products?'.http_build_query(array_filter(['brand' => $filter, 'category' => $category])).'#results',
                ];
            }
            if ($items) {
                $groups[] = ['key' => $key, 'heading' => $heading, 'line' => $line, 'items' => $items];
            }
        }

        return view('pages.brands-index', ['settings' => PublicContent::settings(), 'groups' => $groups]);
    }

    public function brand(string $slug): View
    {
        $a = \App\Support\BrandArticles::available()[$slug] ?? abort(404);

        return view('pages.brands.'.$slug, [
            'settings' => PublicContent::settings(),
            'products' => \App\Support\BrandArticles::products(PublicContent::snapshot()['products'], $slug),
            'article' => ['slug' => $slug] + $a,
        ]);
    }

    public function privacy(): View
    {
        return view('pages.privacy', ['settings' => PublicContent::settings()]);
    }

    public function terms(): View
    {
        return view('pages.terms', ['settings' => PublicContent::settings()]);
    }

    /** Preview sites (and live sites with indexing off) block all crawlers; otherwise everything except the admin is allowed. */
    public function robots(): Response
    {
        $body = Site::allowsIndexing()
            ? "User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /cart\nDisallow: /checkout\nDisallow: /orders/\nDisallow: /account\nDisallow: /login\nDisallow: /signup\nDisallow: /forgot-password\nDisallow: /reset-password/\nDisallow: /newsletter/\nDisallow: /stats/\nDisallow: /forum/new\n\nSitemap: ".Site::url('/sitemap.xml')."\n"
            : "User-agent: *\nDisallow: /\n";

        return response($body, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    /** Public pages and items. Sample items are excluded (they are hidden on the live site anyway). */
    public function sitemap(): Response
    {
        $s = PublicContent::snapshot();
        $urls = collect(['/', '/services', '/services/installation', '/services/supply', '/services/consultation', '/services/training-seminars', ...array_map(fn ($s) => \App\Support\Seminars::BASE.'/'.$s, array_keys(\App\Support\Seminars::ALL)), '/services/sld-block-diagram', '/packages', '/packages/build-your-own', '/products', '/projects', '/pv-calculator', '/faq', '/faq/tagalog', '/technical-support', '/delivery-rates', '/payment-methods', '/brands', '/net-metering', '/net-metering/tagalog', '/hybrid-pv-system-guide', '/hybrid-pv-system-guide/tagalog', '/grid-tied-pv-system-guide', '/grid-tied-pv-system-guide/tagalog', '/off-grid-pv-system-guide', '/off-grid-pv-system-guide/tagalog', ...array_map(fn ($s) => '/brands/'.$s, array_keys(\App\Support\BrandArticles::available())), '/about', '/about/our-logo', '/job-opening', '/contact', '/privacy', '/terms'])->map(fn ($p) => ['loc' => Site::url($p === '/' ? '/' : $p), 'lastmod' => null]);
        foreach ([['packages', '/packages/'], ['products', '/products/'], ['projects', '/projects/']] as [$key, $prefix]) {
            foreach ($s[$key]->where('is_sample', false) as $item) {
                $urls->push(['loc' => Site::url($prefix.$item->slug), 'lastmod' => $item->updated_at?->toAtomString()]);
            }
        }

        $urls->push(['loc' => Site::url('/account/quotation'), 'lastmod' => null]);
        $urls->push(['loc' => Site::url('/blog'), 'lastmod' => null]);
        foreach (\App\Support\Blog::published()->where('is_sample', false) as $post) {
            $urls->push(['loc' => Site::url('/blog/'.$post->slug), 'lastmod' => $post->updated_at?->toAtomString()]);
            if (\App\Support\Blog::tagalog($post)) {
                $urls->push(['loc' => Site::url('/blog/'.$post->slug.'/tagalog'), 'lastmod' => $post->updated_at?->toAtomString()]);
            }
        }

        $urls->push(['loc' => Site::url('/forum'), 'lastmod' => null]);
        if (\App\Support\Forum::hasTables()) {
            foreach (\App\Models\ForumTopic::query()->where('status', 'published')->latest('last_post_at')->limit(1000)->get(['slug', 'last_post_at']) as $t) {
                $urls->push(['loc' => Site::url('/forum/'.$t->slug), 'lastmod' => $t->last_post_at?->toAtomString()]);
            }
        }

        return response()->view('sitemap', ['urls' => $urls], 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
