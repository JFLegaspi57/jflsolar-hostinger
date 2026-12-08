<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\ContentBlock;
use App\Models\MediaAsset;
use App\Models\Package;
use App\Models\Product;
use App\Models\Project;
use App\Support\ImageProcessor;
use App\Support\MediaStore;
use App\Support\PublicContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Images (packages, products, projects, blog posts, content blocks) and product datasheets.
 * These save separately from the main edit form and apply immediately.
 */
class MediaAdminController extends Controller
{
    private const OWNERS = [
        'package' => ['column' => 'package_id', 'folder' => 'packages', 'model' => Package::class, 'edit' => '/admin/packages/'],
        'product' => ['column' => 'product_id', 'folder' => 'products', 'model' => Product::class, 'edit' => '/admin/products/'],
        'project' => ['column' => 'project_id', 'folder' => 'projects', 'model' => Project::class, 'edit' => '/admin/projects/'],
        'post' => ['column' => 'blog_post_id', 'folder' => 'blog', 'model' => BlogPost::class, 'edit' => '/admin/blog/'],
        'block' => ['column' => 'content_block_key', 'folder' => 'blocks', 'model' => ContentBlock::class, 'edit' => '/admin/content/'],
    ];

    private function ownerOf(MediaAsset $m): array
    {
        foreach (self::OWNERS as $type => $cfg) {
            if ($m->{$cfg['column']} !== null) {
                return [$type, $cfg, $m->{$cfg['column']}];
            }
        }
        abort(404);
    }

    private function done(string $editUrl, string $message, bool $error = false): RedirectResponse
    {
        PublicContent::flush();

        return redirect($editUrl.'#images')->with($error ? 'media_error' : 'media_status', $message);
    }

    public function upload(Request $request, string $type, string $owner): RedirectResponse
    {
        $cfg = self::OWNERS[$type] ?? abort(404);
        $record = $cfg['model']::query()->find($owner) ?? abort(404);
        $edit = $cfg['edit'].$record->getKey();

        $alt = trim((string) $request->input('alt'));
        $caption = trim((string) $request->input('caption')) ?: null;
        $errors = [];
        if (mb_strlen($alt) < 3) {
            $errors['alt'] = 'Alternative text is required (at least 3 characters).';
        } elseif (mb_strlen($alt) > 300) {
            $errors['alt'] = 'Alternative text must be 300 characters or fewer.';
        }
        if ($caption && mb_strlen($caption) > 300) {
            $errors['caption'] = 'Caption must be 300 characters or fewer.';
        }
        if (! $request->hasFile('file')) {
            $errors['file'] = 'Choose an image to upload.';
        }
        if ($errors) {
            return redirect($edit.'#images')->withInput($request->only('alt', 'caption'))->withErrors($errors, 'upload')->with('media_error', 'Please fix the highlighted fields.');
        }

        $assetId = (string) Str::uuid();
        $folderId = $type === 'block' ? (string) Str::uuid() : $record->getKey();
        $key = "{$cfg['folder']}/{$folderId}/{$assetId}";
        $img = ImageProcessor::process($request->file('file'), MediaStore::path($key));
        if (isset($img['error'])) {
            return redirect($edit.'#images')->withInput($request->only('alt', 'caption'))->withErrors(['file' => $img['error']], 'upload')->with('media_error', $img['error']);
        }

        DB::transaction(function () use ($cfg, $type, $record, $assetId, $key, $alt, $caption, $img, $request) {
            $existing = MediaAsset::query()->where($cfg['column'], $record->getKey())->where('kind', 'image')->lockForUpdate()->get(['sort_order', 'is_cover']);
            MediaAsset::query()->create([
                'id' => $assetId, 'kind' => 'image', 'storage_key' => $key, $cfg['column'] => $record->getKey(),
                'alt' => $alt, 'caption' => $caption, 'file_name' => mb_substr((string) $request->file('file')->getClientOriginalName(), 0, 200),
                'widths' => $img['widths'], 'width' => $img['width'], 'height' => $img['height'], 'bytes' => $img['bytes'],
                'is_cover' => $type !== 'block' && ! $existing->contains('is_cover', true),
                'sort_order' => ((int) $existing->max('sort_order')) + 10,
            ]);
        });

        return $this->done($edit, 'Image uploaded.');
    }

