@php($sldChat = trim(($settings->messaging_display ?? '') ?: ($settings->whatsapp_e164 ?? '') ?: ($settings->viber_e164 ?? '')))
@php($sldAsk = $sldChat ? 'message us on WhatsApp or Viber at '.$sldChat : 'call us at 0969 471 2098')
@php($sldFee = \App\Support\SldRequests::peso($sldPrice ?? \App\Support\SldRequests::PRICE))
{{-- SLD & Block Diagram page: members fill in the plan request form; PV-1 to PV-3 draw themselves (public/js/sld-maker.js, sld-form.js). --}}
<link rel="stylesheet" href="/css/sld-form.css?v={{ filemtime(public_path('css/sld-form.css')) }}">
<section class="py-16 sm:py-20 lg:py-24" style="background:#f1f5f9"><div class="w-full sm-wide">
<section class="sm" id="sld-maker" aria-labelledby="sm-title" data-endpoint="/services/sld-block-diagram/request" data-price="{{ $sldFee }}" data-ask="{{ $sldAsk }}">
  <div class="sm-head">
    <p class="sm-eyebrow">For members</p>
    <h2 id="sm-title">Make your solar PV plans</h2>
    @if (($sldSlots ?? 0) > 0)
    <p class="sm-offer"><b>Launch offer: half price</b> Plan set for <b>{{ $sldFee }}</b> instead of ₱5,000 for the first 100 members · <b>{{ $sldSlots }}</b> {{ $sldSlots === 1 ? 'slot' : 'slots' }} left<br><b>FREE</b> when you buy your inverter, solar panels and batteries, or a full system, from JFL Solar</p>
    @endif
    <p class="sm-lead">Fill in the form below and your PV-1 to PV-3 plan sheets, in our plan template, draw themselves as you type. Here is how it works:</p>
  </div>
  <ol class="sm-how" aria-label="How it works">
    <li><b>1</b><span><strong>Fill in the form</strong>Your system, equipment, breakers and site. Your PV-1 to PV-3 sheets draw themselves as you type.</span></li>
    <li><b>2</b><span><strong>Choose your plan set</strong>Free when you buy your materials from us. Otherwise {{ $sldFee }}, or signed and sealed by a licensed electrical engineer.</span></li>
    <li><b>3</b><span><strong>Pay and send</strong>Pay by GCash or bank transfer, enter the reference number, attach the receipt and send.</span></li>
    <li><b>4</b><span><strong>Receive your plans</strong>We check your payment and send PV-1 to PV-3 as a PDF to your email and your account within 2 to 3 working days.</span></li>
  </ol>
  @if ($member)
  <div class="sm-grid">
    <form class="sm-form" id="sm-form" autocomplete="off" onsubmit="return false">
      <fieldset>
        <legend>1. Client and site</legend>
        <p class="sm-hint">All fields in this part are required (<b class="sm-req">*</b>).</p>
        <label class="sm-f"><span>Owner's full name <b class="sm-req" aria-hidden="true">*</b></span><input name="owner" required aria-required="true" maxlength="60" autocomplete="name" placeholder="as it should appear on the plans"></label>
        <div class="sm-2">
          <label class="sm-f"><span>Mobile number <b class="sm-req" aria-hidden="true">*</b></span><input name="contact" required aria-required="true" type="tel" inputmode="tel" maxlength="20" placeholder="0917 123 4567"></label>
          <label class="sm-f"><span>Email <b class="sm-req" aria-hidden="true">*</b></span><input name="email" required aria-required="true" type="email" maxlength="80" placeholder="you@example.com"></label>
        </div>
        <label class="sm-f"><span>Installation site address <b class="sm-req" aria-hidden="true">*</b></span><input name="address" required aria-required="true" maxlength="120" placeholder="house no., street, subdivision, barangay"></label>
        <label class="sm-f"><span>City / municipality and province <b class="sm-req" aria-hidden="true">*</b></span><input name="location" required aria-required="true" maxlength="60" placeholder="e.g. Dasmariñas, Cavite"></label>
        <div class="sm-f"><span>Location pin, for the vicinity map <b class="sm-req" aria-hidden="true">*</b></span>
          <div class="sm-pin">
            <input name="pin" required aria-required="true" maxlength="300" placeholder="paste a Google Maps link, or use the button" aria-label="Google Maps link or coordinates">
            <button type="button" class="sm-btn" id="sm-here">Use my location</button>
          </div>
          <small class="sm-hint" id="sm-pinnote">Stand at the site and tap “Use my location”, or open Google Maps, drop a pin on the house and paste the link.</small>
        </div>
      </fieldset>
      <fieldset>
        <legend>2. What kind of solar PV system?</legend>
        <div class="sm-choice">
          <label><input type="radio" name="type" value="hybrid" checked> <span><b>Hybrid</b><small>grid + battery</small></span></label>
          <label><input type="radio" name="type" value="gridtie"> <span><b>Grid-tied</b><small>no battery</small></span></label>
          <label><input type="radio" name="type" value="offgrid"> <span><b>Off-grid</b><small>no utility grid</small></span></label>
        </div>
      </fieldset>
      <fieldset>
        <legend>3. Solar panels</legend>
        <label class="sm-f">Brand and model number<input name="panelModel" list="sm-l-panel" placeholder="start typing, e.g. Jinko JKM650N" maxlength="60"></label>
        <p class="sm-match" id="sm-m-panel" aria-live="polite"></p>
        <div class="sm-2">
          <label class="sm-f">Watts per panel (Wp)<input name="panelWatts" type="number" inputmode="decimal" min="0" max="1000"></label>
          <label class="sm-f">Voc per panel (V)<input name="panelVoc" type="number" inputmode="decimal" min="0" max="120" step="0.01"></label>
          <label class="sm-f">Vmp per panel (V)<input name="panelVmp" type="number" inputmode="decimal" min="0" max="120" step="0.01"></label>
          <label class="sm-f">Imp per panel (A)<input name="panelImp" type="number" inputmode="decimal" min="0" max="40" step="0.01"></label>
          <label class="sm-f">Isc per panel (A)<input name="panelIsc" type="number" inputmode="decimal" min="0" max="40" step="0.01"></label>
          <label class="sm-f">Temp. coeff. of Voc (%/°C)<input name="panelTcVoc" type="number" inputmode="decimal" min="-1" max="0" step="0.01" placeholder="e.g. -0.25"></label>
        </div>
        <div class="sm-2">
          <label class="sm-f">How many strings?<select name="strings"><option>1</option><option selected>2</option><option>3</option><option>4</option><option>5</option><option>6</option><option>7</option><option>8</option></select></label>
          <label class="sm-f">Total solar panels<input name="panelTotal" readonly tabindex="-1" class="sm-ro"></label>
        </div>
        <div class="sm-f"><span>Solar panels in each string</span><div class="sm-per" id="sm-per"></div></div>
      </fieldset>
      <fieldset>
        <legend>4. Inverter</legend>
        <label class="sm-f">Brand and model number<input name="inverterModel" list="sm-l-inverter" placeholder="start typing, e.g. GoodWe GW6000" maxlength="60"></label>
        <p class="sm-match" id="sm-m-inverter" aria-live="polite"></p>
        <div class="sm-2">
          <label class="sm-f">Rated power (kW)<input name="inverterKw" type="number" inputmode="decimal" min="0" max="200" step="0.1"></label>
          <label class="sm-f">Number of MPPTs<select name="mppt"><option>1</option><option selected>2</option><option>3</option><option>4</option></select></label>
          <label class="sm-f">Phase<select name="phase"><option value="1">Single-phase</option><option value="3">3-phase</option></select></label>
          <label class="sm-f">Max DC input voltage (V)<input name="inverterMaxV" type="number" inputmode="numeric" min="0" max="1500" placeholder="from the datasheet"></label>
        </div>
      </fieldset>
      <fieldset id="sm-batt">
        <legend>5. Batteries</legend>
        <label class="sm-f">Brand and model number<input name="batteryModel" list="sm-l-battery" placeholder="start typing, e.g. Dyness PowerBrick" maxlength="60"></label>
        <p class="sm-match" id="sm-m-battery" aria-live="polite"></p>
        <div class="sm-2">
          <label class="sm-f">How many batteries?<input name="batteries" type="number" inputmode="numeric" min="0" max="16" value="1"></label>
          <label class="sm-f">kWh each<input name="batteryKwh" type="number" inputmode="decimal" min="0" max="100" step="0.01"></label>
          <label class="sm-f">Nominal voltage<input name="batteryVoltage" placeholder="e.g. 51.2 V" maxlength="20"></label>
          <label class="sm-f">Total storage (kWh)<input name="battTotal" readonly tabindex="-1" class="sm-ro"></label>
        </div>
      </fieldset>
      <fieldset>
        <legend>6. Safety devices</legend>
        <div class="sm-yn"><span>Rapid shutdown device (RSD)?</span><label><input type="radio" name="rsd" value="1" checked> Yes</label><label><input type="radio" name="rsd" value="0"> No</label></div>
        <p class="sm-hint">With an RSD, the plans include the emergency stop (E-stop) push button.</p>
        <p class="sm-sub">Breakers and surge protection</p>
        <p class="sm-hint">Filled in for you from the panels, strings, inverter and battery (1 DC MCB and 1 DC SPD per string). Change any rating to what you will install.</p>
        <div class="sm-2">
          <label class="sm-f">DC MCB, 1 per string<input name="dcMcb" maxlength="30" placeholder="e.g. 20A, 2P, 600V DC"></label>
          <label class="sm-f">DC SPD, 1 per string<input name="dcSpd" maxlength="30" placeholder="e.g. 600V DC, Type 2"></label>
        </div>
        <div class="sm-2" id="sm-bmccb">
          <label class="sm-f">Battery DC MCCB<input name="batMccb" maxlength="30" placeholder="e.g. 200A, 2P"></label>
          <label class="sm-f">AC SPD<input name="acSpd" maxlength="30" placeholder="e.g. 275V, 2P"></label>
        </div>
        <div class="sm-2">
          <label class="sm-f" id="sm-gmcb">Grid input MCB / MCCB<input name="gridMcb" maxlength="30" placeholder="e.g. 63A, 2P"></label>
          <label class="sm-f" id="sm-bkmcb">Back-up output MCB<input name="backupMcb" maxlength="30" placeholder="e.g. 50A, 2P"></label>
        </div>
      </fieldset>
      <fieldset id="sm-backup">
        <legend>7. Grid and back-up power</legend>
        <div class="sm-yn" id="sm-ats"><span>Automatic transfer switch (ATS)?</span><label><input type="radio" name="ats" value="1" checked> Yes</label><label><input type="radio" name="ats" value="0"> No</label></div>
        <div class="sm-2" id="sm-atsr">
          <label class="sm-f">ATS rating (amps, poles)<input name="atsRating" maxlength="30" placeholder="e.g. 63A, 2P"></label>
          <label class="sm-f">ATS grade<select name="atsGrade"><option value="residential">Residential grade</option><option value="industrial">Industrial grade</option></select></label>
        </div>
        <div class="sm-yn" id="sm-nm"><span>Net metering (bidirectional meter)?</span><label><input type="radio" name="netMetering" value="1"> Yes</label><label><input type="radio" name="netMetering" value="0" checked> No</label></div>
        <div class="sm-yn" id="sm-gen"><span>Generator?</span><label><input type="radio" name="generator" value="1"> Yes</label><label><input type="radio" name="generator" value="0" checked> No</label></div>
        <div class="sm-2" id="sm-genr" hidden>
          <label class="sm-f">Generator power rating (kVA)<input name="genKva" type="number" inputmode="decimal" min="0" max="500" step="0.1" placeholder="e.g. 8"></label>
          <label class="sm-f">Generator brand / model<input name="genModel" maxlength="40" placeholder="optional"></label>
        </div>
      </fieldset>
      <fieldset>
        <legend>8. Service entrance and roof</legend>
        <div class="sm-2">
          <label class="sm-f">kWh meter number<input name="meterNo" maxlength="30" placeholder="on the meter or the electric bill"></label>
          <label class="sm-f">Main breaker rating<input name="mainBreaker" maxlength="30" placeholder="e.g. 60 A, 2P"></label>
        </div>
        <div class="sm-2">
          <label class="sm-f">Roof type<select name="roof"><option value="">Choose…</option><option>Metal roof (rib type)</option><option>Metal roof (corrugated)</option><option>Concrete roof deck</option><option>Clay / concrete tiles</option><option>Ground mount</option><option>Other</option></select></label>
          <label class="sm-f">Roof facing<select name="roofFacing"><option value="">Choose…</option><option>South</option><option>East</option><option>West</option><option>North</option><option>East and west</option><option>Flat</option></select></label>
        </div>
        <div class="sm-2">
          <label class="sm-f">Cable run, solar panels to inverter (m)<input name="runRoof" type="number" inputmode="decimal" min="0" max="500"></label>
          <label class="sm-f">Cable run, inverter to main panel (m)<input name="runPanel" type="number" inputmode="decimal" min="0" max="500"></label>
        </div>
      </fieldset>
      <fieldset>
        <legend>9. Loads, for the schedule of loads</legend>
        <label class="sm-f">List each appliance: name, watts, quantity<textarea name="loads" rows="5" maxlength="2000" placeholder="Aircon 1.5 HP inverter, 1200 W, 2&#10;Refrigerator, 150 W, 1&#10;Water pump, 750 W, 1"></textarea></label>
      </fieldset>
      <fieldset>
        <legend>10. Photos</legend>
        <p class="sm-hint">Clear photos help us draw the plans right: the kWh meter, the main breaker / panel board, the roof, and where the inverter will go.</p>
        <label class="sm-f">Upload photos<input name="photos" type="file" accept="image/*" multiple></label>
      </fieldset>
      <fieldset>
        <legend>11. Your company on the plans (optional)</legend>
        <p class="sm-hint">For installers and companies: your name, logo and address go in the title block of every sheet. Leave empty to use JFL Solar's.</p>
        <label class="sm-f">Company name<input name="coName" maxlength="45" placeholder="e.g. ABC Solar Installations"></label>
        <label class="sm-f">Company address<input name="coAddress" maxlength="120" placeholder="street, barangay, city, province"></label>
        <div class="sm-2">
          <label class="sm-f">Company logo<input name="coLogo" type="file" accept="image/png,image/jpeg,image/webp"></label>
          <label class="sm-f">Designed &amp; created by<input name="coDesigner" maxlength="40" placeholder="e.g. Engr. Juan Santos"></label>
        </div>
      </fieldset>
      <fieldset>
        <legend>12. Your plan set</legend>
        <div class="sm-choice">
          <label><input type="radio" name="planType" value="jfl"> <span><b>Free with our materials</b><small>you bought your inverter, solar panels and batteries, or a full system, from JFL Solar</small></span></label>
          <label><input type="radio" name="planType" value="standard" checked> <span><b>Plan set</b><small>PV-1 to PV-3 as a PDF · {{ $sldFee }}</small></span></label>
          <label><input type="radio" name="planType" value="sealed"> <span><b>Signed and sealed</b><small>reviewed, signed and sealed by a licensed electrical engineer · price on request</small></span></label>
        </div>
        <label class="sm-f" id="sm-jfl" hidden>Your JFL Solar order, quotation or receipt number<input name="jflOrder" maxlength="40" placeholder="e.g. the number on your quotation or receipt"></label>
        <p class="sm-hint">Signed and sealed plans are ready for your LGU permit or utility application. The price depends on your project, so we talk it over with you personally: send the request, or {{ $sldAsk }}.</p>
      </fieldset>
    </form>
    <div class="sm-out">
      <div class="sm-sticky">
        <div class="sm-tabs" role="tablist" aria-label="Plan sheets">
          <button type="button" role="tab" class="sm-tab" data-sheet="1" aria-selected="true">PV-1<small>Wiring · Block diagram · Legends</small></button>
          <button type="button" role="tab" class="sm-tab" data-sheet="2" aria-selected="false">PV-2<small>Single-line diagram · Notes · Vicinity map</small></button>
          <button type="button" role="tab" class="sm-tab" data-sheet="3" aria-selected="false">PV-3<small>Design analysis · Specs · Schedule of loads</small></button>
        </div>
        <div class="sm-sheet" id="sm-sheet" title="Tap to see it bigger"></div>
        <div class="sm-btns">
          <button type="button" class="sm-btn sm-pri" id="sm-send">Get the full plan set · <span class="sm-price">{{ $sldFee }}</span></button>
          <button type="button" class="sm-btn" id="sm-pdf">Download sample (PDF)</button>
          <button type="button" class="sm-btn" id="sm-png">Download sample sheet (PNG)</button>
          <button type="button" class="sm-btn" id="sm-big">View full size</button>
        </div>
        <p class="sm-fee" id="sm-fee"><b>Full plan set: {{ $sldFee }}</b> (VAT exclusive). Sheets PV-1 to PV-3 as a PDF, ready for your design professional's signature and seal.</p>
        <div class="sm-pay" id="sm-pay" hidden>
          <p class="sm-pay-h">Last step: payment</p>
          <p>Pay <b class="sm-price">{{ $sldFee }}</b> (VAT exclusive) by GCash or bank transfer, then enter the reference number below.</p>
          @if (($pay['quote_gcash_number'] ?? '') !== '' || ($pay['quote_bank_account_number'] ?? '') !== '')
            <div class="sm-paydetails">
              @if (($pay['quote_gcash_number'] ?? '') !== '')<b>GCash:</b> {{ $pay['quote_gcash_number'] }}@if (($pay['quote_gcash_name'] ?? '') !== '') ({{ $pay['quote_gcash_name'] }})@endif<br>@endif
              @if (($pay['quote_bank_account_number'] ?? '') !== '')<b>{{ $pay['quote_bank_name'] ?: 'Bank' }}:</b> {{ $pay['quote_bank_account_number'] }}@if (($pay['quote_bank_account_name'] ?? '') !== '') ({{ $pay['quote_bank_account_name'] }})@endif @endif
            </div>
          @else
            <p>{{ ucfirst($sldAsk) }} for our GCash and bank details.</p>
          @endif
          <div class="sm-2">
            <label class="sm-f">Payment method<select name="payMethod" form="sm-form"><option>GCash</option><option>Bank transfer</option></select></label>
            <label class="sm-f">Reference number<input name="payRef" form="sm-form" maxlength="40" placeholder="from your GCash or bank receipt"></label>
          </div>
          <label class="sm-f">Photo of the receipt (optional)<input name="payProof" form="sm-form" type="file" accept="image/*,application/pdf"></label>
          <button type="button" class="sm-btn sm-pri" id="sm-paid">Send my request and payment</button>
          <p class="sm-hint">We check the payment, then send your plan set to your email and your account within 2 to 3 working days.</p>
        </div>
        <p class="sm-hint">The downloads are blurred sample sheets. Your clear, filled-in PV-1 to PV-3 come after you send the form and pay.</p>
        <p class="sm-note" id="sm-note">Tip: tap the sheet, or “View full size”, to see it bigger. Press Esc or tap again to close.</p>
      </div>
    </div>
  </div>
  <button type="button" class="sm-btn sm-pri sm-fab" id="sm-fab">View my plan sheets</button>
  <datalist id="sm-l-panel"></datalist><datalist id="sm-l-inverter"></datalist><datalist id="sm-l-battery"></datalist>
  @else
  <div class="sm-gate">
    <p><strong class="text-steel-950">For members only.</strong> Sign in or create your account to fill in the form and see your PV-1 to PV-3 sheets draw themselves.</p>
    <div class="flex flex-wrap gap-3">
      <a href="/login?next={{ rawurlencode(request()->getRequestUri().'#sld-maker') }}" class="{{ \App\Support\Ui::button('primary') }}">Sign in</a>
      <a href="/signup?next={{ rawurlencode(request()->getRequestUri().'#sld-maker') }}" class="{{ \App\Support\Ui::button('secondary') }}">Create an account</a>
    </div>
  </div>
  @endif
</section>
</div></section>
@if ($member)
<script src="/js/sld-maker.js?v={{ filemtime(public_path('js/sld-maker.js')) }}"></script>
<script src="/js/sld-form.js?v={{ filemtime(public_path('js/sld-form.js')) }}"></script>
@endif
