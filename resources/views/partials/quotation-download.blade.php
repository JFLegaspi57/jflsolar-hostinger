{{-- Download Quotation: always shown, but it only works after the visitor fills in their name and the quotation date.
     The two values stay in the visitor's browser (localStorage) and the quotation page prints them
     under "To:" and "Date:"; nothing is sent to the server or put in the link. --}}
<div class="mt-3 rounded-[var(--radius-control)] border border-steel-200 bg-steel-50 p-3" data-quote-gate>
    <p class="text-sm font-semibold text-steel-900">Get your quotation</p>
    <div class="mt-2 grid grid-cols-2 gap-2">
        <label class="text-xs font-semibold text-steel-700">Name
            <input type="text" autocomplete="name" maxlength="80" required data-quote-name style="min-height: 2.5rem" class="mt-1 block w-full rounded-[var(--radius-control)] border border-steel-500 bg-white px-2 text-sm font-normal text-steel-950">
        </label>
        <label class="text-xs font-semibold text-steel-700">Date
            <input type="date" required data-quote-date style="min-height: 2.5rem" class="mt-1 block w-full rounded-[var(--radius-control)] border border-steel-500 bg-white px-2 text-sm font-normal text-steel-950">
        </label>
    </div>
    <p class="mt-2 text-xs text-steel-600" data-quote-hint>Enter your name and the date to download your quotation.</p>
    <div data-quote-ready>
        <a href="/packages/{{ $pkg->slug }}/quotation" target="_blank" rel="noopener" onclick="if (this.getAttribute('aria-disabled') === 'true') { this.closest('[data-quote-gate]').querySelector('[data-quote-name]').focus(); return false; } var w = window.open(this.href, 'jflQuotation', 'popup,width=820,height=1000'); if (w) { w.focus(); return false; }" class="{{ \App\Support\Ui::button('secondary', 'lg', 'mt-2 w-full') }}" data-quotation-link><x-icon name="file" class="size-5" /> Download Quotation (PDF)</a>
        <p class="mt-1 text-center text-sm text-steel-600">{{ $note }}</p>
    </div>
    @auth
        {{-- Staff only (signed in to the admin): the internal Office Copy, with the inventory Unit Prices. --}}
        <a href="/admin/packages/{{ $pkg->slug }}/office-copy" target="_blank" rel="noopener" onclick="var w = window.open(this.href, 'jflOfficeCopy', 'popup,width=820,height=1000'); if (w) { w.focus(); return false; }" data-office-link class="{{ \App\Support\Ui::button('ghost', 'md', 'mt-2 w-full') }}" style="border:1px dashed #b42318;color:#b42318"><x-icon name="file" class="size-5" /> Office Copy (staff only)</a>
        @if ($pkg->package_type === 'installed_system')
            <a href="/admin/packages/{{ $pkg->slug }}/materials-quotation" target="_blank" rel="noopener" onclick="var w = window.open(this.href, 'jflMaterials', 'popup,width=820,height=1000'); if (w) { w.focus(); return false; }" class="{{ \App\Support\Ui::button('ghost', 'md', 'mt-2 w-full') }}" style="border:1px dashed #b42318;color:#b42318"><x-icon name="file" class="size-5" /> Materials Only Quotation (staff only)</a>
        @endif
    @endauth
</div>
<script>
(() => {
    const box = document.currentScript.previousElementSibling;
    const name = box.querySelector('[data-quote-name]'), date = box.querySelector('[data-quote-date]');
    const ready = box.querySelector('[data-quote-ready]'), hint = box.querySelector('[data-quote-hint]');
    const link = ready.querySelector('[data-quotation-link]');
    const KEY = 'jflQuoteClient';
    let saved = {};
    try { saved = JSON.parse(localStorage.getItem(KEY) || '{}') || {}; } catch (e) {}
    const p = {}; new Intl.DateTimeFormat('en-US', { timeZone: 'Asia/Manila', year: 'numeric', month: '2-digit', day: '2-digit' }).formatToParts(new Date()).forEach((x) => { p[x.type] = x.value; });
    name.value = saved.name || '';
    date.value = p.year + '-' + p.month + '-' + p.day;
    const update = () => {
        const ok = name.value.trim().length >= 2 && date.value !== '';
        // The button is always shown; it only works once both fields are filled in.
        link.setAttribute('aria-disabled', ok ? 'false' : 'true');
        link.style.opacity = ok ? '' : '.45'; link.style.cursor = ok ? '' : 'not-allowed'; link.style.filter = ok ? '' : 'grayscale(1)';
        hint.hidden = ok;
        if (ok) { try { localStorage.setItem(KEY, JSON.stringify({ name: name.value.trim(), date: date.value })); } catch (e) {} }
    };
    const office = box.querySelector('[data-office-link]');
    if (office) { const sync = () => { try { office.href = '/admin/packages/{{ $pkg->slug }}/office-copy' + new URL(link.href, location.href).search; } catch (e) {} }; sync(); new MutationObserver(sync).observe(link, { attributes: true, attributeFilter: ['href'] }); }
    name.addEventListener('input', update); date.addEventListener('input', update); date.addEventListener('change', update);
    update();
})();
</script>