    /**
     * Copies every image of another package onto this one (same files, alt text, captions and order),
     * e.g. to give a new package the banner and poster of a similar package. Images this package
     * already has (same file name) are skipped, so pressing it twice is safe.
     */
    public function copyPackagePhotos(Request $request, string $id): RedirectResponse
    {
        $target = Package::query()->find($id) ?? abort(404);
        $edit = '/admin/packages/'.$target->getKey();
        $source = Package::query()->find((string) $request->input('from'));
        if (! $source || $source->getKey() === $target->getKey()) {
            return $this->done($edit, 'Choose the package to copy the photos from.', true);
        }
        $have = MediaAsset::query()->where('package_id', $target->getKey())->where('kind', 'image')->pluck('file_name')->all();
        $added = 0;
        foreach ($source->media()->where('kind', 'image')->get() as $m) {
            if ($m->file_name !== null && in_array($m->file_name, $have, true)) {
                continue;
            }
            $assetId = (string) Str::uuid();
            $key = 'packages/'.$target->getKey().'/'.$assetId;
            $dest = MediaStore::path($key);
            if (! is_dir($dest) && ! @mkdir($dest, 0775, true)) {
                return $this->done($edit, 'The photos could not be stored. Please try again.', true);
            }
            foreach ($m->files() as $file) {
                $from = MediaStore::path($m->storage_key, $file);
                if (is_file($from) && ! @copy($from, $dest.'/'.$file)) {
                    return $this->done($edit, 'The photos could not be stored. Please try again.', true);
                }
            }
            DB::transaction(function () use ($target, $assetId, $key, $m) {
                $existing = MediaAsset::query()->where('package_id', $target->getKey())->where('kind', 'image')->lockForUpdate()->get(['sort_order', 'is_cover']);
                MediaAsset::query()->create([
                    'id' => $assetId, 'kind' => 'image', 'storage_key' => $key, 'package_id' => $target->getKey(),
                    'alt' => $m->alt, 'caption' => $m->caption, 'file_name' => $m->file_name,
                    'widths' => $m->widths, 'width' => $m->width, 'height' => $m->height, 'bytes' => $m->bytes, 'focus_y' => $m->focus_y,
                    'is_cover' => $m->is_cover && ! $existing->contains('is_cover', true),
                    'sort_order' => ((int) $existing->max('sort_order')) + 10,
                ]);
            });
            $added++;
        }

        return $this->done($edit, $added ? "{$added} photo(s) copied from {$source->name}." : 'This package already has those photos.');
    }

    /**
     * Files that came with the website code for one project or product: resources/project-photos/<slug>/ or
     * resources/product-files/<slug>/, with photos.json (file, alt, caption, in order) and, for a product,
     * an optional *.pdf datasheet.
     */
    public static function bundledDir(Project|Product|Package $owner): ?string
    {
        $dir = resource_path(($owner instanceof Project ? 'project-photos/' : ($owner instanceof Package ? 'package-photos/' : 'product-files/')).$owner->slug);

        return is_file($dir.'/photos.json') ? $dir : null;
    }

    /** @return array{photos: list<array>, datasheet: ?string} what in the bundle is not on the record yet */
    private static function bundledMissing(Project|Product|Package $owner, string $dir): array
    {
        $column = $owner instanceof Project ? 'project_id' : ($owner instanceof Package ? 'package_id' : 'product_id');
        $have = MediaAsset::query()->where($column, $owner->getKey())->where('kind', 'image')->pluck('file_name')->all();
        $photos = array_values(array_filter((array) json_decode((string) file_get_contents($dir.'/photos.json'), true),
            fn ($p) => ! in_array(basename((string) ($p['file'] ?? '')), $have, true)));
        $sheet = null;
        if ($owner instanceof Product && ! MediaAsset::query()->where('product_id', $owner->getKey())->where('kind', 'datasheet')->exists()) {
            $sheet = collect(glob($dir.'/*.pdf') ?: [])->first();
        }

        return ['photos' => $photos, 'datasheet' => $sheet];
    }

