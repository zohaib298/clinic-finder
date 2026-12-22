const $ = (sel, root = document) => root.querySelector(sel);
const $$ = (sel, root = document) => [...root.querySelectorAll(sel)];
const escapeHtml = (s) => s.replace(/[&<>"']/g, (c) => `&#${c.charCodeAt(0)};`);

/* About 100 m is close enough to rank hospitals, so that is all we put in the address. */
const roundPlace = (pos) => ({ lat: pos.coords.latitude.toFixed(3), lng: pos.coords.longitude.toFixed(3) });

const store = {
    get() { try { return JSON.parse(sessionStorage.getItem('cf_place')); } catch { return null; } },
    set(place) { try { place ? sessionStorage.setItem('cf_place', JSON.stringify(place)) : sessionStorage.removeItem('cf_place'); } catch { /* private mode */ } },
};

function locate() {
    return new Promise((resolve, reject) => {
        if (!navigator.geolocation) return reject(new Error('unsupported'));
        navigator.geolocation.getCurrentPosition((p) => resolve(roundPlace(p)), reject, { timeout: 15000, maximumAge: 300000 });
    });
}

/* Home page: where are you, then what do you need a hospital for. */
function ask(root) {
    const words = JSON.parse(root.dataset.words);
    const labels = JSON.parse(root.dataset.labels);
    const status = $('[data-locate-status]', root);
    const need = $('#need', root);
    const hint = $('[data-need-hint]', root);
    let place = store.get();

    const show = (step, focus = true) => {
        $$('[data-step]', root).forEach((el) => el.classList.toggle('hidden', el.dataset.step !== step));
        if (step === 'need') {
            $('[data-place]', root).textContent = place.city ? `In ${place.city}` : 'Near your location';
            if (focus && matchMedia('(pointer: fine)').matches) need.focus();
        }
    };
    const choose = (p) => { place = p; store.set(p); show('need'); };
    const go = (params) => { location.href = `${root.dataset.home}?${new URLSearchParams({ ...place, ...params })}`; };

    const askLocation = async () => {
        status.textContent = 'Waiting for you to allow location…';
        try {
            choose(await locate());
        } catch (e) {
            if (place) return;
            status.textContent = e.code === 1 ? 'Location is blocked. Choose your city below.' : 'We couldn’t get your location. Choose your city below.';
        }
    };

    const match = (text) => Object.keys(words).filter((k) => words[k].some((w) => new RegExp(`\\b${w.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')}\\b`, 'i').test(text)));

    $('[data-locate]', root).addEventListener('click', askLocation);
    $('[data-change-place]', root).addEventListener('click', () => { place = null; store.set(null); status.textContent = ''; show('where'); });
    $$('[data-city]', root).forEach((a) => a.addEventListener('click', (e) => { e.preventDefault(); choose({ city: a.dataset.city }); }));
    $$('[data-go]', root).forEach((b) => b.addEventListener('click', () => go(Object.fromEntries(new URLSearchParams(b.dataset.go)))));
    need.addEventListener('input', () => {
        const found = match(need.value);
        hint.textContent = need.value.trim() === '' ? '' : found.length ? `Department: ${found.map((k) => labels[k]).join(', ')}` : 'No department matches yet. We’ll show general hospitals.';
    });
    $('form[data-step=need]', root).addEventListener('submit', (e) => {
        e.preventDefault();
        const v = need.value.trim();
        go(v ? { need: v } : { type: 'hospital' });
    });

    if (place) show('need', false);
    else askLocation();
}

function drawMap(el) {
    if (!window.L) return null;
    const points = JSON.parse(el.dataset.points);
    const me = JSON.parse(el.dataset.me);
    const map = L.map(el, { scrollWheelZoom: false });
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors' }).addTo(map);

    const markers = {};
    const bounds = [];
    points.forEach((p) => {
        const icon = L.divIcon({ className: '', iconSize: [28, 28], iconAnchor: [14, 14], html: `<span class="pin${p.er ? ' pin-er' : ''}">${p.n ?? 'H'}</span>` });
        markers[p.id] = L.marker([p.lat, p.lng], { icon, title: p.name, zIndexOffset: 1000 - (p.n ?? 0) }).addTo(map);
        if (p.url) markers[p.id].bindPopup(`<a href="${escapeHtml(p.url)}" style="font-weight:700">${escapeHtml(p.name)}</a>`);
        bounds.push([p.lat, p.lng]);
    });
    if (me) {
        L.marker(me, { icon: L.divIcon({ className: '', iconSize: [18, 18], html: '<span class="pin-me" style="display:block"></span>' }), title: 'You are here', zIndexOffset: 2000 }).addTo(map);
        // Frame the visitor and the closest few, not a match in another city.
        const close = bounds.splice(0).slice(0, 6).filter((p, i) => i === 0 || map.distance(p, me) < 30000);
        bounds.push(...close);
        bounds.push(me);
    }
    const fit = () => {
        if (el.dataset.zoom && bounds.length) map.setView(bounds[0], Number(el.dataset.zoom));
        else if (bounds.length) map.fitBounds(bounds, { padding: [36, 36], maxZoom: 15 });
        else map.setView([30.4, 70.3], 5);
    };
    fit();
    return { map, markers, fit };
}

function results() {
    const el = $('#map');
    const drawn = el && drawMap(el);

    if (drawn) {
        $$('.result').forEach((row) => {
            const toggle = (on) => {
                const m = drawn.markers[row.dataset.id];
                if (!m) return;
                $('.pin', m.getElement())?.classList.toggle('is-active', on);
                m.setZIndexOffset(on ? 3000 : 0);
            };
            row.addEventListener('mouseenter', () => toggle(true));
            row.addEventListener('mouseleave', () => toggle(false));
            row.addEventListener('focusin', () => toggle(true));
            row.addEventListener('focusout', () => toggle(false));
        });
    }

    const toggle = $('#map-toggle');
    toggle?.addEventListener('click', () => {
        const mapOn = toggle.getAttribute('aria-pressed') !== 'true';
        toggle.setAttribute('aria-pressed', mapOn);
        $('[data-list]').classList.toggle('hidden', mapOn);
        $('[data-map-panel]').classList.toggle('hidden', !mapOn);
        $$('[data-when]', toggle).forEach((s) => { const on = (s.dataset.when === 'map') === mapOn; s.classList.toggle('hidden', !on); s.classList.toggle('flex', on); });
        if (mapOn && drawn) { drawn.map.invalidateSize(); drawn.fit(); }
        $('#results').scrollIntoView({ block: 'start' });
    });

    const filters = $('#filters');
    $('#filters-toggle')?.addEventListener('click', (e) => {
        e.currentTarget.setAttribute('aria-expanded', filters.classList.toggle('is-open'));
    });
    if (filters) {
        // Leave empty fields out of the address so it stays shareable.
        filters.addEventListener('submit', () => $$('input, select', filters).forEach((i) => { if (i.value === '') i.disabled = true; }));
        addEventListener('pageshow', () => $$('input, select', filters).forEach((i) => { i.disabled = false; }));
        $$('select, input[type=checkbox]', filters).forEach((i) => i.addEventListener('change', () => {
            if (i.name === 'city' && i.value) $$('input[name=lat], input[name=lng]', filters).forEach((h) => { h.value = ''; });
            filters.requestSubmit();
        }));
    }

    $('#near-me')?.addEventListener('click', async (e) => {
        const label = $('span', e.currentTarget);
        label.textContent = 'Finding you…';
        try {
            const p = await locate();
            store.set(p);
            const u = new URL(location.href);
            ['city', 'page'].forEach((k) => u.searchParams.delete(k));
            u.searchParams.set('lat', p.lat);
            u.searchParams.set('lng', p.lng);
            location.href = u;
        } catch {
            label.textContent = 'Location is blocked';
        }
    });
}

const home = $('#ask');
if (home) ask(home);
else results();
