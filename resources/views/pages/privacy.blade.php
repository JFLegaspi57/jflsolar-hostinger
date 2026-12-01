<x-site-layout title="Privacy notice" path="/privacy" :reviews-above-footer="false" description="How JFL Solar handles personal information sent through this website's inquiry form.">
    <x-page-header eyebrow="Legal" title="Privacy notice" intro="How we handle the information you send through this website." />
    <x-container class="py-10 sm:py-14">
        <div class="max-w-3xl space-y-8 text-steel-800 [&_h2]:mb-2 [&_h2]:text-xl [&_h2]:font-bold [&_h2]:text-steel-950 [&_li]:ml-5 [&_li]:list-disc">
            <p class="text-sm text-steel-600">Last updated October 31, 2026.</p>

            <section>
                <h2>Who we are</h2>
                <p>JFL Solar, {{ $settings->office_address }}. Phone {{ $settings->phone_display }}@if ($settings->public_email), email {{ $settings->public_email }}@endif. Contact us using these details for any privacy question or request.</p>
            </section>

            <section>
                <h2>What we collect</h2>
                <p>When you send an inquiry we receive the details you enter:</p>
                <ul>
                    <li>your name, and the phone number and/or email address you give us;</li>
                    <li>the type of inquiry, your message, and any package or product you selected;</li>
                    <li>optionally, your city or province and an electricity-bill range.</li>
                </ul>
                <p class="mt-2">Please do not include sensitive personal information (for example government ID numbers or payment details) in your message.</p>
            </section>

            <section>
                <h2>How we use it</h2>
                <p>Only to reply to your inquiry, prepare a quotation, and follow up on the request you made. We do not sell your information or use it for unrelated marketing.</p>
            </section>

            <section>
                <h2>How it is stored</h2>
                <ul>
                    <li>Your inquiry is saved in this website's database, which only signed-in JFL Solar staff can view, and a copy may be emailed to our business inbox.</li>
                    <li>To prevent spam and abuse, the website briefly counts submissions using a one-way, salted fingerprint of your IP address. It cannot be turned back into your IP address, is not stored with your inquiry, and expires automatically within 24 hours.</li>
                    <li>Our hosting provider may keep standard technical access logs for security and reliability.</li>
                    <li>We keep inquiries for as long as needed to handle your request and any resulting quotation or sale, then delete them.</li>
                </ul>
            </section>

            @if (\App\Support\Shop::enabled())
            <section>
                <h2>Online orders</h2>
                <p>When you order online we keep your name, phone number, email address, any notes you add, the items you ordered, where you will pick them up, and how and when you paid{{ \App\Support\Shop::onlinePayment() ? " (for online payments, PayMongo's payment reference)" : '' }}, so we can prepare your order, arrange pickup and keep a record of the sale. Only signed-in JFL Solar staff can view orders, and a copy may be emailed to our business inbox. We keep order records for as long as the law requires us to keep sales records, then delete them.</p>
                @if (\App\Support\Shop::onlinePayment())
                <p>Online payments are handled by PayMongo on its own secure page. To set up the payment we send PayMongo your name, email address, phone number, order number and the items and amounts in your order. You enter your card, GCash, Maya or bank details on PayMongo's page, not ours, and we do not store them. PayMongo processes your payment and sends your receipt under its own privacy policy.</p>
                @endif
                <p>Before you check out, the items in your cart are kept on our server and linked to your browser by the website's session cookie.</p>
            </section>

            @endif
            <section>
                <h2>Accounts</h2>
                <p>If you create an account we keep your name, email address, optional phone number, an optional profile photo and links to your Facebook, YouTube, Instagram or TikTok (seen only by you and our staff), and a scrambled (hashed) form of your password — never the password itself — (if you sign up or sign in with Google or Facebook, we receive only your name, email address and an account number from them, and never your Google or Facebook password) plus when you sign in and your approximate location at the time (city and country, worked out from your internet address, which is not kept). While you are signed in we also record which pages of this website you open and when, linked to your account, so our team can help with your orders and questions; this is not recorded if your browser sends a “Do Not Track” or “Global Privacy Control” signal. Sign-in and page records are kept for about 13 months. Orders you place while signed in are linked to your account so you can see them. Only signed-in JFL Solar staff can see account details. You can change your details, or delete your account, on your account page. Orders stay in our sales records after an account is deleted.</p>
            </section>

            <section>
                <h2>Forum</h2>
                <p>Forum posts are public. They show your first name and the initial of your last name (for example “Maria S.”), never your email, phone number, photo or social links. Staff can see which account wrote a post so they can moderate. Ask us if you would like a post of yours removed.</p>
            </section>

            <section>
                <h2>Promos and news emails</h2>
                <p>If you ask for our promos and news (when creating an account or on your account page), we keep your email address, your name if you gave it, and when and where you signed up, and use them only to send JFL Solar emails. Every email has an unsubscribe link, and you can also unsubscribe on your account page or by contacting us. We do not sell or share the list.</p>
            </section>

            <section>
                <h2>Cookies and tracking</h2>
                <p>The website sets a session cookie needed for the inquiry form's security check{{ \App\Support\Shop::enabled() ? ' and to keep your shopping cart' : '' }}, and people who sign in (customers, or staff managing the website) receive a sign-in cookie; if you tick “Keep me signed in”, that cookie lasts until you sign out. These are strictly necessary.</p>
                <p>To count how many people visit, the website also gives your browser a random visitor number in a cookie (kept for up to about 13 months). We store only a scrambled form of that number, the dates and times it visited, which pages of this website it opened and for how long, and the approximate country and city of each visit — no name, IP address, exact location or activity on other websites — and use it only to see how many new and returning visitors the website has, which pages are useful and roughly where visitors are. A small script on each page measures how long the page is on screen and sends that number to our own server when you leave. The country and city are worked out on our own server from your internet address, using a downloaded location database (IP geolocation by DB-IP); your address is not sent to anyone and is not kept. It is not shared with anyone. If your browser sends a “Do Not Track” or “Global Privacy Control” signal, you are not counted. (If you are signed in to an account, the pages you open are also linked to your account, as described under Accounts.) You can also delete or block cookies in your browser settings.</p>
            </section>

            <section id="tracking">
                <h2>Google Analytics and Meta Pixel</h2>
                @if (\App\Support\Site::tracking())
                    @php $ga = config('site.ga4_id') !== ''; $px = config('site.meta_pixel_id') !== ''; @endphp
                    <p>Only if you choose “Allow” in the cookie notice, this website also uses {{ $ga && $px ? 'Google Analytics (by Google) and the Meta Pixel (by Meta, the company behind Facebook and Instagram)' : ($ga ? 'Google Analytics (by Google)' : 'the Meta Pixel (by Meta, the company behind Facebook and Instagram)') }}. {{ $ga ? 'Google Analytics tells us how many people visit, which pages they open and how they found us.' : '' }} {{ $px ? 'The Meta Pixel tells us which of our Facebook and Instagram ads bring visitors and inquiries, and lets us show our ads to people who visited this website.' : '' }} These services set their own cookies, receive your internet address, browser details and the pages you open here, and process them under their own privacy policies. We never send them what you type in our forms.</p>
                    <p>If you choose “No, thanks”, or your browser sends a “Do Not Track” or “Global Privacy Control” signal, they are not loaded. Your choice is kept in this browser. <button type="button" onclick="if (!window.jflTrackChoice || !window.jflTrackChoice()) document.getElementById('track-off').hidden = false" class="font-semibold text-steel-900 underline">Change your choice</button> <span id="track-off" role="status" hidden>Your browser asks websites not to track you, so these services stay off.</span></p>
                @else
                    <p>This website does not use Google Analytics, the Meta (Facebook) Pixel or other advertising or third-party analytics services.</p>
                @endif
            </section>

            <section>
                <h2>Map on the Contact page</h2>
                <p>The Contact page shows a Google Maps map of our location. When it loads, Google receives your internet address and browser details and may set cookies, under Google’s privacy policy.</p>
            </section>

            <section id="chat">
                <h2>Chat assistant</h2>
                <p>Buckny, the “Ask Buckny” assistant on this website, is run by an artificial intelligence (AI) service, Claude by Anthropic. What you type in the chat, together with the earlier messages of that chat and public information from this website (products, prices, packages and our contact details), is sent to Anthropic so it can write a reply. Anthropic processes it on our behalf to provide the service. We keep chat conversations for {{ \App\Support\ChatLog::KEEP_DAYS }} days so our team can check the answers and improve the service, then they are deleted automatically. We don’t store your IP address with them; we only note the page you chatted from and the type of device (mobile or computer). If you ask us to call you back, we save your name, mobile number, what you need and the last few messages of the chat as an inquiry, handled like the inquiry form above. Your browser also keeps the chat on your device (in its local storage) so you can continue it when you come back; it is forgotten after {{ \App\Support\ChatLog::KEEP_DAYS }} days without a message, or straight away when you tap “Start a new chat”. A member of our team may also read a chat while it is going on and join it to answer you directly; their messages show their name, and Buckny stops answering until they hand the chat back. AI answers can be wrong, so our Sales team confirms prices, stock and orders. Please don't type card numbers, bank details, passwords or ID numbers in the chat.</p>
            </section>

            <section>
                <h2>Messaging apps and phone calls</h2>
                <p>If you contact us by phone, WhatsApp or Viber, those services handle your communication under their own privacy policies.</p>
            </section>

            <section>
                <h2>Your rights</h2>
                <p>Under the Data Privacy Act of 2012 (Republic Act No. 10173) you may ask to access, correct or delete the personal information we hold about you, or object to its processing. Contact us using the details above.</p>
            </section>
        </div>
    </x-container>
</x-site-layout>
