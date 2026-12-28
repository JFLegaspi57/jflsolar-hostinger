{{-- Welcome email to a new member (HTML). Same text as the welcome newsletter sent on 17 Nov 2026, with the "what our website can do" poster (Dec 2026; v3 adds Solar PV System Plans and the PV Calculator; v4 adds Job Openings and Technical Support). --}}
@php
    $a = 'color:#1d4ed8;';
    $h = 'margin:22px 0 4px;font-size:17px;color:#111827;';
    $link = fn (string $path, ?string $label = null) => '<a href="'.e($u($path)).'" style="'.$a.'">'.e($label ?? preg_replace('#^https?://(www\.)?#', '', $u($path))).'</a>';
@endphp
<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Welcome to JFL Solar</title></head>
<body style="margin:0;padding:16px;background:#ffffff;">
<div style="font-family:Arial,Helvetica,sans-serif;max-width:680px;margin:0 auto;font-size:15px;line-height:1.6;color:#111827;">
<p>Hello{{ $name !== '' ? ' '.$name : '' }},</p>
<p>On behalf of the whole JFL Solar team, <b>thank you</b> for signing up and for being part of our growing community.</p>
<p>When we started JFL Solar, our goal was simple: to help Filipinos build Solar PV Systems the right way, with quality materials, honest advice and real technical support. Seeing so many of you join us, ask questions and learn with us means more to us than we can say. You are the reason we keep going.</p>
<p>Here is what our website can do for you, at a glance:</p>
<p style="margin:12px 0 18px;"><a href="{{ $u('/') }}"><img src="{{ $u('/images/welcome-website-features-1080-v4.jpg') }}" width="680" style="display:block;width:100%;max-width:680px;height:auto;border:0;border-radius:8px;" alt="Your Solar PV System starts at jflsolar.ph, open 24/7 online. Shop Online: add solar panels, inverters, batteries and parts to your cart, order online and pay at pickup. Instant quotation: pick a Solar PV package, customize it and download your quotation (PDF) in seconds. NEW, members: Make your Solar PV System Plans: your SLD, block diagram and site plans (PV-1 to PV-3), drawn as you type, only ₱2,500 for the first 100 plan sets and FREE when you buy your materials from us. PV Calculator: find out how much solar you need, then turn the result into your plans in one click. Build Your Own: choose your inverter, panels and battery, every part shows its price as you go. Make your own quotation (members): list the materials you need at today's website prices and send it for a formal quotation. Price list (members): all our products in one PDF, updated every Sunday. Online course (members): The Fundamentals of Solar PV System, with JF Legaspi. And more: solar forum, delivery rates, our installed projects, and training and seminars. Free technical support for everyone who buys their supplies from us. NEW: Job Openings, we're hiring a Sales Assistant and a Solar PV Engineer. Sign up free at www.jflsolar.ph. Sales: 0969 471 2098. Sagot ka namin!"></a></p>
<p>To help you get the most out of your membership, here is a quick tour of everything you can do on {!! $link('/', 'jflsolar.ph') !!}.</p>

<h3 style="{{ $h }}">1. Your account</h3>
<p style="margin-top:0">Sign in and open the <b>Account</b> menu at the top of the page. From there you can go straight to <b>Your Cart</b>, <b>Your Quotations</b>, <b>Price List</b>, <b>Online Course</b>, <b>Your Orders</b> and the <b>Forum</b>. On your account page you can also add a profile photo, update your details and choose whether you receive our promos and news.<br>{!! $link('/account') !!}</p>

<h3 style="{{ $h }}">2. Learn</h3>
<ul style="margin-top:0;padding-left:20px;">
<li><b>Online Course: The Fundamentals of Solar PV System</b>. 25 lessons in English and Tagalog, from the basics of solar energy to sizing, protection devices, diagrams, PV*SOL, financial analysis and proposals. Each lesson ends with 7 questions: write your answer and the website tells you right away if you got it right. At the end of each lesson you see if you passed, and your account remembers where you left off. A certificate of completion is available on request for a fee of ₱2,500. To qualify, you must complete the whole course on your own, with every answer written in your own words, without the aid of AI tools like ChatGPT or similar apps. It is issued after an assessment of your learning and a number of on-the-job training (OJT) sessions as your hands-on training from any solar installation company near you.<br>{!! $link('/courses/solar-pv-system-design') !!}</li>
<li><b>Technical guides</b>, in English and Filipino: how a hybrid, a grid-tied and an off-grid Solar PV System work, and net metering in the Philippines.<br>{!! $link('/hybrid-pv-system-guide', 'Hybrid guide') !!} · {!! $link('/grid-tied-pv-system-guide', 'Grid-tied guide') !!} · {!! $link('/off-grid-pv-system-guide', 'Off-grid guide') !!} · {!! $link('/net-metering', 'Net metering guide') !!}</li>
<li><b>FAQ</b>: answers to the questions we hear most, also in Tagalog.<br>{!! $link('/faq') !!}</li>
<li><b>Blog</b>: notes, lessons and stories from the field and from our visits to the factories of the brands we carry.<br>{!! $link('/blog') !!}</li>
</ul>

