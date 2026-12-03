/* JFL Solar quotations: save the .page elements as a PDF (540 × 780 pt per page).
   Each page is captured as a picture with html2canvas (served from this site) and written into a small PDF.
   jflQuotePdf(pageElements, fileName) → Promise. */
(function () {
    function loadH2C() {
        return new Promise(function (ok, fail) {
            if (window.html2canvas) return ok();
            var sc = document.createElement('script'); sc.src = '/js/html2canvas-1.4.1.min.js'; sc.onload = ok; sc.onerror = fail; document.head.appendChild(sc);
        });
    }
    function dataUrlBytes(u) { var b = atob(u.split(',')[1]), a = new Uint8Array(b.length); for (var i = 0; i < b.length; i++) a[i] = b.charCodeAt(i); return a; }
    function jpegPdf(pages, pw, ph) {
        var enc = new TextEncoder(), parts = [], len = 0, offs = [];
        var put = function (x) { var b = typeof x === 'string' ? enc.encode(x) : x; parts.push(b); len += b.length; };
        var obj = function (n, body) { offs[n] = len; put(n + ' 0 obj\n'); body(); put('\nendobj\n'); };
        put('%PDF-1.4\n%\xE2\xE3\xCF\xD3\n');
        var n = pages.length, kids = [];
        for (var i = 0; i < n; i++) kids.push((3 + i * 3) + ' 0 R');
        obj(1, function () { put('<< /Type /Catalog /Pages 2 0 R >>'); });
        obj(2, function () { put('<< /Type /Pages /Kids [' + kids.join(' ') + '] /Count ' + n + ' >>'); });
        pages.forEach(function (pg, i) {
            var po = 3 + i * 3, co = po + 1, io = po + 2;
            var content = 'q ' + pw + ' 0 0 ' + ph + ' 0 0 cm /Im' + i + ' Do Q';
            obj(po, function () { put('<< /Type /Page /Parent 2 0 R /MediaBox [0 0 ' + pw + ' ' + ph + '] /Resources << /XObject << /Im' + i + ' ' + io + ' 0 R >> >> /Contents ' + co + ' 0 R >>'); });
            obj(co, function () { put('<< /Length ' + content.length + ' >>\nstream\n' + content + '\nendstream'); });
            obj(io, function () { put('<< /Type /XObject /Subtype /Image /Width ' + pg.w + ' /Height ' + pg.h + ' /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length ' + pg.bytes.length + ' >>\nstream\n'); put(pg.bytes); put('\nendstream'); });
        });
        var xref = len, total = 3 + n * 3;
        put('xref\n0 ' + total + '\n0000000000 65535 f \n');
        for (var k = 1; k < total; k++) put(String(offs[k]).padStart(10, '0') + ' 00000 n \n');
        put('trailer\n<< /Size ' + total + ' /Root 1 0 R >>\nstartxref\n' + xref + '\n%%EOF');
        return new Blob(parts, { type: 'application/pdf' });
    }
    window.jflQuotePdf = function (els, fileName) {
        return loadH2C().then(function () {
            return [].slice.call(els).reduce(function (p, el) {
                return p.then(function (acc) {
                    return window.html2canvas(el, { scale: 2, backgroundColor: '#ffffff', useCORS: true, logging: false }).then(function (cv) {
                        acc.push({ bytes: dataUrlBytes(cv.toDataURL('image/jpeg', 0.92)), w: cv.width, h: cv.height }); return acc;
                    });
                });
            }, Promise.resolve([]));
        }).then(function (pages) {
            var a = document.createElement('a');
            a.href = URL.createObjectURL(jpegPdf(pages, 540, 780)); a.download = fileName; document.body.appendChild(a); a.click();
            setTimeout(function () { URL.revokeObjectURL(a.href); a.remove(); }, 4000);
            return fileName;
        });
    };
})();
