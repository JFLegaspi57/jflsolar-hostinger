/* SLD maker form: reads the answers, redraws the block diagram, downloads it as PDF/PNG. Needs JflSld (sld-maker.js). */
(function () {
    var f = document.getElementById('sm-form'); if (!f || !window.JflSld) return;
    var sheet = document.getElementById('sm-sheet'), per = document.getElementById('sm-per'), note = document.getElementById('sm-note');
    var kept = [8, 8, 8, 8, 8, 8, 8, 8];
    function val(n) { var e = f.elements[n]; return e ? e.value : ''; }
    function radio(n) { var e = f.querySelector('input[name="' + n + '"]:checked'); return e ? e.value : ''; }
    function perInputs() {
        var n = parseInt(val('strings'), 10) || 1;
        [].slice.call(per.querySelectorAll('input')).forEach(function (i, k) { kept[k] = parseInt(i.value, 10) || kept[k]; });
        per.innerHTML = '';
        for (var k = 0; k < n; k++) per.insertAdjacentHTML('beforeend', '<label>String ' + (k + 1) + '<input type="number" inputmode="numeric" min="1" max="40" value="' + kept[k] + '" aria-label="Solar panels in string ' + (k + 1) + '"></label>');
    }
    function input() {
        var type = radio('type');
        document.getElementById('sm-batt').hidden = type === 'gridtie';
        document.getElementById('sm-ats').hidden = type !== 'hybrid';
        document.getElementById('sm-gen').hidden = type === 'gridtie';
        document.getElementById('sm-backup').hidden = false;
        document.getElementById('sm-nm').hidden = type === 'offgrid';
        document.getElementById('sm-genr').hidden = type === 'gridtie' || radio('generator') !== '1';
        document.getElementById('sm-atsr').hidden = type !== 'hybrid' || radio('ats') !== '1';
        document.querySelector('#sm-bmccb [name=batMccb]').closest('label').hidden = type === 'gridtie';
        document.getElementById('sm-gmcb').hidden = type === 'offgrid';
        document.getElementById('sm-bkmcb').hidden = type !== 'hybrid';
        return {
            type: type, strings: val('strings'), perString: [].slice.call(per.querySelectorAll('input')).map(function (i) { return i.value; }),
            panelModel: val('panelModel'), panelWatts: val('panelWatts'), panelVoc: val('panelVoc'), panelVmp: val('panelVmp'), panelImp: val('panelImp'), panelIsc: val('panelIsc'), panelTcVoc: val('panelTcVoc'),
            inverterModel: val('inverterModel'), inverterKw: val('inverterKw'), mppt: val('mppt'), phase: val('phase'), inverterMaxV: val('inverterMaxV'),
            batteryModel: val('batteryModel'), batteries: val('batteries'), batteryKwh: val('batteryKwh'), batteryVoltage: val('batteryVoltage'),
            rsd: radio('rsd') === '1', ats: radio('ats') === '1', generator: radio('generator') === '1', netMetering: radio('netMetering') === '1', dcMcb: val('dcMcb'), dcSpd: val('dcSpd'), batMccb: val('batMccb'), acSpd: val('acSpd'), gridMcb: val('gridMcb'), backupMcb: val('backupMcb'), atsRating: val('atsRating'), atsGrade: val('atsGrade'), genKva: val('genKva'), genModel: val('genModel'), coName: val('coName'), coAddress: val('coAddress'), coDesigner: val('coDesigner'), coLogo: logoData,
            owner: val('owner'), location: val('location'), mainBreaker: val('mainBreaker'),
            contact: val('contact'), email: val('email'), address: val('address'), pin: val('pin'),
            meterNo: val('meterNo'), roof: [val('roof'), val('roofFacing') ? 'facing ' + val('roofFacing').toLowerCase() : ''].filter(Boolean).join(', '),
            runRoof: val('runRoof'), runPanel: val('runPanel'), loads: val('loads')
        };
    }
    // suggested ratings from the answers: the member can type over any of them
    var STD = [6, 10, 16, 20, 25, 32, 40, 50, 63, 80, 100, 125, 160, 200, 250, 315, 400, 500, 630];
    function up(a) { for (var i = 0; i < STD.length; i++) if (STD[i] >= a - 0.01) return STD[i]; return Math.ceil(a); }
    function num0(n) { var x = parseFloat(val(n)); return isFinite(x) ? x : 0; }
    function autoSet(n, txt) {
        var e = f.elements[n]; if (!e || e.dataset.manual === '1') return;
        e.value = txt; e.dataset.auto = txt ? '1' : '';
    }
    function autoRatings() {
        var isc = num0('panelIsc'), voc = num0('panelVoc'), kw = num0('inverterKw'), per = [].slice.call(per0().querySelectorAll('input')).map(function (i) { return parseInt(i.value, 10) || 0; });
        var tcv = Math.abs(num0('panelTcVoc')), cold = voc * Math.max.apply(null, per.concat([0])) * (tcv ? 1 + tcv / 100 * 15 : 1.1), vcls = cold > 600 ? '1000V DC' : '600V DC';
        autoSet('dcMcb', isc ? up(isc * 1.25) + 'A, 2P, ' + vcls : '');
        autoSet('dcSpd', voc ? vcls + ', Type 2' : '');
        var bv = parseFloat(String(val('batteryVoltage')).replace(',', '.')) || 51.2, nMccb = kw > 10 ? 2 : 1;
        autoSet('batMccb', kw ? up(kw * 1000 / bv * 1.25 / nMccb) + 'A, 2P' : '');
        var iac = kw * 1000 / 230 * 1.25;
        autoSet('gridMcb', kw ? up(iac) + 'A, 2P' : '');
        autoSet('backupMcb', kw ? up(iac) + 'A, 2P' : '');
        autoSet('acSpd', '275V, 2P');
        autoSet('atsRating', kw ? up(iac) + 'A, 2P' : '');
    }
    function per0() { return per; }
    ['dcMcb', 'dcSpd', 'batMccb', 'acSpd', 'gridMcb', 'backupMcb', 'atsRating'].forEach(function (n) {
        var e = f.elements[n]; if (e) e.addEventListener('input', function () { e.dataset.manual = e.value.trim() ? '1' : ''; });
    });
    var timer, cur = '1', logoData = '';
    f.elements.coLogo.addEventListener('change', function () {
        var file = this.files && this.files[0]; if (!file) { logoData = ''; redraw(); return; }
        if (file.size > 2 * 1024 * 1024) { note.textContent = 'Please use a logo under 2 MB.'; this.value = ''; return; }
        var r = new FileReader(); r.onload = function () { logoData = r.result; redraw(); }; r.readAsDataURL(file);
    });
    var MARK = (document.getElementById('sld-maker') || { dataset: {} }).dataset.mark || '';
    function render(n, inp) { var svg = window.JflSld[{ '1': 'sheet', '2': 'sheet2', '3': 'sheet3' }[n || cur]](inp || input()); return window.JflSld.watermark ? window.JflSld.watermark(svg, MARK) : svg; }
    function totals() {
        var n = [].slice.call(per.querySelectorAll('input')).reduce(function (a, i) { return a + (parseInt(i.value, 10) || 0); }, 0);
        var w = num0('panelWatts'); f.elements.panelTotal.value = n + ' panels' + (w ? ' = ' + (n * w / 1000).toFixed(2) + ' kWp' : '');
        var b = num0('batteries'), k = num0('batteryKwh'); f.elements.battTotal.value = b && k ? (b * k).toFixed(2) + ' kWh' : '';
    }
    function redraw() { clearTimeout(timer); timer = setTimeout(function () { totals(); autoRatings(); sheet.innerHTML = render(); }, 60); }
    f.addEventListener('input', function (e) { if (e.target.name === 'strings') perInputs(); redraw(); });
    f.addEventListener('change', function (e) { if (e.target.name === 'strings') perInputs(); redraw(); });
    // product list: suggestions, and the specs filled in from our product pages
    var CAT = window.JflSldCatalog || { panel: [], inverter: [], battery: [] };
    ['panel', 'inverter', 'battery'].forEach(function (k) {
        var dl = document.getElementById('sm-l-' + k);
        if (dl) dl.innerHTML = CAT[k].map(function (p) { return '<option value="' + p.name.replace(/"/g, '&quot;') + '">'; }).join('');
    });
    function norm(t) { return String(t || '').toLowerCase().replace(/[^a-z0-9]/g, ''); }
    function find(k, q) {
        var n = norm(q); if (n.length < 4) return null;
        return CAT[k].filter(function (p) { var m = norm(p.name); return m === n || m.indexOf(n) >= 0 || n.indexOf(norm(p.name.split(' ').slice(-1)[0])) >= 0; })[0] || null;
    }
    function setv(n, v) { var e = f.elements[n]; if (e && v !== undefined && v !== null) e.value = v; }
    function matchNote(k, p, q) {
        var el = document.getElementById('sm-m-' + k); if (!el) return;
        if (!q || norm(q).length < 4) { el.textContent = ''; el.className = 'sm-match'; return; }
        if (p) { el.textContent = '✓ On our product list: specs filled in from the product page.'; el.className = 'sm-match ok'; }
        else { el.textContent = 'Not on our product list. We will look up its datasheet online' + (window.JflSldLookup ? '…' : ' when you send the form.') + ' You can also type the specs yourself.'; el.className = 'sm-match'; if (window.JflSldLookup) window.JflSldLookup(k, q, setv, el, redraw); }
    }
    function onModel(e, exactOnly) {
        var n = e.target.name, q = e.target.value, p;
        if (exactOnly) { var k0 = { panelModel: 'panel', inverterModel: 'inverter', batteryModel: 'battery' }[n]; if (!k0 || !CAT[k0].some(function (x) { return x.name === q; })) return; }
        if (n === 'panelModel') { p = find('panel', q); if (p) { setv('panelWatts', p.w); setv('panelVoc', p.voc); setv('panelVmp', p.vmp); setv('panelImp', p.imp); setv('panelIsc', p.isc); setv('panelTcVoc', p.tc); } matchNote('panel', p, q); }
        if (n === 'inverterModel') { p = find('inverter', q); if (p) { setv('inverterKw', p.kw); setv('mppt', p.mppt); setv('inverterMaxV', p.maxv || ''); var r = f.querySelector('input[name="type"][value="' + p.type + '"]'); if (r && p.type === 'offgrid') r.checked = true; } matchNote('inverter', p, q); }
        if (n === 'batteryModel') { p = find('battery', q); if (p) { setv('batteryKwh', p.kwh); setv('batteryVoltage', p.v); } matchNote('battery', p, q); }
        redraw();
    }
    f.addEventListener('change', function (e) { onModel(e, false); });
    f.addEventListener('input', function (e) { onModel(e, true); });
    // location pin for the vicinity map
    var here = document.getElementById('sm-here'), pinNote = document.getElementById('sm-pinnote');
    here.addEventListener('click', function () {
        if (!navigator.geolocation) { pinNote.textContent = 'This browser cannot share its location. Paste a Google Maps link instead.'; return; }
        pinNote.textContent = 'Getting your location…';
        navigator.geolocation.getCurrentPosition(function (pos) {
            var la = pos.coords.latitude.toFixed(6), lo = pos.coords.longitude.toFixed(6);
            setv('pin', la + ', ' + lo); pinNote.textContent = 'Pinned at ' + la + ', ' + lo + ' (accuracy about ' + Math.round(pos.coords.accuracy) + ' m).';
        }, function () { pinNote.textContent = 'Location not shared. Paste a Google Maps link instead.'; }, { enableHighAccuracy: true, timeout: 15000 });
    });
    // Sheets draw themselves in (lines first, then labels) when the page opens and when a tab is chosen.
    function drawIn() {
        if (window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        var svg = sheet.querySelector('svg'); if (!svg) return;
        var els = svg.querySelectorAll('path,line,polyline,polygon,rect,circle,ellipse');
        if (els.length > 6000) return;
        [].forEach.call(els, function (e, i) { e.setAttribute('pathLength', '1'); e.style.animationDelay = ((i % 60) * 0.015) + 's'; });
        svg.classList.add('sm-draw');
        clearTimeout(drawIn.t);
        drawIn.t = setTimeout(function () {
            svg.classList.remove('sm-draw');
            [].forEach.call(els, function (e) { e.removeAttribute('pathLength'); e.style.animationDelay = ''; });
        }, 3200);
    }
    perInputs(); totals(); autoRatings(); sheet.innerHTML = render(); drawIn();
    // From the PV System Calculator: carry the system type, panels, inverter and batteries into the form.
    (function () {
        var q = new URLSearchParams(location.search); if (q.get('from') !== 'calculator') return;
        var num = function (k) { return parseFloat(q.get(k)) || 0; };
        var tp = { grid: 'gridtie', hybrid: 'hybrid', offgrid: 'offgrid' }[q.get('type')], r = tp && f.querySelector('input[name="type"][value="' + tp + '"]');
        if (r) r.checked = true;
        function pick(k, test) { return CAT[k].filter(test)[0]; }
        function model(n, p) { if (p) { f.elements[n].value = p.name; onModel({ target: f.elements[n] }, false); } }
        var pw = num('panelW'), pn = Math.round(num('panels')), ikw = num('invKw'), bu = num('batUnit'), bn = Math.round(num('batUnits'));
        if (pw) { model('panelModel', pick('panel', function (x) { return x.w === pw; })); setv('panelWatts', pw); }
        if (ikw) { model('inverterModel', pick('inverter', function (x) { return x.kw === ikw && (tp === 'offgrid' ? x.type === 'offgrid' : x.type === 'hybrid' && tp === 'hybrid'); })); setv('inverterKw', ikw * Math.max(1, num('invCount'))); }
        if (bu && tp !== 'gridtie') { model('batteryModel', pick('battery', function (x) { return Math.abs(x.kwh - bu) < 0.05; })); setv('batteryKwh', bu); setv('batteries', Math.max(1, bn)); }
        if (pn > 0) {
            var n = Math.min(8, Math.max(1, Math.ceil(pn / 10)));
            setv('strings', n); perInputs();
            [].slice.call(per.querySelectorAll('input')).forEach(function (i, k) { i.value = Math.floor(pn / n) + (k < pn % n ? 1 : 0); });
        }
        input(); totals(); autoRatings(); sheet.innerHTML = render(); drawIn();
        var head = document.querySelector('#sld-maker .sm-lead');
        if (head) head.insertAdjacentHTML('afterend', '<p class="sm-fromcalc">✓ Filled in from your PV System Calculator results: check the models and the panels per string, then add your site details.</p>');
    })();
    [].slice.call(document.querySelectorAll('.sm-tab')).forEach(function (t) {
        t.addEventListener('click', function () {
            cur = t.dataset.sheet;
            [].slice.call(document.querySelectorAll('.sm-tab')).forEach(function (o) { o.setAttribute('aria-selected', o === t ? 'true' : 'false'); });
            sheet.innerHTML = render(); drawIn();
        });
    });

    // bigger view
    function zoom() {
        var z = document.createElement('div'); z.className = 'sm-zoom'; z.setAttribute('role', 'dialog'); z.setAttribute('aria-label', 'Block diagram, full size');
        z.innerHTML = sheet.innerHTML; document.body.appendChild(z);
        var close = function () { z.remove(); document.removeEventListener('keydown', esc); };
        var esc = function (e) { if (e.key === 'Escape') close(); };
        z.addEventListener('click', close); document.addEventListener('keydown', esc);
    }
    sheet.addEventListener('click', zoom);
    document.getElementById('sm-big').addEventListener('click', zoom);
    var fab = document.getElementById('sm-fab'); if (fab) fab.addEventListener('click', zoom);

    function fileBase() { var i = input(), s = window.JflSld.summary(i); var kwp = (s[0][1].match(/= ([\d.,]+) kWp/) || [0, ''])[1]; return (i.owner ? i.owner.replace(/[\\/:*?"<>|]/g, '') + ' - ' : '') + kwp + ' kWp Solar PV System - Plan Sheets (Sample)'; }
    function toCanvas(scale, svgText, clear) {
        return new Promise(function (ok, fail) {
            var svg = svgText || sheet.querySelector('svg').outerHTML, img = new Image();
            img.onload = function () { var c = document.createElement('canvas'); c.width = window.JflSld.W * scale; c.height = window.JflSld.H * scale; var g = c.getContext('2d'); if (!clear) { g.fillStyle = '#fff'; g.fillRect(0, 0, c.width, c.height); } g.drawImage(img, 0, 0, c.width, c.height); ok(c); };
            img.onerror = fail; img.src = 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(svg);
        });
    }
    // downloads: the sheet blurred so it cannot be used, with a sharp message box on top
    function blurred(n, inp, scale) {
        return toCanvas(scale, render(n, inp)).then(function (c) {
            var w = c.width, h = c.height, k = 14, sm = document.createElement('canvas'); sm.width = Math.ceil(w / k); sm.height = Math.ceil(h / k);
            var gs = sm.getContext('2d'); gs.imageSmoothingEnabled = true; gs.drawImage(c, 0, 0, sm.width, sm.height);
            var out = document.createElement('canvas'); out.width = w; out.height = h; var g = out.getContext('2d');
            g.fillStyle = '#fff'; g.fillRect(0, 0, w, h); g.imageSmoothingEnabled = true; g.imageSmoothingQuality = 'high'; g.drawImage(sm, 0, 0, w, h);
            return toCanvas(scale, window.JflSld.overlay(), true).then(function (o) { g.drawImage(o, 0, 0); return out; });
        });
    }
    function save(blob, name) { var a = document.createElement('a'); a.href = URL.createObjectURL(blob); a.download = name; document.body.appendChild(a); a.click(); setTimeout(function () { URL.revokeObjectURL(a.href); a.remove(); }, 4000); }
    function pdf(pages) {   // A3 landscape pages (1191 x 842 pt), one picture each
        var enc = new TextEncoder(), parts = [], len = 0, offs = [], put = function (x) { var y = typeof x === 'string' ? enc.encode(x) : x; parts.push(y); len += y.length; };
        var obj = function (n, body) { offs[n] = len; put(n + ' 0 obj\n'); body(); put('\nendobj\n'); };
        var PW = 1191, PH = 842, np = pages.length, kids = [];
        for (var i = 0; i < np; i++) kids.push((3 + i * 3) + ' 0 R');
        put('%PDF-1.4\n');
        obj(1, function () { put('<< /Type /Catalog /Pages 2 0 R >>'); });
        obj(2, function () { put('<< /Type /Pages /Kids [' + kids.join(' ') + '] /Count ' + np + ' >>'); });
        pages.forEach(function (pg, i) {
            var b = atob(pg.jpeg.split(',')[1]), bytes = new Uint8Array(b.length); for (var k = 0; k < b.length; k++) bytes[k] = b.charCodeAt(k);
            var po = 3 + i * 3, content = 'q ' + PW + ' 0 0 ' + PH + ' 0 0 cm /Im' + i + ' Do Q';
            obj(po, function () { put('<< /Type /Page /Parent 2 0 R /MediaBox [0 0 ' + PW + ' ' + PH + '] /Resources << /XObject << /Im' + i + ' ' + (po + 2) + ' 0 R >> >> /Contents ' + (po + 1) + ' 0 R >>'); });
            obj(po + 1, function () { put('<< /Length ' + content.length + ' >>\nstream\n' + content + '\nendstream'); });
            obj(po + 2, function () { put('<< /Type /XObject /Subtype /Image /Width ' + pg.w + ' /Height ' + pg.h + ' /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length ' + bytes.length + ' >>\nstream\n'); put(bytes); put('\nendstream'); });
        });
        var total = 3 + np * 3, xref = len; put('xref\n0 ' + total + '\n0000000000 65535 f \n'); for (var q = 1; q < total; q++) put(String(offs[q]).padStart(10, '0') + ' 00000 n \n');
        put('trailer\n<< /Size ' + total + ' /Root 1 0 R >>\nstartxref\n' + xref + '\n%%EOF');
        return new Blob(parts, { type: 'application/pdf' });
    }
    function busy(btn, on, text) { btn.disabled = on; if (text) btn.textContent = text; }
    document.getElementById('sm-pdf').addEventListener('click', function () {
        var btn = this, old = btn.textContent; busy(btn, true, 'Preparing PDF…');
        var inp = input(), pages = [];
        ['1', '2', '3'].reduce(function (p, n) { return p.then(function () { return blurred(n, inp, 2).then(function (c) { pages.push({ jpeg: c.toDataURL('image/jpeg', 0.9), w: c.width, h: c.height }); }); }); }, Promise.resolve())
            .then(function () { var name = fileBase() + '.pdf'; save(pdf(pages), name); note.textContent = 'Saved: ' + name; })
            .catch(function () { note.textContent = 'Sorry, the PDF could not be made on this browser. Try the picture (PNG) instead.'; })
            .then(function () { busy(btn, false, old); });
    });
    document.getElementById('sm-png').addEventListener('click', function () {
        var btn = this; busy(btn, true);
        blurred(cur, input(), 2).then(function (c) { c.toBlob(function (b) { var name = fileBase().replace('Plans', 'PV-' + cur) + '.png'; save(b, name); note.textContent = 'Saved: ' + name; busy(btn, false); }, 'image/png'); })
            .catch(function () { busy(btn, false); note.textContent = 'Sorry, the picture could not be made on this browser.'; });
    });
    var send = document.getElementById('sm-send');
    var REQ = { owner: "the owner's full name", contact: 'a mobile number', email: 'an email address', address: 'the installation site address', location: 'the city / municipality and province' };
    function missing() {
        var bad = [];
        Object.keys(REQ).forEach(function (n) {
            var e = f.elements[n], v = (e.value || '').trim(), ok = v !== '';
            if (ok && n === 'email') ok = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v);
            if (ok && n === 'contact') ok = v.replace(/\D/g, '').length >= 10;
            if (ok && n === 'owner') ok = v.split(/\s+/).length >= 2;
            if (ok && n === 'pin') ok = /^-?\d{1,2}\.\d+\s*,\s*-?\d{1,3}\.\d+$/.test(v) || /^https?:\/\/(www\.)?(google\.[a-z.]+\/maps|maps\.google\.[a-z.]+|maps\.app\.goo\.gl|goo\.gl\/maps)/i.test(v);
            e.setAttribute('aria-invalid', ok ? 'false' : 'true');
            if (!ok) bad.push(n);
        });
        return bad;
    }
    f.addEventListener('input', function (e) { if (REQ[e.target.name] && e.target.getAttribute('aria-invalid') === 'true') missing(); });
    send.addEventListener('click', function () {
        var bad = missing();
        if (bad.length) {
            note.textContent = 'Please fill in ' + bad.map(function (n) { return REQ[n]; }).join(', ') + '.';
            var first = f.elements[bad[0]]; first.scrollIntoView({ behavior: 'smooth', block: 'center' }); setTimeout(function () { first.focus({ preventScroll: true }); }, 400);
            return;
        }
        if (radio('planType') === 'sealed') { note.textContent = window.JflSldSend ? 'Sending…' : 'Sample page: on the website this sends your request to JFL Solar, and we contact you to talk about the signed and sealed price.'; if (window.JflSldSend) window.JflSldSend(input(), window.JflSld.summary(input()), send, note); return; }
        var pay = document.getElementById('sm-pay'); pay.hidden = false;
        note.textContent = 'All set. Pay below, then send your request.';
        pay.scrollIntoView({ behavior: 'smooth', block: 'center' });
    });
    // plan set type and price
    var ASK = (document.getElementById('sld-maker') || { dataset: {} }).dataset.ask || 'call us at 0969 471 2098';
    var FEE = (document.getElementById('sld-maker') || {}).dataset ? (document.getElementById('sld-maker').dataset.price || '₱5,000') : '₱5,000';
    function price() {
        var sealed = radio('planType') === 'sealed', jfl = false;
        [].slice.call(document.querySelectorAll('#sm-send .sm-price')).forEach(function (e) { e.textContent = jfl ? 'free' : sealed ? 'price on request' : FEE; });
        document.getElementById('sm-fee').innerHTML = jfl ? '<b>Plan set: free</b> with your JFL Solar materials (inverter, solar panels and batteries, or a full system). Enter your order, quotation or receipt number and send; we check your purchase.' : sealed ? '<b>Signed and sealed plan set: price on request.</b> We talk it over with you personally, then the plans are reviewed, signed and sealed by a licensed electrical engineer. Questions? ' + ASK.charAt(0).toUpperCase() + ASK.slice(1) + '.' : '<b>Full plan set: ' + FEE + '</b> (VAT exclusive). Sheets PV-1 to PV-3 as a PDF, ready for your design professional\'s signature and seal.';
        document.getElementById('sm-pay').hidden = true;
    }
    f.addEventListener('change', function (e) { if (e.target.name === 'planType') price(); });
    price();
    document.getElementById('sm-paid').addEventListener('click', function () {
        var ref = (f.elements.payRef.value || '').trim();
        if (ref.length < 6) { f.elements.payRef.setAttribute('aria-invalid', 'true'); f.elements.payRef.focus(); return; }
        f.elements.payRef.setAttribute('aria-invalid', 'false');
        note.textContent = window.JflSldSend ? 'Sending…' : 'Sample page: on the website this sends your answers, photos, plan sheets and payment reference to JFL Solar.';
        if (window.JflSldSend) window.JflSldSend(input(), window.JflSld.summary(input()), this, note);
    });
    window.JflSldInput = input;
})();

/* Website: send the request (answers, photos, logo, receipt, the three filled-in sheets) to JFL Solar. */
(function () {
    var f = document.getElementById('sm-form'), box = document.getElementById('sld-maker');
    if (!f || !box || !box.dataset.endpoint) return;
    window.JflSldSend = function (inp, summary, btn, note) {
        var token = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
        var fd = new FormData(), data = Object.assign({}, inp); delete data.coLogo; delete data.blank;
        fd.append('_token', token);
        fd.append('data', JSON.stringify(data));
        fd.append('summary', JSON.stringify(summary));
        var pt = (f.querySelector('input[name="planType"]:checked') || {}).value;
        fd.append('plan_type', pt === 'sealed' || pt === 'jfl' ? pt : 'standard');
        fd.append('pay_method', pt === 'jfl' ? '' : (f.elements.payMethod || {}).value || '');
        fd.append('pay_ref', ((pt === 'jfl' ? f.elements.jflOrder : f.elements.payRef) || {}).value.trim());
        [].slice.call((f.elements.photos || {}).files || []).slice(0, 8).forEach(function (file) { fd.append('photos[]', file); });
        if (f.elements.payProof && f.elements.payProof.files[0]) fd.append('pay_proof', f.elements.payProof.files[0]);
        if (f.elements.coLogo && f.elements.coLogo.files[0]) fd.append('logo', f.elements.coLogo.files[0]);
        ['sheet', 'sheet2', 'sheet3'].forEach(function (fn, i) { fd.append('sheet' + (i + 1), window.JflSld[fn](inp)); });
        btn.disabled = true; note.textContent = 'Sending…';
        fetch(box.dataset.endpoint, { method: 'POST', body: fd, headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
            .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, j: j }; }); })
            .then(function (res) {
                btn.disabled = false;
                if (!res.ok || !res.j.ok) { note.textContent = (res.j && res.j.message) || 'Sorry, the request could not be sent. Please try again, or ' + ((document.getElementById('sld-maker') || { dataset: {} }).dataset.ask || 'call us at 0969 471 2098') + '.'; return; }
                var done = document.createElement('div'); done.className = 'sm-done'; done.setAttribute('role', 'status');
                done.innerHTML = '<b>Thank you! Your request ' + res.j.reference + ' is sent.</b><br>' + (res.j.sealed ? 'We will contact you to talk about the signed and sealed plans.' : pt === 'jfl' ? 'We check your purchase, then send your plan set to your email and your account within 2 to 3 working days.' : 'We check your payment, then send your plan set to your email and your account within 2 to 3 working days.');
                note.textContent = ''; note.parentNode.insertBefore(done, note);
                document.getElementById('sm-pay').hidden = true;
                done.scrollIntoView({ behavior: 'smooth', block: 'center' });
            })
            .catch(function () { btn.disabled = false; note.textContent = 'Sorry, the request could not be sent. Please check your connection and try again.'; });
    };
})();
