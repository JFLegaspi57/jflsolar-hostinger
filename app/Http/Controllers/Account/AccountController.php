<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Support\Input;
use App\Support\Members;
use App\Support\Newsletter;
use App\Support\Passwords;
use App\Support\Shop;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

/** The member's own account page: details, newsletter choice, password and past orders. */
class AccountController extends Controller
{
    /** Your Orders on its own page (from the Account menu). */
    public function orders(): View
    {
        $member = Members::current() ?? abort(redirect('/login?next=%2Faccount%2Forders'));
        $orders = Shop::hasTables() && \Illuminate\Support\Facades\Schema::hasColumn('orders', 'member_id')
            ? Order::query()->where('member_id', $member->id)->withCount('items')->latest('id')->limit(200)->get()
            : collect();

        return view('pages.account.subpage', ['section' => 'orders', 'heading' => 'Your Orders', 'path' => '/account/orders', 'orders' => $orders]);
    }

    /** Downloads: every product datasheet and user manual on the website, by brand (signed-in members only). */
    public function downloads(): View
    {
        Members::current() ?? abort(redirect('/login?next=%2Faccount%2Fdownloads'));
        $products = \App\Support\PublicContent::snapshot()['products']
            ->filter(fn ($p) => $p->datasheet || $p->manual)
            ->sortBy(fn ($p) => mb_strtolower(($p->category?->name ?? '').' '.$p->name));
        $brands = $products->groupBy(fn ($p) => trim((string) $p->brand) !== '' ? trim((string) $p->brand) : 'Other')
            ->sortKeys(SORT_NATURAL | SORT_FLAG_CASE);
        if ($brands->has('Other')) {
            $brands = $brands->except('Other')->put('Other', $brands->get('Other'));
        }

        return view('pages.account.downloads', ['brands' => $brands, 'count' => $products->count()]);
    }

    /** Online Course on its own page: the member's course record (from the Account menu). */
    public function course(): View
    {
        $member = Members::current() ?? abort(redirect('/login?next=%2Faccount%2Fcourse'));

        return view('pages.account.subpage', ['section' => 'course', 'heading' => 'Online Course', 'path' => '/account/course', 'courseRecord' => \App\Support\CourseResults::record($member->id), 'courseStarted' => \App\Support\CourseResults::started($member->id), 'nextStep' => \App\Support\Course::canView() ? \App\Support\CourseResults::nextStep($member->id) : null]);
    }

    /** The DIY Solar PV installation tutorial videos (signed-in members only). */
    public function tutorial(): View
    {
        Members::current() ?? abort(redirect('/login?next=%2Faccount%2Fdiy-tutorial'));

        return view('pages.account.diy-tutorial', ['videos' => \App\Support\DiyTutorial::videos()]);
    }

    /** Small preview of the member's own certificate ("PREVIEW" mark until paid). */
    public function certificateThumb(Request $request): \Illuminate\Http\Response
    {
        $member = Members::current() ?? abort(404);
        $cert = \App\Support\CourseCertificates::for($member->id);
        $jpg = $cert ? \App\Support\CourseCertificates::thumbnail($cert, $request->integer('page', 1)) : null;
        abort_unless($jpg, 404);

        return response($jpg, 200, ['Content-Type' => 'image/jpeg', 'Cache-Control' => 'private, max-age=600', 'X-Content-Type-Options' => 'nosniff']);
    }

    /** The GCash QR code for the certificate payment (signed-in members only). */
    public function certificateQr(): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        abort_unless((Members::current() || auth('web')->user()) && is_file(\App\Support\CourseCertificates::qrFile()), 404);

