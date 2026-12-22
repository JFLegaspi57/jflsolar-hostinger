<?php

namespace App\Mail;

use App\Support\Campaigns;
use App\Support\PublicContent;
use App\Support\Site;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** A newsletter (resources/newsletters/<slug>) to one subscriber. */
class CampaignMail extends Mailable
{
    public function __construct(public string $slug, public string $unsubscribeUrl) {}

    public function envelope(): Envelope
    {
        $subject = Campaigns::get($this->slug)['subject'] ?? Site::NAME;
        if (! Campaigns::viaMailbox() && \App\Support\WelcomeEmail::viaGmail()) {
            return new Envelope(from: new Address((string) config('mail.mailers.gmail.username'), Site::NAME), subject: $subject);
        }
        $s = PublicContent::settings();

        return new Envelope(subject: $subject, replyTo: filled($s->public_email) ? [new Address($s->public_email, Site::NAME)] : []);
    }

    public function content(): Content
    {
        $html = str_replace('{{unsubscribe}}', e($this->unsubscribeUrl), (string) file_get_contents(Campaigns::dir($this->slug).'/email.html'));
        $text = trim(html_entity_decode(strip_tags(preg_replace(['~<br\s*/?>~i', '~</(p|li|tr|div)>~i'], ["\n", "\n\n"], $html)), ENT_QUOTES | ENT_HTML5, 'UTF-8'));

        return new Content(view: 'mail.newsletter-body', text: 'mail.campaign-text', with: ['html' => $html, 'plain' => preg_replace("/\n{3,}/", "\n\n", $text), 'dir' => Campaigns::dir($this->slug)]);
    }
}