<h3 style="{{ $h }}">3. Plan your Solar PV System</h3>
<ul style="margin-top:0;padding-left:20px;">
<li><b>PV Calculator</b>: get an idea of how much solar you need, then press <b>Make Your Solar PV System Plans</b> to turn the result into your plans.<br>{!! $link('/pv-calculator') !!}</li>
<li><b>NEW: Make your Solar PV System Plans</b> (members): your single line diagram (SLD), block diagram and site plans (PV-1 to PV-3), drawn as you type. Only ₱2,500 for the first 100 plan sets, and <b>free</b> when you buy your materials from us.<br>{!! $link('/services/sld-block-diagram') !!}</li>
<li><b>Packages</b>: Materials Only bundles (Duo and Trio Package Combos), Hybrid Solar PV DIY Kits, <b>Build Your Own</b> with a price for every part, and Complete packages with installation (Introductory and Full Packages). You can also compare packages side by side.<br>{!! $link('/packages') !!}</li>
<li><b>Instant quotation</b>: pick a Solar PV package, customize it and download your quotation (PDF) in seconds.<br>{!! $link('/packages') !!}</li>
<li><b>Build Your Own</b>: choose your inverter, panels and battery. Every part shows its price as you go.<br>{!! $link('/packages/build-your-own') !!}</li>
<li><b>Make your own quotation</b> (members): list the materials you need at today's website prices and send it to us for a formal quotation. It stays in your account.<br>{!! $link('/account/quotation') !!}</li>
<li><b>Services</b>: installation, supply, consultation, training &amp; seminars, and SLD &amp; block diagrams.<br>{!! $link('/services') !!}</li>
</ul>

<h3 style="{{ $h }}">4. Buy</h3>
<ul style="margin-top:0;padding-left:20px;">
<li><b>Shop Online</b>: add solar panels, inverters, batteries and parts to your cart. Order online, pay at pickup.<br>{!! $link('/products') !!}</li>
<li><b>Price list</b> (members): all our products in one PDF, updated every Sunday. Sign in to download.<br>{!! $link('/account/price-list') !!}</li>
<li><b>Our Brands</b>: the brands we have tested and trust.<br>{!! $link('/brands') !!}</li>
<li><b>Payment Methods</b>: cash, GCash, bank transfer, check (it must clear before pickup) and card at our warehouse (credit card payments have additional charges). We do not offer cash on delivery (COD).<br>{!! $link('/payment-methods') !!}</li>
<li><b>Delivery Rates</b>: besides pickup, we also deliver via Lalamove. See the estimated delivery fees from our warehouse in Dasmariñas, Cavite.<br>{!! $link('/delivery-rates') !!}</li>
</ul>

<h3 style="{{ $h }}">5. Community and help</h3>
<ul style="margin-top:0;padding-left:20px;">
<li><b>Forum</b>: ask questions, share your setup and help other members.<br>{!! $link('/forum') !!}</li>
<li><b>Buckny, our chat assistant</b>: tap the chat button at the bottom right of any page for quick answers.</li>
<li><b>Technical Support</b>: how to reach our technical team, and our support hours.<br>{!! $link('/technical-support') !!}</li>
<li><b>Projects</b>: photos and details of the residential, commercial and industrial Solar PV Systems we have worked on.<br>{!! $link('/projects') !!}</li>
<li><b>Contact us</b>: send an inquiry, or call or text our Sales team at <b>{{ $phone }}</b>.<br>{!! $link('/contact') !!}</li>
</ul>

<h3 style="{{ $h }}">6. About us and careers</h3>
<ul style="margin-top:0;padding-left:20px;">
<li><b>About Us</b>: who we are, and the story behind our logo.<br>{!! $link('/about') !!}</li>
<li><b>NEW: Job Openings</b>: we're hiring a <b>Sales Assistant</b>, a <b>Solar PV Engineer</b> and an <b>Installer Driver</b> for our team in Dasmariñas, Cavite. Know someone who fits? Send them the link.<br>{!! $link('/job-opening') !!}</li>
</ul>

<div style="margin:24px 0;padding:14px 18px;border:2px solid #ffb004;border-radius:10px;background:#fffaf0;text-align:center;">
<p style="margin:0;font-style:italic;color:#1f2a3c;">&ldquo;We offer free comprehensive and unparalleled technical support, from installation, commissioning, and to troubleshooting, for all clients who purchase their supplies from us.&rdquo;</p>
<p style="margin:8px 0 0;font-size:18px;font-weight:bold;color:#b57800;">Sagot ka namin!</p>
</div>
<p>Once again, maraming salamat po! We are truly grateful for your trust and support.</p>
<p>Learn from the best... learn it the right way!</p>
<p>Warm regards,<br><b>JFL Solar Team</b><br>{!! $link('/', 'www.jflsolar.ph') !!}</p>
<p style="margin-top:24px;font-size:12px;color:#6b7280;">You are receiving this email because you created a member account on jflsolar.ph.@if ($unsubscribeUrl) To stop our promos and news, <a href="{{ $unsubscribeUrl }}" style="color:#6b7280;">unsubscribe here</a>.@else You can choose whether you receive our promos and news on your <a href="{{ $u('/account') }}" style="color:#6b7280;">account page</a>.@endif</p>
</div>
</body>
</html>