        return response()->file(\App\Support\CourseCertificates::qrFile(), ['Content-Type' => 'image/jpeg', 'Cache-Control' => 'private, max-age=86400']);
    }

    /** The full certificate, only after the GCash payment is marked paid. */
    public function certificateDownload(): \Symfony\Component\HttpFoundation\BinaryFileResponse|RedirectResponse
    {
        $member = Members::current() ?? abort(redirect('/login?next=%2Faccount'));
        $cert = \App\Support\CourseCertificates::for($member->id);
        if (! $cert || ! $cert->paid_at) {
            return redirect('/account#course')->with('status_error', 'Your certificate can be downloaded once the GCash payment is confirmed.');
        }
        $pdf = \App\Support\CourseCertificates::path($cert, 'pdf');
        $path = $pdf ?? \App\Support\CourseCertificates::path($cert, 'image');
        abort_unless($path, 404);
        $name = 'Certificate-'.$cert->ctn.($pdf ? '.pdf' : '.png');

        return response()->download($path, $name, ['Content-Type' => $pdf ? 'application/pdf' : 'image/png', 'Cache-Control' => 'private, no-store']);
    }

    public function certificateReference(Request $request): RedirectResponse
    {
        $member = Members::current() ?? abort(redirect('/login?next=%2Faccount'));
        $error = \App\Support\CourseCertificates::submitReference($member->id, (string) $request->input('reference'));

        return redirect('/account#course')->with($error ? 'status_error' : 'status', $error ?? 'Thank you! We received your GCash reference number and will unlock your certificate as soon as the payment is confirmed.');
    }

    public function certificateWarningSeen(): RedirectResponse
    {
        $member = Members::current() ?? abort(redirect('/login?next=%2Faccount'));
        \App\Support\CourseCertificates::warningSeen($member->id);

        return back();
    }

    /** The member asks to use a new email address; it takes effect only after they confirm it from that inbox. */
    public function changeEmail(Request $request): RedirectResponse
    {
        $member = Members::current() ?? abort(redirect('/login?next=%2Faccount%23email'));
        $email = mb_strtolower(trim(Input::str($request, 'email')));
        $back = fn (string $msg) => redirect('/account#email')->withInput(['email' => $email])->withErrors(['email' => $msg]);
        if (! filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 190) {
            return $back('Please enter a valid email address, e.g. juan@gmail.com.');
        }
        if ($email === mb_strtolower($member->email)) {
            return $back('That is already the email on your account.');
        }
        if (\App\Models\Member::query()->where('email', $email)->exists()) {
            return $back('Another account already uses this email. Sign in with it, or use a different address.');
        }
        $token = \App\Support\EmailChange::start($member, $email);
        try {
            \Illuminate\Support\Facades\Mail::to($email)->send(new \App\Mail\MemberEmailChange($member, \App\Support\Site::url('/account/email/confirm/'.$token)));
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('[members] email change mail failed', ['error' => $e::class]);

            return $back('We could not send the confirmation email just now. Please try again in a few minutes.');
        }

        return redirect('/account#email')->with('account_status', 'We sent a confirmation link to '.$email.'. Open it within 24 hours to finish the change. No email? Check your spam folder.');
    }

    /** Confirmation link from the new inbox: apply the email change. */
    public function confirmEmail(string $token): RedirectResponse
    {
        $member = \App\Support\EmailChange::confirm($token);
        $to = Members::current() ? '/account#email' : '/login';
        if (! $member) {
            return redirect($to)->with('account_error', 'This confirmation link has expired or was already used. Please enter your new email again on your account page.');
        }

        return redirect($to)->with('account_status', 'Your email is now '.$member->email.'. Use it the next time you sign in.');
    }

    /** The member closes a personal message from JFL Solar. */
    public function closeMessage(int $id): RedirectResponse
    {
        $member = Members::current() ?? abort(redirect('/login?next=%2Faccount'));
        \App\Support\MemberMessages::close($member->id, $id);

        return redirect('/account');
    }

    public function show(): View|RedirectResponse
    {
        $member = Members::current() ?? abort(redirect('/login?next=%2Faccount'));
        Members::ensureTables();   // adds the profile columns on sites created before they existed
        $orders = Shop::hasTables() && \Illuminate\Support\Facades\Schema::hasColumn('orders', 'member_id')
            ? Order::query()->where('member_id', $member->id)->withCount('items')->latest('id')->limit(50)->get()
            : collect();

        return view('pages.account.show', [
            'member' => $member,
            'orders' => $orders,
            'subscribed' => Newsletter::isSubscribed($member->email),
            'basket' => Shop::visible() ? Shop::summary() : null,
            'forumLatest' => \App\Support\Forum::hasTables()
                ? \App\Models\ForumTopic::query()->where('status', 'published')->orderByDesc('last_post_at')->limit(5)->get()
                : collect(),
            'courseRecord' => \App\Support\CourseResults::record($member->id),
            'courseStarted' => \App\Support\CourseResults::started($member->id),
            'nextStep' => \App\Support\Course::canView() ? \App\Support\CourseResults::nextStep($member->id) : null,
            'quoteCount' => (function () use ($member) {
                \App\Support\Quotations::ensureTables();

                return \App\Models\MemberQuote::query()->where('member_id', $member->id)->count();
            })(),
            'forumMine' => \App\Support\Forum::hasTables()
                ? \App\Models\ForumPost::query()->with('topic')->where('member_id', $member->id)->latest('id')->limit(5)->get()
                : collect(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $member = Members::current() ?? abort(redirect('/login?next=%2Faccount'));
        $name = trim(Input::str($request, 'name'));
        $phone = trim(Input::str($request, 'phone'));
        $errors = [];
        if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
            $errors['name'] = 'Please enter your name.';
        }
        $digits = preg_replace('/\D/', '', $phone);
        if ($phone !== '' && (! preg_match('/^[0-9+()\s-]{7,30}$/', $phone) || strlen($digits) < 7 || strlen($digits) > 15)) {
            $errors['phone'] = 'Please enter a mobile or phone number, e.g. 0917 123 4567, or leave it empty.';
        }
        if ($errors) {
            return redirect('/account#details')->withInput(['name' => $name, 'phone' => $phone])->withErrors($errors);
        }
        $member->forceFill(['name' => $name, 'phone' => $phone ?: null])->save();
        if ($request->input('newsletter') === '1') {
            Newsletter::subscribe($member->email, $member->name, 'account');
        } else {
            Newsletter::unsubscribeEmail($member->email);
        }

        return redirect('/account#details')->with('account_status', 'Your details were saved.');
    }

    public function password(Request $request): RedirectResponse
    {
        $member = Members::current() ?? abort(redirect('/login?next=%2Faccount'));
        if (! Hash::check(Input::str($request, 'current_password'), $member->password)) {
            return redirect('/account#password')->withErrors(['current_password' => 'Your current password is not correct.']);
        }
        if ($problem = Passwords::problem(Input::str($request, 'password'), Input::str($request, 'password_confirmation'), $member->email)) {
            return redirect('/account#password')->withErrors(['password' => $problem]);
        }
        $member->forceFill(['password' => Input::str($request, 'password'), 'remember_token' => Str::random(60)])->save();
        // Signs out "remember me" on other devices; keeps this browser signed in.
        Auth::guard('member')->login($member);
        $request->session()->regenerate();
        Members::stampSession($member);   // this browser stays signed in; other sessions end

        return redirect('/account#password')->with('account_status', 'Your password has been changed.');
    }

    /** Profile photo and social links (only the member and staff see them). */
    public function profile(Request $request): RedirectResponse
    {
        $member = Members::current() ?? abort(redirect('/login?next=%2Faccount'));
        Members::ensureTables();
        $back = redirect('/account#profile');
        $links = [];
        $errors = [];
        foreach (Members::SOCIALS as $field => [$label]) {
            $value = Members::socialUrl($field, Input::str($request, $field));
            if ($value === null) {
                $errors[$field] = 'Please paste a link to your '.$label.' page, e.g. '.sprintf(Members::SOCIALS[$field][2], 'yourname').'';
            } else {
                $links[$field] = $value ?: null;
            }
        }
        if ($errors) {
            return $back->withInput($request->only(array_keys(Members::SOCIALS)))->withErrors($errors);
        }

        $photo = $member->photo;
        if ($request->hasFile('photo')) {
            $name = \Illuminate\Support\Str::random(24).'.webp';
            $result = \App\Support\ImageProcessor::avatar($request->file('photo'), Members::photoDir($member).'/'.$name, fullFile: Members::photoDir($member).'/'.Members::fullName($name));
            if (isset($result['error'])) {
                return $back->withInput($request->only(array_keys(Members::SOCIALS)))->withErrors(['photo' => $result['error']]);
            }
            $old = $photo;
            $photo = $name;
        } elseif ($request->input('remove_photo') === '1') {
            $old = $photo;
            $photo = null;
        }
        $member->forceFill($links + ['photo' => $photo])->save();
        if (! empty($old) && $old !== $photo) {
            @unlink(Members::photoDir($member).'/'.basename($old));
            @unlink(Members::photoDir($member).'/'.basename(Members::fullName($old)));
        }

        return $back->with('account_status', 'Your profile was saved.');
    }

    /** Profile photo only (edited from the picture under the cover photo): upload a new one or remove it. */
    public function photoUpdate(Request $request): RedirectResponse
    {
        $member = Members::current() ?? abort(redirect('/login?next=%2Faccount'));
        Members::ensureTables();
        $back = redirect('/account');
        $photo = $old = $member->photo;
        if ($request->hasFile('photo')) {
            $name = Str::random(24).'.webp';
            $result = \App\Support\ImageProcessor::avatar($request->file('photo'), Members::photoDir($member).'/'.$name, fullFile: Members::photoDir($member).'/'.Members::fullName($name));
            if (isset($result['error'])) {
                return $back->withErrors(['photo' => $result['error']]);
            }
            $photo = $name;
        } elseif ($request->input('remove_photo') === '1') {
            $photo = null;
        } else {
            return $back->withErrors(['photo' => 'Choose a photo first.']);
        }
        $member->forceFill(['photo' => $photo])->save();
        if (! empty($old) && $old !== $photo) {
            @unlink(Members::photoDir($member).'/'.basename($old));
            @unlink(Members::photoDir($member).'/'.basename(Members::fullName($old)));
        }

        return $back->with('account_status', $photo === null ? 'Your photo was removed.' : 'Your photo was saved.');
    }

    /** Cover photo (banner) of the account page: upload any photo, or pick one of ours; and its position. */
    public function banner(Request $request): RedirectResponse
    {
        $member = Members::current() ?? abort(redirect('/login?next=%2Faccount'));
        Members::ensureTables();
        $back = redirect('/account');
        $old = (string) ($member->banner ?? '');
        $banner = $old;
        $y = max(0, min(100, (int) $request->input('banner_y', Members::bannerY($member))));
        if ($request->hasFile('banner')) {
            $name = 'banner-'.Str::random(20).'.webp';
            $result = \App\Support\ImageProcessor::banner($request->file('banner'), Members::photoDir($member).'/'.$name);
            if (isset($result['error'])) {
                return $back->withErrors(['banner' => $result['error']]);
            }
            $banner = $name;
        } elseif ($request->input('banner_action') === 'remove') {
            $banner = null;
            $y = 50;
        } elseif (is_string($key = $request->input('preset')) && isset(Members::BANNER_PRESETS[$key])) {   // "" = keep the uploaded photo
            $banner = 'preset:'.$key;
        }
        $member->forceFill(['banner' => $banner, 'banner_y' => $y])->save();
        if (str_starts_with($old, 'banner-') && $old !== $banner) {
            @unlink(Members::photoDir($member).'/'.basename($old));
        }

        return $back->with('account_status', $banner === null ? 'Your cover photo was reset.' : 'Your cover photo was saved.');
    }

    /** The member's uploaded cover photo: shown to the member themselves and to staff only. */
    public function bannerFile(int $member, string $file): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $me = Members::current();
        $staff = auth('web')->user();
        abort_unless(($me && $me->id === $member) || ($staff && $staff->active), 404);
        $m = $me && $me->id === $member ? $me : \App\Models\Member::query()->find($member);
        abort_unless($m && $m->banner === $file, 404);
        $path = Members::photoDir($m).'/'.basename($file);
        abort_unless(is_file($path), 404);

        return response()->file($path, ['Content-Type' => 'image/webp', 'Cache-Control' => 'private, max-age=86400', 'X-Content-Type-Options' => 'nosniff']);
    }

    /** The profile photo: shown to the member themselves and to staff only. */
    public function photo(int $member, string $file): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $me = Members::current();
        $staff = auth('web')->user();
        abort_unless(($me && $me->id === $member) || ($staff && $staff->active), 404);
        $m = $me && $me->id === $member ? $me : \App\Models\Member::query()->find($member);
        abort_unless($m && $m->photo && ($m->photo === $file || Members::fullName($m->photo) === $file), 404);
        $path = Members::photoDir($m).'/'.basename($file);
        if (! is_file($path) && $file !== $m->photo) {
            $path = Members::photoDir($m).'/'.basename($m->photo);   // older uploads: only the square photo exists
        }
        abort_unless(is_file($path), 404);

        return response()->file($path, ['Content-Type' => 'image/webp', 'Cache-Control' => 'private, max-age=86400', 'X-Content-Type-Options' => 'nosniff']);
    }

    /**
     * Deletes the account. Orders stay (sales records) but are no longer linked to it;
     * forum posts stay readable as "Former member"; the email leaves the promo list.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $member = Members::current() ?? abort(redirect('/login?next=%2Faccount'));
        if (! Hash::check(Input::str($request, 'password'), $member->password)) {
            return redirect('/account#delete')->withErrors(['delete_password' => 'Your password is not correct.']);
        }
        \Illuminate\Support\Facades\DB::transaction(function () use ($member) {
            if (Shop::hasTables() && \Illuminate\Support\Facades\Schema::hasColumn('orders', 'member_id')) {
                Order::query()->where('member_id', $member->id)->update(['member_id' => null]);
            }
            if (\App\Support\Forum::hasTables()) {
                \App\Models\ForumTopic::query()->where('member_id', $member->id)->update(['member_id' => null, 'author_name' => 'Former member']);
                \App\Models\ForumPost::query()->where('member_id', $member->id)->update(['member_id' => null, 'author_name' => 'Former member']);
            }
            \Illuminate\Support\Facades\DB::table('member_password_resets')->where('email', $member->email)->delete();
            $member->delete();
        });
        Members::deletePhotos($member);
        Newsletter::unsubscribeEmail($member->email);
        Auth::guard('member')->logout();
        $request->session()->forget(['member_pw', Shop::SESSION_KEY]);
        $request->session()->regenerate();

        return redirect('/')->with('account_status', 'Your account has been deleted.');
    }
}
