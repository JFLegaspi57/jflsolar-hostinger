<?php

namespace App\Http\Controllers;

use App\Mail\NewInquiry;
use App\Models\Inquiry;
use App\Support\Members;
use App\Support\SldRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;

/** A member sends their plan request (SLD & Block Diagram page): answers, files, payment reference, sheets. */
class SldRequestController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $member = Members::current();
        if (! $member) {
            return response()->json(['ok' => false, 'message' => 'Please sign in first.'], 401);
        }
        $key = 'sld-request:'.$member->id;
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return response()->json(['ok' => false, 'message' => 'You have sent several requests in the last hour. Please wait a little, or call Sales at 0969 471 2098.'], 429);
        }
        $data = json_decode((string) $request->input('data'), true);
        $summary = json_decode((string) $request->input('summary'), true);
        if (! is_array($data) || strlen((string) $request->input('data')) > 60000) {
            return response()->json(['ok' => false, 'message' => 'The form could not be read. Please reload the page and try again.'], 422);
        }
        $data = array_map(fn ($v) => is_string($v) ? mb_substr($v, 0, 2000) : (is_array($v) ? array_slice($v, 0, 20) : $v), $data);
        $plan = in_array($request->input('plan_type'), ['sealed', 'jfl'], true) ? (string) $request->input('plan_type') : 'standard';
        $ref = mb_substr(trim((string) $request->input('pay_ref')), 0, 60);
        foreach (['owner' => "the owner's full name", 'contact' => 'a mobile number', 'email' => 'an email address', 'address' => 'the site address', 'location' => 'the city and province', 'pin' => 'the location pin'] as $k => $label) {
            if (trim((string) ($data[$k] ?? '')) === '') {
                return response()->json(['ok' => false, 'message' => 'Please fill in '.$label.'.'], 422);
            }
        }
        if ($plan === 'jfl' && mb_strlen($ref) < 3) {
            return response()->json(['ok' => false, 'message' => 'Please enter your JFL Solar order, quotation or receipt number.'], 422);
        }
        if ($plan === 'standard' && mb_strlen($ref) < 6) {
            return response()->json(['ok' => false, 'message' => 'Please enter the reference number of your payment.'], 422);
        }
        $files = [];
        $img = fn ($f) => $f && $f->isValid() && $f->getSize() <= 10 * 1024 * 1024 && in_array(strtolower($f->getClientOriginalExtension()), ['jpg', 'jpeg', 'png', 'webp', 'heic', 'pdf'], true);
        foreach (array_slice((array) $request->file('photos', []), 0, 8) as $p) {
            if ($img($p)) {
                $files[] = ['photo', $p];
            }
        }
        if ($img($request->file('pay_proof'))) {
            $files[] = ['payment-receipt', $request->file('pay_proof')];
        }
        if ($img($request->file('logo'))) {
            $files[] = ['company-logo', $request->file('logo')];
        }
        foreach ([1, 2, 3] as $n) {
            $svg = (string) $request->input('sheet'.$n);
            if (str_starts_with($svg, '<svg') && strlen($svg) < 3_000_000 && ! preg_match('/<script|on\w+=|javascript:/i', $svg)) {
                $files[] = ['PV-'.$n, $svg];
            }
        }
        RateLimiter::hit($key, 3600);
        $fee = SldRequests::peso(SldRequests::price());
        if ($plan === 'standard') {
            $data['_price'] = SldRequests::price();
        }
        $r = SldRequests::create($member->id, $plan, $data, is_array($summary) ? $summary : [], $plan === 'jfl' ? 'JFL Solar purchase' : (string) $request->input('pay_method'), $ref, $files);
        $reference = SldRequests::reference($r);

        // Same alert as a website inquiry, so the team sees it right away.
        try {
            $inquiry = Inquiry::query()->create([
                'name' => mb_substr((string) $data['owner'], 0, 100), 'email' => $member->email, 'phone' => mb_substr((string) $data['contact'], 0, 30),
                'inquiry_type' => 'other', 'location' => mb_substr((string) $data['location'], 0, 120),
                'item_label' => mb_substr('Plan request '.$reference.($plan === 'sealed' ? ' (signed and sealed, price on request)' : ($plan === 'jfl' ? ' (free with JFL Solar materials)' : ' ('.$fee.' plan set)')), 0, 200),
                'message' => "Plan request {$reference}\nPlan set: ".($plan === 'sealed' ? 'Signed and sealed (price on request: call the client)' : ($plan === 'jfl' ? 'Free with JFL Solar materials (check the purchase)' : $fee))."\nPayment: ".($plan === 'sealed' ? '—' : ($plan === 'jfl' ? 'JFL Solar order/quotation no. '.$ref : ((string) $request->input('pay_method')).' ref. '.$ref))."\nSystem: ".($r->system ?? '')."\nOpen it in Admin → Plan requests.",
            ]);
            $to = array_values(array_filter(array_map('trim', explode(',', (string) config('site.inquiry.notify')))));
            if ($to && config('mail.default') !== 'log') {
                Mail::to($to)->send(new NewInquiry($inquiry));
                $inquiry->forceFill(['emailed_at' => now()])->save();
            }
        } catch (\Throwable $e) {
            Log::error('[sld-request] alert failed', ['id' => $r->id, 'error' => $e::class]);
        }

        return response()->json(['ok' => true, 'reference' => $reference, 'sealed' => $plan === 'sealed']);
    }
}