    /** How many bundled files (photos, datasheet) are not on the project or product yet. */
    public static function bundledPhotosPending(Project|Product|Package $owner): int
    {
        $dir = self::bundledDir($owner);
        if (! $dir) {
            return 0;
        }
        $m = self::bundledMissing($owner, $dir);

        return count($m['photos']) + ($m['datasheet'] ? 1 : 0);
    }

    /** Staff only: add a project's bundled photos. */
    public function importBundled(string $id): RedirectResponse
    {
        return $this->importBundle(Project::query()->find($id) ?? abort(404), '/admin/projects/');
    }

    /** Staff only: add a product's bundled photos and datasheet. */
    public function importBundledProduct(string $id): RedirectResponse
    {
        return $this->importBundle(Product::query()->find($id) ?? abort(404), '/admin/products/');
    }

    /** Staff only: add a package's bundled photos (resources/package-photos/<slug>/). */
    public function importBundledPackage(string $id): RedirectResponse
    {
        return $this->importBundle(Package::query()->find($id) ?? abort(404), '/admin/packages/');
    }

    /**
     * Adds the bundled files the same way as an upload (photos in order, with alt text and captions; the first
     * becomes the cover if there is none). Files already on the record are skipped, so pressing it twice is safe.
     */
    private function importBundle(Project|Product|Package $owner, string $editBase): RedirectResponse
    {
        $edit = $editBase.$owner->getKey();
        $dir = self::bundledDir($owner) ?? abort(404);
        $isProject = $owner instanceof Project;
        $column = $isProject ? 'project_id' : ($owner instanceof Package ? 'package_id' : 'product_id');
        $folder = $isProject ? 'projects' : ($owner instanceof Package ? 'packages' : 'products');
        $missing = self::bundledMissing($owner, $dir);
        $added = 0;
        foreach ($missing['photos'] as $p) {
            $file = basename((string) ($p['file'] ?? ''));
            $path = $dir.'/'.$file;
            if ($file === '' || ! is_file($path)) {
                continue;
            }
            // "replace_poster": true (packages) = a new version of the poster: it takes the place of the current poster
            // (the first portrait image), keeping its order and cover, like "Replace image"; the old file is removed.
            // "replaces": "<file name>" = a new version of that image of the record (any image), replaced the same way.
            if ((! empty($p['replace_poster']) && $owner instanceof Package) || ! empty($p['replaces'])) {
                $poster = ! empty($p['replaces'])
                    ? MediaAsset::query()->where($column, $owner->getKey())->where('kind', 'image')->where('file_name', basename((string) $p['replaces']))->first()
                    : MediaAsset::query()->where('package_id', $owner->getKey())->where('kind', 'image')
                        ->orderBy('sort_order')->get()->first(fn ($m) => $m->width && $m->height && $m->height > $m->width);
                if ($poster) {
                    $key = $folder.'/'.$owner->getKey().'/'.Str::uuid();
                    $img = ImageProcessor::process(new \Illuminate\Http\UploadedFile($path, $file, null, null, true), MediaStore::path($key));
                    if (isset($img['error'])) {
                        return $this->done($edit, $file.': '.$img['error'].($added ? " ({$added} file(s) were added before it.)" : ''), true);
                    }
                    $old = clone $poster;
                    MediaAsset::query()->whereKey($poster->id)->update([
                        'storage_key' => $key, 'widths' => json_encode($img['widths']), 'width' => $img['width'], 'height' => $img['height'], 'bytes' => $img['bytes'],
                        'file_name' => $file, 'alt' => mb_substr(trim((string) ($p['alt'] ?? '')), 0, 300) ?: $poster->alt, 'updated_at' => now(),
                    ]);
                    MediaStore::deleteFiles($old);
                    $added++;

                    continue;
                }
            }
            $assetId = (string) Str::uuid();
            $key = $folder.'/'.$owner->getKey().'/'.$assetId;
            $img = ImageProcessor::process(new \Illuminate\Http\UploadedFile($path, $file, null, null, true), MediaStore::path($key));
            if (isset($img['error'])) {
                return $this->done($edit, $file.': '.$img['error'].($added ? " ({$added} file(s) were added before it.)" : ''), true);
            }
            DB::transaction(function () use ($owner, $column, $assetId, $key, $p, $file, $img) {
                $existing = MediaAsset::query()->where($column, $owner->getKey())->where('kind', 'image')->lockForUpdate()->get(['sort_order', 'is_cover']);
                MediaAsset::query()->create([
                    'id' => $assetId, 'kind' => 'image', 'storage_key' => $key, $column => $owner->getKey(),
                    'alt' => mb_substr(trim((string) ($p['alt'] ?? '')), 0, 300) ?: ($owner->title ?? $owner->name),
                    'caption' => mb_substr(trim((string) ($p['caption'] ?? '')), 0, 300) ?: null, 'file_name' => $file,
                    'widths' => $img['widths'], 'width' => $img['width'], 'height' => $img['height'], 'bytes' => $img['bytes'],
                    'is_cover' => ! $existing->contains('is_cover', true),
                    'sort_order' => ((int) $existing->max('sort_order')) + 10,
                ]);
            });
            $added++;
        }
        if ($sheet = $missing['datasheet']) {
            $name = basename($sheet);
            $check = ImageProcessor::checkPdf(new \Illuminate\Http\UploadedFile($sheet, $name, 'application/pdf', null, true));
            if (isset($check['error'])) {
                return $this->done($edit, $name.': '.$check['error'], true);
            }
            $key = 'products/'.$owner->getKey().'/'.Str::uuid();
            $target = MediaStore::path($key);
            if (! @mkdir($target, 0775, true) || ! @copy($sheet, $target.'/'.MediaAsset::PDF_FILES['datasheet'])) {
                return $this->done($edit, 'The datasheet could not be stored. Please try again.', true);
            }
            MediaAsset::query()->create(['kind' => 'datasheet', 'storage_key' => $key, 'product_id' => $owner->getKey(), 'alt' => '', 'file_name' => mb_substr($name, 0, 200), 'bytes' => $check['bytes'], 'widths' => []]);
            $added++;
        }

        return $this->done($edit, $added ? "{$added} file(s) added." : 'All the files are already on this '.($isProject ? 'project' : 'product').'.');
    }

