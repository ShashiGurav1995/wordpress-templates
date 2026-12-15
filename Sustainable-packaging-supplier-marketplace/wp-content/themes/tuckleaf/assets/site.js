(() => {
  const $ = (s, el = document) => el.querySelector(s)
  const $$ = (s, el = document) => [...el.querySelectorAll(s)]
  document.documentElement.classList.add('js')
  const still = matchMedia('(prefers-reduced-motion: reduce)').matches
  const money = n => '$' + (Math.abs(n - Math.round(n)) < 0.005 && n >= 10 ? Math.round(n).toLocaleString('en-US') : n.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }))
  const unit = n => '$' + n.toFixed(2)
  const num = n => Math.round(n).toLocaleString('en-US')
  const store = {
    get: k => { try { return JSON.parse(localStorage.getItem(k) || '[]') } catch { return [] } },
    set: (k, v) => { try { localStorage.setItem(k, JSON.stringify(v)) } catch {} }
  }

  // Counts a number to its new value so a changed total reads as a change.
  const frames = new WeakMap()
  const tween = (el, to, format, ms = 600, from) => {
    if (!el) return
    cancelAnimationFrame(frames.get(el))
    from = from ?? parseFloat(el.dataset.v ?? to)
    el.dataset.v = to
    if (still || from === to) { el.textContent = format(to); return }
    const t0 = performance.now()
    const step = t => {
      const k = Math.min(1, (t - t0) / ms), e = 1 - Math.pow(1 - k, 3)
      el.textContent = format(from + (to - from) * e)
      if (k < 1) frames.set(el, requestAnimationFrame(step))
    }
    frames.set(el, requestAnimationFrame(step))
  }

  // Navigation
  const toggle = $('#toggle'), nav = $('#nav')
  if (toggle) toggle.onclick = () => toggle.setAttribute('aria-expanded', nav.classList.toggle('open'))

  // Confirm destructive buttons
  document.addEventListener('submit', e => {
    const msg = e.submitter?.dataset.confirm || e.target.dataset.confirm
    if (msg && !confirm(msg)) e.preventDefault()
  })

  // Hero search: Packaging or Book a pro decides which page the search opens.
  const search = $('[data-search]')
  if (search) {
    const sync = () => {
      const r = search.querySelector('[name=look]:checked')
      search.action = r.dataset.action
      search.elements.q.placeholder = r.dataset.hint
      $$('[data-only]', search).forEach(el => {
        const on = el.dataset.only === r.value
        el.hidden = !on
        $$('select,input', el).forEach(f => { f.disabled = !on })
      })
    }
    search.addEventListener('change', e => { if (e.target.name === 'look') sync() })
    search.addEventListener('formdata', e => {
      e.formData.delete('look')
      $$('select', search).forEach(s => { if (!s.value) e.formData.delete(s.name) })
    })
    window.addEventListener('pageshow', sync)
    sync()
  }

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
  document.addEventListener('click', e => { if (sheet?.classList.contains('open') && !sheet.contains(e.target) && e.target !== opener && !opener?.contains(e.target)) setSheet(false) })
  document.addEventListener('keydown', e => {
    if (e.key !== 'Escape') return
    if (sheet?.classList.contains('open')) setSheet(false)
    if (nav?.classList.contains('open')) { nav.classList.remove('open'); toggle.setAttribute('aria-expanded', 'false'); toggle.focus() }
  })

  // Saved listings live in this browser only.
  const SAVED = 'tuckleaf:saved'
  let saved = new Set(store.get(SAVED))
  const paintSaved = () => {
    $$('[data-save]').forEach(b => {
      const on = saved.has(b.dataset.save)
      b.setAttribute('aria-pressed', on)
      if ($('.saved-page')) b.closest('.card').hidden = !on
    })
    const badge = $('[data-saved-count]')
    if (badge) { badge.hidden = !saved.size; badge.textContent = saved.size }
    const empty = $('.saved-list .empty')
    if (empty) empty.hidden = saved.size > 0 && !!$('.saved-list .card:not([hidden])')
  }

  // Compare up to three listings; the tray slides up once the first one is picked.
  const CMP = 'tuckleaf:compare'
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
    $('#tray-text').textContent = picks.length === 1 ? 'Pick one or two more to compare.' : picks.length + ' listings ready to compare.'
    const go = $('#tray-go')
    go.dataset.base ||= go.href
    const url = new URL(go.dataset.base)
    url.searchParams.set('ids', picks.map(p => p.id).join(','))
    if (picks.length < 2) go.removeAttribute('href')
    else go.href = url.href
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

  // Price ladders, stock gauges, price spreads and rating bars draw in once, when they scroll into view.
  const countUp = root => {
    $$('[data-count]', root).forEach(el => {
      const to = parseFloat(el.dataset.count), dec = parseInt(el.dataset.decimals || 0), suf = el.dataset.suffix || ''
      tween(el, to, v => (dec ? v.toFixed(dec) : num(v)) + suf, 900, 0)
    })
    $$('[data-money]', root).forEach(el => {
      const to = parseFloat(el.dataset.money)
      tween(el, to, unit, 1100, parseFloat(el.dataset.from || to * 1.6))
    })
  }
  const io = 'IntersectionObserver' in window && new IntersectionObserver(entries => entries.forEach(en => {
    if (!en.isIntersecting) return
    en.target.classList.add('is-in')
    countUp(en.target)
    io.unobserve(en.target)
  }), { threshold: .25 })
  $$('.ladder, .stock, [data-reveal], .market, .board, .proof, .review-summary, .reviews, .cert-grid').forEach(el => io ? io.observe(el) : el.classList.add('is-in'))

  // Quantity steppers move in whole cases.
  $$('.stepper').forEach(s => {
    const input = $('input', s)
    s.addEventListener('click', e => {
      const b = e.target.closest('[data-step]')
      if (!b) return
      const step = parseInt(input.step) || 1
      const v = Math.min(+input.max || 1e9, Math.max(+input.min || 1, (+input.value || 0) + +b.dataset.step * step))
      input.value = v
      input.dispatchEvent(new Event('change', { bubbles: true }))
    })
  })

  // Order quote: the price ladder lights the tier that applies as the quantity changes.
  const form = $('#order-form')
  if (form && form.dataset.kind === 'order') {
    const tiers = JSON.parse(form.dataset.tiers), caseQty = parseInt(form.dataset.case), moq = parseInt(form.dataset.moq), max = parseInt(form.dataset.max)
    const fees = JSON.parse(form.dataset.fees), printFee = parseFloat(form.dataset.print || 0)
    const qty = form.elements.qty
    const rungs = $$('.ladder-box .ladder li')
    const gauge = $('.stock.big'), left = gauge ? parseInt($('[data-left]', gauge)?.textContent.replace(/,/g, '') || 0) : 0
    if (gauge) $('[data-stock-label]', gauge).textContent = 'left after this order'
    let last = -1
    const run = snap => {
      let n = parseInt(qty.value) || moq
      if (snap) {
        n = Math.max(moq, Math.min(max, Math.round(n / caseQty) * caseQty))
        qty.value = n
      }
      const valid = n >= moq && n <= max && n % caseQty === 0
      let t = -1
      tiers.forEach(([min], i) => { if (n >= min) t = i })
      const price = t >= 0 ? tiers[t][1] : tiers[0][1]
      rungs.forEach((li, i) => li.classList.toggle('active', i === t))
      if (t !== last && t >= 0 && rungs[t] && !still) { rungs[t].classList.remove('bump'); void rungs[t].offsetWidth; rungs[t].classList.add('bump') }
      last = t
      const next = tiers[t + 1]
      $('#tier-note').innerHTML = !valid
        ? 'Choose ' + num(moq) + ' to ' + num(max) + ', in cases of ' + num(caseQty) + '.'
        : next && next[0] > max ? 'Best available price for the current stock and order limit.'
        : next ? 'Add <b>' + num(next[0] - n) + '</b> more for ' + unit(next[1]) + ' each.' : 'You’re on the best price tier.'
      const fulfil = form.querySelector('[name=fulfil]:checked')?.value || 'parcel'
      const fee = fees[fulfil] || 0
      const print = form.elements.print?.checked ? printFee : 0
      $('#q-line').textContent = num(n) + ' × ' + unit(price)
      $('#q-sub').textContent = money(price * n)
      $('#q-print-row').hidden = !print
      $('#q-print').textContent = money(print)
      $('#q-fee-label').textContent = fulfil === 'pickup' ? 'Pickup' : fulfil === 'freight' ? 'Freight' : 'Shipping'
      $('#q-fee').textContent = fulfil === 'freight' ? 'Quoted after confirming' : fee ? money(fee) : 'Free'
      tween($('#q-total'), price * n + print + fee, money)
      if (gauge) {
        const after = Math.max(0, left - n)
        tween($('[data-left]', gauge), after, num, 500)
        gauge.style.setProperty('--level', Math.max(after ? 4 : 0, after / parseInt(gauge.dataset.shelf) * 100) + '%')
      }
      form.querySelector('button.btn').disabled = !valid
    }
    form.addEventListener('change', e => run(e.target === qty))
    qty.addEventListener('input', () => run(false))
    run(true)
  }
  if (form && form.dataset.kind === 'booking') {
    const after = $('#q-after')
    const run = () => {
      const r = form.querySelector('[name=slot]:checked')
      after.textContent = r ? 'Selected: ' + r.dataset.label + ' (Eastern).' : ''
    }
    form.addEventListener('change', run)
    run()
  }

  // Listing form: show the fields for packaging or for a service.
  const listing = $('[data-listing]')
  if (listing) {
    const show = () => {
      const kind = listing.querySelector('[name=kind]:checked')?.value || listing.querySelector('[name=kind][type=hidden]')?.value || 'product'
      $$('[data-kind]', listing).forEach(box => {
        const on = box.dataset.kind === kind
        box.hidden = !on
        $$('input,select,textarea', box).forEach(f => { if (!f.dataset.locked) f.disabled = !on })
      })
      const fee = listing.elements.sample_fee
      if (fee && kind === 'product') fee.disabled = listing.querySelector('[name=samples]:checked')?.value !== 'paid'
      const pf = listing.elements.print_fee
      if (pf && kind === 'product') pf.disabled = !listing.elements.print.checked
    }
    $$('input:disabled', listing).forEach(f => { f.dataset.locked = 1 })
    listing.addEventListener('change', show)
    show()
  }

  // Sign-up: the business name is required for suppliers and pros.
  const join = $('[data-join]')
  if (join) {
    const sync = () => {
      const role = join.querySelector('[name=role]:checked')?.value || 'buyer'
      $$('[data-role-label]', join).forEach(l => { l.hidden = !l.dataset.roleLabel.split(' ').includes(role) })
      join.elements.business.required = role !== 'buyer'
      join.elements.business.placeholder = role === 'buyer' ? 'The brand you buy packaging for' : 'As buyers will see it'
    }
    join.addEventListener('change', e => { if (e.target.name === 'role') sync() })
    sync()
  }

  // Supplier calculator
  const calc = $('#calc')
  if (calc) {
    const o = $('#c-orders'), u = $('#c-units'), p = $('#c-price'), c = $('#c-cost')
    const run = () => {
      $('#o-orders').textContent = o.value
      $('#o-units').textContent = num(+u.value)
      $('#o-price').textContent = unit(+p.value)
      $('#o-cost').textContent = unit(+c.value)
      const units = +o.value * +u.value
      const net = Math.max(0, (+p.value - +c.value) * units)
      tween($('#c-net'), Math.round(net), v => '$' + num(v))
      $('#c-detail').textContent = num(units) + ' units a month, ' + money(+p.value * units) + ' in sales'
    }
    calc.addEventListener('input', run)
    run()
  }
})()
