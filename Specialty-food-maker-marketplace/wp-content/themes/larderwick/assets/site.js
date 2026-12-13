(() => {
  const $ = (s, el = document) => el.querySelector(s)
  const $$ = (s, el = document) => [...el.querySelectorAll(s)]
  document.documentElement.classList.add('js')
  const still = matchMedia('(prefers-reduced-motion: reduce)').matches
  const money = n => '$' + (Math.abs(n - Math.round(n)) < 0.005 ? Math.round(n).toLocaleString('en-US') : n.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }))
  const store = {
    get: k => { try { return JSON.parse(localStorage.getItem(k) || '[]') } catch { return [] } },
    set: (k, v) => { try { localStorage.setItem(k, JSON.stringify(v)) } catch {} }
  }

  // Counts a number to its new value so a changed total reads as a change.
  const tween = (el, to, format, ms = 600) => {
    if (!el) return
    const from = parseFloat(el.dataset.v ?? to)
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

  // Confirm destructive buttons
  document.addEventListener('submit', e => {
    const msg = e.submitter?.dataset.confirm || e.target.dataset.confirm
    if (msg && !confirm(msg)) e.preventDefault()
  })

  // Hero search: the Food or Tastings choice decides which page the search opens.
  const search = $('[data-search]')
  search?.addEventListener('change', e => {
    if (e.target.name === 'kind') search.action = e.target.dataset.action
  })
  search?.addEventListener('submit', () => { search.elements.kind.forEach(r => { r.disabled = true }) })

  // Filters: sort submits straight away; on small screens the filters slide up as a sheet.
  $$('[data-autosubmit]').forEach(s => s.addEventListener('change', () => s.form.submit()))
  const sheet = $('#filters'), opener = $('#open-filters')
  const setSheet = on => {
    sheet.classList.toggle('open', on)
    document.body.classList.toggle('sheet-open', on)
    opener?.setAttribute('aria-expanded', on)
    if (on) sheet.querySelector('input,select,button')?.focus()
    else opener?.focus()
  }
  opener?.addEventListener('click', () => setSheet(true))
  sheet?.addEventListener('click', e => { if (e.target.closest('[data-close]')) setSheet(false) })
  document.addEventListener('click', e => { if (sheet?.classList.contains('open') && document.body.classList.contains('sheet-open') && !sheet.contains(e.target) && e.target !== opener && !opener?.contains(e.target)) setSheet(false) })
  document.addEventListener('keydown', e => {
    if (e.key !== 'Escape') return
    if (sheet?.classList.contains('open')) setSheet(false)
    if (nav?.classList.contains('open')) { nav.classList.remove('open'); toggle.setAttribute('aria-expanded', 'false'); toggle.focus() }
  })

  // Saved food lives in this browser only.
  const SAVED = 'larderwick:saved'
  let saved = new Set(store.get(SAVED))
  const paintSaved = () => {
    $$('[data-save]').forEach(b => {
      const on = saved.has(b.dataset.save)
      b.setAttribute('aria-pressed', on)
      if ($('.saved-page')) b.closest('.card').hidden = !on
    })
    $('.saved-link')?.classList.toggle('has-saved', saved.size > 0)
    const empty = $('.saved-list .empty')
    if (empty) empty.hidden = saved.size > 0 && !!$('.saved-list .card:not([hidden])')
  }

  // Compare up to three foods; the tray slides up once the first one is picked.
  const CMP = 'larderwick:compare'
  let picks = store.get(CMP)
  const tray = $('#compare-tray')
  const paintCompare = added => {
    $$('[data-compare]').forEach(b => {
      const on = picks.some(p => p.id === b.dataset.compare)
      b.setAttribute('aria-pressed', on)
      b.querySelector('span').textContent = on ? 'Comparing' : 'Compare'
    })
    if (!tray) return
    if (!picks.length) { tray.classList.remove('show'); setTimeout(() => { if (!picks.length) tray.hidden = true }, still ? 0 : 450); return }
    $('#tray-items').innerHTML = ''
    picks.forEach(p => {
      const img = new Image(44, 44)
      img.src = p.img; img.alt = p.title
      if (p.id === added) img.className = 'new'
      $('#tray-items').append(img)
    })
    $('#tray-text').textContent = picks.length === 1 ? 'Pick one or two more to compare.' : picks.length + ' foods ready to compare.'
    const go = $('#tray-go')
    go.href = go.href.split('?')[0] + '?ids=' + picks.map(p => p.id).join(',')
    go.setAttribute('aria-disabled', picks.length < 2)
    tray.hidden = false
    requestAnimationFrame(() => requestAnimationFrame(() => tray.classList.add('show')))
  }
  $('#tray-clear')?.addEventListener('click', () => { picks = []; store.set(CMP, picks); paintCompare() })

  document.addEventListener('click', e => {
    const s = e.target.closest('[data-save]')
    if (s) {
      const id = s.dataset.save
      saved.has(id) ? saved.delete(id) : saved.add(id)
      store.set(SAVED, [...saved])
      s.classList.remove('pop'); void s.offsetWidth; s.classList.add('pop')
      paintSaved()
    }
    const c = e.target.closest('[data-compare]')
    if (c) {
      const id = c.dataset.compare
      if (picks.some(p => p.id === id)) picks = picks.filter(p => p.id !== id)
      else {
        if (picks.length >= 3) picks.shift()
        picks.push({ id, title: c.dataset.title, img: c.dataset.img })
      }
      store.set(CMP, picks)
      paintCompare(id)
    }
  })
  window.addEventListener('pageshow', e => { if (e.persisted) { saved = new Set(store.get(SAVED)); picks = store.get(CMP); paintSaved(); paintCompare() } })
  paintSaved()
  paintCompare()

  // On phones a bar at the bottom jumps to the order card, and steps aside once the card or the compare tray is on screen.
  const jump = $('[data-jump]'), card = $('#order')
  if (jump && card && 'IntersectionObserver' in window) {
    let cardSeen = false
    const sync = () => jump.classList.toggle('is-hidden', cardSeen || (tray && !tray.hidden))
    new IntersectionObserver(([en]) => { cardSeen = en.isIntersecting; sync() }).observe(card)
    if (tray) new MutationObserver(sync).observe(tray, { attributes: true, attributeFilter: ['hidden'] })
  }

  // Batch gauges, price ranges and rating bars fill once, when they scroll into view.
  const io = 'IntersectionObserver' in window && new IntersectionObserver(entries => entries.forEach(en => {
    if (!en.isIntersecting) return
    en.target.classList.add('is-in')
    $$('[data-count]', en.target).forEach(el => {
      const to = parseFloat(el.dataset.count), pre = el.dataset.prefix || ''
      el.dataset.v = 0
      tween(el, to, v => pre + (pre === '$' ? v.toFixed(2) : Math.round(v)), 900)
    })
    io.unobserve(en.target)
  }), { threshold: .3 })
  $$('.gauge, [data-reveal], .market').forEach(el => io ? io.observe(el) : el.classList.add('is-in'))

  // Hero shelf: the jars-left counters tick up as the jars fill.
  $$('.slot [data-count]').forEach((el, i) => {
    const to = parseInt(el.dataset.count)
    if (still) return
    el.textContent = '0'; el.dataset.v = 0
    setTimeout(() => tween(el, to, v => Math.round(v), 1100), 450 + i * 110)
  })

  // Quantity steppers
  $$('.stepper').forEach(s => {
    const input = $('input', s)
    s.addEventListener('click', e => {
      const b = e.target.closest('[data-step]')
      if (!b) return
      const v = Math.min(+input.max || 99, Math.max(+input.min || 1, (+input.value || 1) + +b.dataset.step))
      input.value = v
      input.dispatchEvent(new Event('change', { bubbles: true }))
    })
  })

  // Order and booking quote
  const form = $('#order-form')
  if (form) {
    const price = parseFloat(form.dataset.price)
    const qty = form.elements.qty
    const run = () => {
      let n = Math.max(1, parseInt(qty.value) || 1)
      if (form.dataset.kind === 'booking') {
        const date = form.querySelector('[name=date]:checked')
        const free = date ? parseInt(date.dataset.free) : 1
        qty.max = Math.min(8, free)
        if (n > free) { n = free; qty.value = n }
        $('#q-line').textContent = money(price) + ' × ' + n + ' seat' + (n > 1 ? 's' : '')
        tween($('#q-total'), price * n, money)
        return
      }
      const left = parseInt(form.dataset.left), ws = parseFloat(form.dataset.ws), caseQty = parseInt(form.dataset.case)
      const fees = JSON.parse(form.dataset.fees)
      const wholesale = form.querySelector('[name=wholesale]:checked')?.value === '1'
      const per = wholesale ? caseQty : 1
      const maxN = wholesale ? Math.min(10, Math.floor(left / caseQty)) : Math.min(12, left)
      qty.max = Math.max(1, maxN)
      if (n > maxN) { n = Math.max(1, maxN); qty.value = n }
      const unit = wholesale ? ws * caseQty : price
      const fulfil = form.querySelector('[name=fulfil]:checked')?.value || 'pickup'
      const fee = fees[fulfil] || 0
      $('#date-field').hidden = fulfil === 'ship'
      $('#ship-note').hidden = fulfil !== 'ship'
      $('#q-line').textContent = (wholesale ? n + ' case' + (n > 1 ? 's' : '') + ' of ' + caseQty : n + ' × ' + money(price))
      $('#q-sub').textContent = money(unit * n)
      $('#q-fee-label').textContent = fulfil === 'ship' ? 'Shipping' : fulfil === 'delivery' ? 'Delivery' : 'Pickup'
      $('#q-fee').textContent = fee ? money(fee) : 'Free'
      tween($('#q-total'), unit * n + fee, money)
      const after = left - n * per
      $('#q-after').textContent = after > 0 ? after + ' will be left in this batch after your order.' : 'Your order takes the last of this batch.'
      const gauge = $('.gauge.big')
      if (gauge) {
        const bar = $('.gauge-bar i', gauge)
        bar.style.width = Math.max(0, after) / parseInt(gauge.dataset.size) * 100 + '%'
        tween($('[data-left]', gauge), Math.max(0, after), v => Math.round(v))
      }
      $('#submit-order').disabled = maxN < 1
    }
    form.addEventListener('change', run)
    form.addEventListener('input', e => { if (e.target === qty) run() })
    run()
  }

  // Listing form: show the fields for food or for a tasting.
  const listing = $('[data-listing]')
  if (listing) {
    const show = () => {
      const kind = listing.querySelector('[name=kind]:checked')?.value || listing.querySelector('[name=kind][type=hidden]')?.value || 'product'
      $$('[data-kind]', listing).forEach(box => {
        const on = box.dataset.kind === kind
        box.hidden = !on
        $$('input,select,textarea', box).forEach(f => { f.disabled = !on })
      })
      $$('[data-kind-label]', listing).forEach(l => { l.hidden = l.dataset.kindLabel !== kind })
    }
    listing.addEventListener('change', e => { if (e.target.name === 'kind') show() })
    show()
  }

  // Sign-up: the business name only appears for business buyers.
  const join = $('[data-join]')
  if (join) {
    const shop = $('[data-role-only=shop]', join)
    join.addEventListener('change', e => {
      if (e.target.name !== 'role' || !shop) return
      shop.hidden = e.target.value !== 'shop'
      shop.querySelector('input').required = e.target.value === 'shop'
    })
  }

  // Maker batch calculator
  const calc = $('#calc')
  if (calc) {
    const u = $('#c-units'), p = $('#c-price'), c = $('#c-cost'), b = $('#c-batches')
    const run = () => {
      $('#o-units').textContent = u.value
      $('#o-price').textContent = money(+p.value)
      $('#o-cost').textContent = money(+c.value)
      $('#o-batches').textContent = b.value
      const units = +u.value * +b.value
      const net = Math.max(0, (+p.value - +c.value) * units)
      tween($('#c-net'), Math.round(net), v => '$' + Math.round(v).toLocaleString('en-US'))
      $('#c-detail').textContent = units.toLocaleString('en-US') + ' units a month, ' + money(+p.value * units) + ' in sales, if every batch sells out'
    }
    calc.addEventListener('input', run)
    run()
  }
})()