    /** Replace the file, keeping alt text, caption, order and cover. New key, so caches of the old file are not reused. */
    public function replace(Request $request, string $asset): RedirectResponse
    {
        $m = MediaAsset::query()->where('kind', 'image')->find($asset) ?? abort(404);
        [, $cfg, $ownerKey] = $this->ownerOf($m);
        $edit = $cfg['edit'].$ownerKey;
        [$folder, $owner] = explode('/', $m->storage_key);
        $key = "{$folder}/{$owner}/".Str::uuid();
        $img = ImageProcessor::process($request->file('file'), MediaStore::path($key));
        if (isset($img['error'])) {
            return redirect($edit.'#img-'.$m->id)->withErrors(['file' => $img['error']], 'rep'.$m->id);
        }
        $old = clone $m;
        $updated = MediaAsset::query()->whereKey($m->id)->where('storage_key', $m->storage_key)->update([
            'storage_key' => $key, 'widths' => json_encode($img['widths']), 'width' => $img['width'], 'height' => $img['height'], 'bytes' => $img['bytes'],
            'file_name' => mb_substr((string) $request->file('file')->getClientOriginalName(), 0, 200), 'updated_at' => now(),
        ]);
        if (! $updated) {
            MediaStore::deleteFiles(new MediaAsset(['storage_key' => $key, 'kind' => 'image', 'widths' => $img['widths']]));

            return $this->done($edit, 'This image was changed by someone else. Reload the page and try again.', true);
        }
        MediaStore::deleteFiles($old);

        return $this->done($edit, 'Image replaced.');
    }

