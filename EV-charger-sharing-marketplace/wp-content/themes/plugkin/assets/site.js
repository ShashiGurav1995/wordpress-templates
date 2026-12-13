(() => {
  const $ = (s, el = document) => el.querySelector(s)
  const $$ = (s, el = document) => [...el.querySelectorAll(s)]
  document.documentElement.classList.add('js')
  const still = matchMedia('(prefers-reduced-motion: reduce)').matches
  const money = n => '$' + (Number.isInteger(n) ? n : n.toFixed(2))

  // Counts a number up so a changed total reads as a change.
  const tween = (el, to, format, ms = 650) => {
    const from = parseFloat(el.dataset.v || '0')
    el.dataset.v = to
    if (still || from === to) { el.textContent = format(to); return }
    const t0 = performance.now()
    const step = t => {
      const k = Math.min(1, (t - t0) / ms), e = 1 - Math.pow(1 - k, 3)
      el.textContent = format(from + (to - from) * e)
      if (k < 1) requestAnimationFrame(step)
    }
    requestAnimationFrame(step)
  }

  // Navigation
  const toggle = $('#toggle'), nav = $('#nav')
  if (toggle) toggle.onclick = () => toggle.setAttribute('aria-expanded', nav.classList.toggle('open'))
  document.addEventListener('keydown', e => {
    if (e.key === 'Escape' && nav?.classList.contains('open')) { nav.classList.remove('open'); toggle.setAttribute('aria-expanded', 'false'); toggle.focus() }
  })

  // Confirm destructive buttons
  document.addEventListener('submit', e => {
    const msg = e.submitter?.dataset.confirm || e.target.dataset.confirm
    if (msg && !confirm(msg)) e.preventDefault()
  })

  // Hero: the battery fills while the energy counter ticks up
  const kwh = $('#kwh')
  if (kwh) {
    if (still) kwh.textContent = '7.2'
    else setTimeout(() => tween(kwh, 7.2, v => v.toFixed(1), 1800), 1700)
  }

  // Filters dialog and mobile map
  const sheet = $('#filters')
  $('#open-filters')?.addEventListener('click', () => sheet.showModal())
  sheet?.addEventListener('click', e => { if (e.target === sheet || e.target.closest('[data-close]')) sheet.close() })
  const mapToggle = $('#toggle-map')
  mapToggle?.addEventListener('click', () => {
    const on = $('#map-panel').classList.toggle('show')
    mapToggle.setAttribute('aria-pressed', on)
    if (on) { window.plugkinMap?.invalidateSize(); $('#map-panel').scrollIntoView({ behavior: still ? 'auto' : 'smooth' }) }
  })

  // Saved chargers live in this browser only
  const key = 'plugkin:saved'
  const read = () => { try { return new Set(JSON.parse(localStorage.getItem(key) || '[]')) } catch { return new Set() } }
  let saved = read()
  const paint = () => {
    $$('[data-save]').forEach(b => {
      const on = saved.has(b.dataset.save)
      b.setAttribute('aria-pressed', on)
      b.closest('.card')?.classList.toggle('is-saved', on)
    })
    $('.saved-link')?.classList.toggle('has-saved', saved.size > 0)
    const list = $('.saved-list')
    if (list) $('.empty', list).hidden = !!$('.card.is-saved', list)
  }
  document.addEventListener('click', e => {
    const b = e.target.closest('[data-save]')
    if (!b) return
    const id = b.dataset.save
    saved.has(id) ? saved.delete(id) : saved.add(id)
    try { localStorage.setItem(key, JSON.stringify([...saved])) } catch {}
    b.classList.remove('pop'); void b.offsetWidth; b.classList.add('pop')
    paint()
  })
  window.addEventListener('pageshow', e => { if (e.persisted) { saved = read(); paint() } })
  paint()

  // Reveal sections once, as they arrive
  const io = 'IntersectionObserver' in window && new IntersectionObserver(entries => entries.forEach(en => {
    if (!en.isIntersecting) return
    en.target.classList.add('is-in')
    $$('[data-count]', en.target).forEach(el => {
      const to = parseFloat(el.dataset.count), pre = el.dataset.prefix || ''
      el.dataset.v = 0
      tween(el, to, v => pre + (pre === '$' ? (Number.isInteger(to) ? Math.round(v) : v.toFixed(2)) : Math.round(v)), 900)
    })
    io.unobserve(en.target)
  }), { threshold: .25 })
  $$('[data-reveal]').forEach((el, i) => {
    $$('li', el).forEach((li, n) => li.style.setProperty('--n', n))
    io ? io.observe(el) : el.classList.add('is-in')
  })

  // Booking quote: the meter fills to the share of a typical 75 kWh pack
  const form = $('#booking')
  if (form) {
    const { connector, date, start, hours, intent } = form.elements
    const rate = parseFloat(form.dataset.rate), kw = parseFloat(form.dataset.kw), close = parseInt(form.dataset.close)
    const send = $('#submit-booking')
    const label = send.textContent
    const update = () => {
      const ask = intent && intent.value === 'enquire'
      $('#when').hidden = ask
      if (date) date.disabled = start.disabled = hours.disabled = ask
      const h = parseInt(hours.value), s = parseInt(start.value)
      const over = s + h > close
      $('#q-warn').hidden = !over
      hours.setCustomValidity(over && !ask ? 'This session runs past closing time.' : '')
      const energy = Math.round(kw * h * 10) / 10
      $('#meter-fill').style.width = Math.min(100, energy / 75 * 100) + '%'
      tween($('#q-kwh'), energy, v => (Math.round(v * 10) / 10).toString())
      tween($('#q-miles'), Math.round(energy * 3.5 / 5) * 5, v => Math.round(v))
      $('#q-line').textContent = money(rate) + ' × ' + h + ' hour' + (h > 1 ? 's' : '')
      tween($('#q-total'), rate * h, v => money(Math.round(v * 100) / 100))
      if (send.name) send.value = ask ? 'enquire' : 'book'
      send.textContent = ask ? 'Send question' : label
    }
    form.addEventListener('change', update)
    update()
  }

  // Host earnings estimate
  const calc = $('#calc')
  if (calc) {
    const r = $('#c-rate'), h = $('#c-hours'), k = $('#c-kw'), p = $('#c-power')
    const run = () => {
      const rate = +r.value, hrs = +h.value, kw = +k.value, price = Math.max(0, +p.value || 0)
      $('#o-rate').textContent = money(rate); $('#o-hours').textContent = hrs; $('#o-kw').textContent = kw + ' kW'
      const gross = rate * hrs * 4.33, cost = kw * hrs * 4.33 * price
      tween($('#c-net'), Math.max(0, Math.round(gross - cost)), v => '$' + Math.round(v).toLocaleString('en-US'))
      $('#c-detail').textContent = money(Math.round(gross)) + ' in bookings minus about ' + money(Math.round(cost)) + ' of electricity'
    }
    calc.addEventListener('input', run)
    run()
  }

  // Map of results, with pins tied to the cards
  const mapEl = $('#map')
  if (mapEl && window.L) {
    const points = JSON.parse(mapEl.dataset.points || '[]')
    const map = L.map(mapEl, { scrollWheelZoom: false, zoomControl: true }).setView([45.53, -122.66], 12)
    window.plugkinMap = map
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 18, attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>' }).addTo(map)
    const markers = {}
    points.forEach((pt, i) => {
      if (pt.area) {
        L.circle([pt.lat, pt.lng], { radius: 450, className: 'area-ring' }).addTo(map)
        map.setView([pt.lat, pt.lng], 14)
        return
      }
      const icon = L.divIcon({ className: 'pin-wrap', html: `<a class="pin" href="${pt.url}" style="--i:${i}" data-pin="${pt.id}">${pt.price}</a>`, iconSize: [0, 0] })
      markers[pt.id] = L.marker([pt.lat, pt.lng], { icon, title: pt.title, keyboard: false }).addTo(map)
    })
    const ids = Object.keys(markers)
    const frame = () => {
      map.invalidateSize()
      if (ids.length > 1) map.fitBounds(L.featureGroup(Object.values(markers)).getBounds(), { padding: [36, 36], maxZoom: 14 })
      else if (ids.length === 1) map.setView(markers[ids[0]].getLatLng(), 14)
    }
    frame()
    window.addEventListener('load', frame, { once: true })
    const hot = (id, on) => {
      document.querySelector(`[data-pin="${id}"]`)?.classList.toggle('hot', on)
      document.querySelector(`.card[data-id="${id}"]`)?.classList.toggle('is-hot', on)
    }
    $$('.card[data-id]').forEach(c => {
      c.addEventListener('mouseenter', () => hot(c.dataset.id, true))
      c.addEventListener('mouseleave', () => hot(c.dataset.id, false))
      c.addEventListener('focusin', () => hot(c.dataset.id, true))
      c.addEventListener('focusout', () => hot(c.dataset.id, false))
    })
    mapEl.addEventListener('mouseover', e => { const p = e.target.closest('[data-pin]'); if (p) hot(p.dataset.pin, true) })
    mapEl.addEventListener('mouseout', e => { const p = e.target.closest('[data-pin]'); if (p) hot(p.dataset.pin, false) })
  }
})()
