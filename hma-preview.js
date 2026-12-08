/* Static preview helper (GitHub / Vercel): car search, inventory tabs and filters from cars.json, currency display,
   and honest messages for features that need the real website server (sign-up, sign-in, payments). */
(function () {
	var BASE = window.HMA_PREVIEW_BASE || './';
	var START_QUERY = location.search; // read before the theme's scripts tidy the address bar
	var carsP = null;
	function cars() { return carsP || (carsP = window.fetch(BASE + 'cars.json').then(function (r) { return r.json(); })); }
	function abs(u) { return /^https?:/.test(u) ? u : BASE + u; }
	var realFetch = window.fetch.bind(window);
	window.fetch = function (url, opts) {
		var u = String(url && url.url || url);
		if (u.indexOf('action=hma_search') === -1) {
			if (/(^|\/)offline(\?|$)/.test(u)) { return Promise.resolve(new Response('{}', { status: 200, headers: { 'Content-Type': 'application/json' } })); }
			return realFetch(url, opts);
		}
		var p = new URL(u, location.href).searchParams;
		var words = (p.get('q') || '').toLowerCase().split(/\s+/).filter(Boolean);
		var page = +p.get('page') || 1, per = +p.get('per') || 6;
		var F = { mk: p.get('make'), md: p.get('model'), cond: p.get('cond'), year: p.get('year') }, loc = p.get('loc'), pmin = +p.get('pmin') || 0, pmax = +p.get('pmax') || 0;
		return cars().then(function (list) {
			var hits = list.filter(function (c) {
				var t = (c.title + ' ' + c.make + ' ' + c.body).toLowerCase();
				if (!words.every(function (w) { return t.indexOf(w) !== -1; })) { return false; }
				for (var k in F) { if (F[k] && c[k] !== F[k]) { return false; } }
				if (loc && (c.loc || '').indexOf(loc) === -1) { return false; }
				if (pmin && !(c.usd >= pmin)) { return false; }
				if (pmax && !(c.usd <= pmax)) { return false; }
				return true;
			});
			var items = hits.slice((page - 1) * per, page * per).map(function (c) {
				return { title: c.title, url: abs(c.url), img: c.img ? abs(c.img) : '', price: convert(c.price), meta: c.meta };
			});
			return new Response(JSON.stringify({ items: items, total: hits.length, more: page * per < hits.length }), { status: 200, headers: { 'Content-Type': 'application/json' } });
		});
	};
	var X = window.XMLHttpRequest && window.XMLHttpRequest.prototype;
	if (X) {
		var open = X.open;
		X.open = function (m, url) { if (/(^|\/)offline(\?|$)/.test(String(url))) { arguments[1] = BASE + 'cars.json'; } return open.apply(this, arguments); };
	}
	function rate() {
		var m = document.cookie.match(/(?:^|; )stm_current_currency=([^;]*)/);
		if (!m) { return null; }
		var v = decodeURIComponent(m[1]), k = v.match(/^(.*?)-\s*([\d.]+)\s*$/);
		if (!k) { return null; }
		var r = parseFloat(k[2]);
		return r && r !== 1 ? { sym: k[1].trim(), r: r } : null;
	}
	function convert(txt) {
		var fx = rate();
		if (!fx || !txt) { return txt; }
		return String(txt).replace(/\$US\s?([\d,]+(?:\.\d+)?)/g, function (_, n) { return fx.sym + ' ' + Math.round(parseFloat(n.replace(/,/g, '')) * fx.r).toLocaleString('en-US'); });
	}
	document.addEventListener('DOMContentLoaded', function () {
		if (!rate()) { return; }
		var w = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, { acceptNode: function (n) { return /\$US/.test(n.nodeValue) ? 1 : 3; } });
		var nodes = [], n;
		while ((n = w.nextNode())) { nodes.push(n); }
		nodes.forEach(function (t) { t.nodeValue = convert(t.nodeValue); });
	});
	/* Inventory page in the preview: filter the cars from cars.json (New / Used / body type / make / fuel / model / year / price),
	   show every matching car, and light up the chosen tab. The real website does this on its server. */
	document.addEventListener('DOMContentLoaded', function () {
		var box = document.querySelector('.motors-elementor-inventory-search-results');
		if (!box || !/inventory\/?(index\.html)?$/.test(location.pathname)) { return; }
		var q = new URLSearchParams(START_QUERY);
		var f = { cn: q.get('condition'), bd: q.get('body'), mk: q.get('make'), fu: q.get('fuel'), md: q.get('serie'), year: q.get('ca-year') };
		var maxp = +q.get('max_price') || 0;
		function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }
		function has(v, want) { return Array.isArray(v) ? v.indexOf(want) !== -1 : v === want; }
		cars().then(function (list) {
			var hits = list.filter(function (c) {
				if (f.cn && !has(c.cn || c.cond, f.cn)) { return false; }
				if (f.bd && !has(c.bd, f.bd)) { return false; }
				if (f.mk && c.mk !== f.mk) { return false; }
				if (f.fu && !has(c.fu, f.fu)) { return false; }
				if (f.md && c.md !== f.md) { return false; }
				if (f.year && String(c.year) !== f.year) { return false; }
				if (maxp && !(c.usd <= maxp)) { return false; }
				return true;
			});
			box.innerHTML = '<div class="hma-pv-inv"><p class="hma-pv-inv__count"><b>' + hits.length + '</b> ' + (hits.length === 1 ? 'car matches' : 'cars match') + '</p>' +
				(hits.length ? '<div class="hma-s__results is-grid hma-pv-inv__grid">' + hits.map(function (c) {
					return '<a class="hma-s__item hma-cc" href="' + esc(abs(c.url)) + '">' + (c.img ? '<img src="' + esc(abs(c.img)) + '" alt="" loading="lazy">' : '<span class="hma-s__noimg"></span>') +
						'<span class="hma-s__txt"><b>' + esc(c.title) + '</b><small>' + esc(c.meta) + '</small></span><span class="hma-cc__foot"><span class="hma-s__price">' + esc(convert(c.price)) + '</span>' + (c.book ? '<span class="hma-cc__btn hma-pv-book" role="link" tabindex="0" data-book="' + esc(abs(c.book)) + '">Book this car</span>' : '<span class="hma-cc__btn">View Details</span>') + '</span></a>';
				}).join('') + '</div>' : '<p class="hma-s__empty">No cars match this choice yet. <a href="' + esc(BASE) + 'inventory/">Show all cars</a></p>') + '</div>';
			// the theme's own list code had fixed this area's height (only 22 px showed on phones): let it grow with the cars
			for (var up = box, n = 0; up && up !== document.body && n < 6; up = up.parentElement, n++) { up.style.height = 'auto'; up.style.maxHeight = 'none'; up.style.minHeight = '0'; if (getComputedStyle(up).overflow !== 'visible') { up.style.overflow = 'visible'; } }
			box.addEventListener('click', function (e) { var b = e.target.closest('[data-book]'); if (b) { e.preventDefault(); e.stopPropagation(); location.href = b.getAttribute('data-book'); } });
			box.addEventListener('keydown', function (e) { var b = e.target.closest('[data-book]'); if (b && e.key === 'Enter') { e.preventDefault(); location.href = b.getAttribute('data-book'); } });
			document.querySelectorAll('.stm_ajax_pagination, .stm-blog-pagination, .page-numbers, .stm-listing-pagination').forEach(function (e) { e.style.display = 'none'; });
			// Owner (2026-12-08): the 7 body-type tabs follow All cars / New / Used – counts and links
			// for the chosen tab only (e.g. on "New": new SUVs, new sedans …), biggest 7 shown.
			var chips = document.querySelector('.hma-inv-chips');
			if (chips) {
				var names = {}, per = {}, order = [];
				chips.querySelectorAll('a').forEach(function (a) { var s = new URL(a.getAttribute('href'), location.href).searchParams.get('body'); if (s) { names[s] = a.firstChild.nodeValue.trim(); } });
				list.forEach(function (c) {
					if (f.cn && !has(c.cn || c.cond, f.cn)) { return; }
					(Array.isArray(c.bd) ? c.bd : (c.bd ? [c.bd] : [])).forEach(function (b) { if (!per[b]) { per[b] = 0; order.push(b); } per[b]++; });
				});
				order.sort(function (a, b) { return per[b] - per[a]; });
				var inv = new URL(chips.querySelector('a') ? chips.querySelector('a').getAttribute('href') : 'inventory/', location.href);
				chips.innerHTML = order.slice(0, 7).map(function (b) {
					var nm = names[b] || b.replace(/-/g, ' ').replace(/\b\w/g, function (x) { return x.toUpperCase(); }).replace(/\bSuv\b/g, 'SUV');
					var u = new URL(inv.pathname, location.href); if (f.cn) { u.searchParams.set('condition', f.cn); } u.searchParams.set('body', b);
					return '<a href="' + esc(u.pathname + u.search) + '">' + esc(nm) + ' <span>' + per[b] + '</span></a>';
				}).join('');
			}
			document.querySelectorAll('.hma-inv-pills a, .hma-inv-chips a').forEach(function (a) {
				var u = new URL(a.getAttribute('href'), location.href).searchParams, on;
				if (u.get('body')) { on = u.get('body') === f.bd && (u.get('condition') || null) === (f.cn || null); } else if (u.get('condition')) { on = u.get('condition') === f.cn; } else { on = !f.cn && !f.bd && !f.mk && !f.fu && !f.md && !f.year && !maxp; }
				a.classList.toggle('is-on', !!on); if (on) { a.setAttribute('aria-current', 'page'); } else { a.removeAttribute('aria-current'); }
			});
			document.querySelectorAll('h1,h2,h3,h4,span,div').forEach(function (e) { if (e.childNodes.length === 1 && e.firstChild.nodeType === 3 && /^\s*\d+\s+matches\s*$/i.test(e.textContent)) { e.textContent = hits.length + ' matches'; } });
		});
		var st = document.createElement('style');
		st.textContent = '.hma-pv-inv__count{margin:0 0 14px;font-size:15px;color:#334155}.hma-pv-inv__grid{display:grid!important;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:16px}.hma-pv-inv__grid{position:static!important;max-height:none!important;height:auto!important;overflow:visible!important;box-shadow:none!important;background:none!important;border:0!important;padding:0!important;margin:0!important;width:100%!important;inset:auto!important}.hma-pv-inv__grid .hma-s__txt b{display:block!important;-webkit-line-clamp:unset!important;overflow:visible!important;white-space:normal!important;min-height:0!important}.hma-pv-inv{display:block!important;height:auto!important;width:100%}.hma-pv-inv__grid .hma-cc{height:auto!important}.hma-pv-inv__grid .hma-cc img{width:100%;aspect-ratio:16/10;object-fit:cover}.hma-pv-book{display:inline-flex!important;align-items:center;justify-content:center;background:linear-gradient(135deg,#22C55E,#15803D)!important;color:#fff!important;border-radius:12px;padding:10px 16px!important;font-weight:800;cursor:pointer}@media (max-width:600px){.hma-pv-inv__grid{grid-template-columns:1fr!important}.hma-pv-inv__grid .hma-cc .hma-s__txt b{font-size:17px}.hma-pv-inv__grid .hma-cc__foot{display:flex;flex-direction:column;align-items:stretch;gap:10px}.hma-pv-book{width:100%;padding:13px 16px!important;font-size:16px}}';
		document.head.appendChild(st);
	});
	document.addEventListener('submit', function (e) {
		var f = e.target, a = f.getAttribute('action') || '';
		if (/(^|\/)offline(\?|$)/.test(a)) {
			e.preventDefault(); e.stopPropagation();
			var m = f.querySelector('.hma-preview-note');
			if (!m) { m = document.createElement('p'); m.className = 'hma-preview-note'; m.style.cssText = 'grid-column:1/-1;margin:12px 0 0;padding:12px 14px;border-radius:12px;background:#FFF6D6;color:#6B5400;font-weight:600'; f.appendChild(m); }
			m.textContent = 'This is a preview of the new design. Sign-up, sign-in and payments work on the real website.';
		}
	}, true);
})();
