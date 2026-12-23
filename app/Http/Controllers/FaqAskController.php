<?php

namespace App\Http\Controllers;

use App\Mail\NewInquiry;
use App\Models\Inquiry;
use App\Support\Inquiries;
use App\Support\Members;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;

/** "Ask a question" form on the FAQ page: saved as an inquiry (type "faq") for staff, who can add it to the FAQ. */
class FaqAskController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $back = fn (array $errors = []) => redirect('/faq#ask')->withInput()->withErrors($errors, 'ask');
        if (trim((string) $request->input('website', '')) !== '') { // honeypot
            return redirect('/faq#ask')->with('faq_sent', true);
        }
        $member = Members::current();
        $name = trim((string) ($member?->name ?: $request->input('name', '')));
        $email = trim((string) ($member?->email ?: $request->input('email', '')));
        $question = trim((string) $request->input('question', ''));
        $errors = [];
        if ($name === '' || mb_strlen($name) > 100) {
            $errors['name'] = 'Please enter your name.';
        }
        if (! filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 254) {
            $errors['email'] = 'Please enter a valid email address.';
        }
        if (mb_strlen($question) < 10 || mb_strlen($question) > 1000) {
            $errors['question'] = 'Please write your question (10 to 1,000 characters).';
        }
        if ($errors) {
            return $back($errors);
        }
        $key = 'faq-ask:'.sha1((string) $request->ip());
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return $back(['question' => 'Too many questions in a short time. Please try again later.']);
        }
        RateLimiter::hit($key, 3600);

        $inquiry = Inquiry::create([
            'name' => mb_substr($name, 0, 100), 'email' => $email, 'phone' => $member?->phone,
            'inquiry_type' => 'faq', 'message' => $question, 'status' => 'new',
        ]);
        try {
            $to = Inquiries::notifyTo();
            if ($to && Inquiries::mailReady()) {
                Mail::to($to)->send(new NewInquiry($inquiry));
                $inquiry->forceFill(['emailed_at' => now()])->save();
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect('/faq#ask')->with('faq_sent', true);
    }
}