    public function text(Request $request, string $asset): RedirectResponse
    {
        $m = MediaAsset::query()->find($asset) ?? abort(404);
        [, $cfg, $ownerKey] = $this->ownerOf($m);
        $alt = trim((string) $request->input('alt'));
        $caption = trim((string) $request->input('caption')) ?: null;
        if (mb_strlen($alt) < 3 || mb_strlen($alt) > 300 || ($caption && mb_strlen($caption) > 300)) {
            return redirect($cfg['edit'].$ownerKey.'#img-'.$m->id)->withInput(['asset' => $m->id, 'alt' => $alt, 'caption' => $caption])
                ->withErrors(['alt' => mb_strlen($alt) < 3 ? 'Alternative text must be at least 3 characters.' : 'Alternative text and caption must be 300 characters or fewer.'], 'img'.$m->id);
        }
        $fill = ['alt' => $alt, 'caption' => $caption];
        // Blog photos: banner framing (where the faces are). Blank = automatic.
        if ($m->blog_post_id !== null && $request->has('focus_y')) {
            $f = (string) $request->input('focus_y');
            $fill['focus_y'] = $f === '' ? null : max(0, min(100, (int) $f));
        }
        $m->forceFill($fill)->save();
        PublicContent::flush();

        return redirect($cfg['edit'].$ownerKey.'#img-'.$m->id)->with('media_status', 'Image details saved.');
    }

    /** Cover / earlier / later / delete. */
    public function op(Request $request, string $asset): RedirectResponse
    {
        $m = MediaAsset::query()->find($asset) ?? abort(404);
        [, $cfg, $ownerKey] = $this->ownerOf($m);
        $edit = $cfg['edit'].$ownerKey;
        $op = $request->input('op');
        $siblings = fn () => MediaAsset::query()->where($cfg['column'], $ownerKey)->where('kind', $m->kind)->orderBy('sort_order')->orderBy('created_at');

        if ($op === 'cover') {
            DB::transaction(function () use ($siblings, $m) {
                $siblings()->lockForUpdate()->get();
                $siblings()->where('id', '!=', $m->id)->update(['is_cover' => false]);
                MediaAsset::query()->whereKey($m->id)->update(['is_cover' => true]);
            });

            return $this->done($edit, 'Cover image updated.');
        }
        if ($op === 'up' || $op === 'down') {
            DB::transaction(function () use ($siblings, $m, $op) {
                $ids = $siblings()->lockForUpdate()->pluck('id')->all();
                $i = array_search($m->id, $ids, true);
                $j = $i + ($op === 'up' ? -1 : 1);
                if ($i === false || $j < 0 || $j >= count($ids)) {
                    return;
                }
                [$ids[$i], $ids[$j]] = [$ids[$j], $ids[$i]];
                foreach ($ids as $pos => $id) {
                    MediaAsset::query()->whereKey($id)->update(['sort_order' => ($pos + 1) * 10]);
                }
            });

            return $this->done($edit, 'Order updated.');
        }
        if ($op === 'delete') {
            $wasCover = $m->is_cover;
            $deleted = MediaAsset::query()->whereKey($m->id)->delete();
            if (! $deleted) {
                return $this->done($edit, 'This image was already removed.', true);
            }
            MediaStore::deleteFiles($m);
            if ($wasCover && ($next = $siblings()->first())) {
                $next->forceFill(['is_cover' => true])->save();
            }

            return $this->done($edit, 'Image deleted.');
        }
        abort(400);
    }

    /** Upload or replace a product datasheet (PDF). The working datasheet is kept until the new one is stored. */
    public function datasheet(Request $request, string $product): RedirectResponse
    {
        return $this->storePdf($request, $product, 'datasheet');
    }

    public function deleteDatasheet(string $product): RedirectResponse
    {
        return $this->removePdf($product, 'datasheet');
    }

    /** Upload or replace a product user manual (PDF). Works the same way as the datasheet. */
    public function manual(Request $request, string $product): RedirectResponse
    {
        return $this->storePdf($request, $product, 'manual');
    }

    public function deleteManual(string $product): RedirectResponse
    {
        return $this->removePdf($product, 'manual');
    }

    /**
     * Points the user manual at the manufacturer's own copy (for manuals too large to upload).
     * Replaces an uploaded manual; no file is stored. The link is kept in the asset's caption.
     */
    public function manualLink(Request $request, string $product): RedirectResponse
    {
        $p = Product::query()->find($product) ?? abort(404);
        $edit = '/admin/products/'.$p->id;
        $url = trim((string) $request->input('url', ''));
        if (strlen($url) > 300 || ! preg_match('#^https://[A-Za-z0-9.-]+\.[A-Za-z]{2,}(/[^\s<>"]*)?$#', $url) || filter_var($url, FILTER_VALIDATE_URL) === false) {
            return redirect($edit.'#manual')->withErrors(['url' => 'Enter the full https:// address of the manufacturer’s PDF (up to 300 characters).'], 'manual')->withInput();
        }
        $name = mb_substr(rawurldecode(basename((string) parse_url($url, PHP_URL_PATH))) ?: 'user-manual.pdf', 0, 200);
        $old = MediaAsset::query()->where('product_id', $p->id)->where('kind', 'manual')->first();
        if ($old) {
            $oldFiles = clone $old;
            $old->forceFill(['caption' => $url, 'file_name' => $name, 'bytes' => null])->save();
            MediaStore::deleteFiles($oldFiles);   // removes an uploaded file it replaces (nothing if it was a link)
        } else {
            MediaAsset::query()->create(['kind' => 'manual', 'storage_key' => "products/{$p->id}/".Str::uuid(), 'product_id' => $p->id, 'alt' => '', 'caption' => $url, 'file_name' => $name, 'widths' => []]);
        }
        PublicContent::flush();

        return $this->sheetDone($edit, 'manual', $old ? 'User manual link saved.' : 'User manual link added.');
    }

    /** Stores a product PDF of the given kind (datasheet | manual); the working file is kept until the new one is stored. */
    private function storePdf(Request $request, string $product, string $kind): RedirectResponse
    {
        $label = self::PDF_LABELS[$kind];
        $p = Product::query()->find($product) ?? abort(404);
        $edit = '/admin/products/'.$p->id;
        $check = ImageProcessor::checkPdf($request->file('file'));
        if (isset($check['error'])) {
            return $this->sheetDone($edit, $kind, $check['error'], true);
        }
        $old = MediaAsset::query()->where('product_id', $p->id)->where('kind', $kind)->first();
        $key = "products/{$p->id}/".Str::uuid();
        $dir = MediaStore::path($key);
        if (! @mkdir($dir, 0775, true) || ! $request->file('file')->move($dir, MediaAsset::PDF_FILES[$kind])) {
            return $this->sheetDone($edit, $kind, "The {$label} could not be stored. Please try again.", true);
        }
        $name = mb_substr((string) $request->file('file')->getClientOriginalName(), 0, 200);
        if ($old) {
            // caption => null: an uploaded file replaces a manual that was a link.
            $ok = MediaAsset::query()->whereKey($old->id)->where('storage_key', $old->storage_key)->update(['storage_key' => $key, 'file_name' => $name, 'bytes' => $check['bytes'], 'caption' => null, 'updated_at' => now()]);
            if (! $ok) {
                MediaStore::deleteFiles(new MediaAsset(['storage_key' => $key, 'kind' => $kind]));

                return $this->sheetDone($edit, $kind, "The {$label} was changed by someone else. Reload and try again.", true);
            }
            MediaStore::deleteFiles($old);
        } else {
            MediaAsset::query()->create(['kind' => $kind, 'storage_key' => $key, 'product_id' => $p->id, 'alt' => '', 'file_name' => $name, 'bytes' => $check['bytes'], 'widths' => []]);
        }

        PublicContent::flush();

        return $this->sheetDone($edit, $kind, ucfirst($label).($old ? ' replaced.' : ' uploaded.'));
    }

    private function removePdf(string $product, string $kind): RedirectResponse
    {
        $m = MediaAsset::query()->where('product_id', $product)->where('kind', $kind)->first() ?? abort(404);
        $m->delete();
        MediaStore::deleteFiles($m);
        PublicContent::flush();

        return $this->sheetDone('/admin/products/'.$product, $kind, ucfirst(self::PDF_LABELS[$kind]).' removed.');
    }

    private const PDF_LABELS = ['datasheet' => 'datasheet', 'manual' => 'user manual'];

    /** PDF feedback is shown in that PDF's section (#datasheet or #manual), next to its controls. */
    private function sheetDone(string $edit, string $kind, string $message, bool $error = false): RedirectResponse
    {
        $to = redirect($edit.'#'.$kind);

        return $error ? $to->withErrors(['file' => $message], $kind) : $to->with($kind.'_status', $message);
    }
}
