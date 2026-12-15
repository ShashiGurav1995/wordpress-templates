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

  // Counts a number to its new value so a changed price reads as a change.
  const frames = new WeakMap()
  const tween = (el, to, format, ms = 550) => {
    if (!el) return
    cancelAnimationFrame(frames.get(el))
    const from = parseFloat(el.dataset.v ?? to)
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

  // The one load sequence: the hero commission sheet develops from sketch to finished piece.
  const hero = $('[data-play]')
  if (hero) {
    const go = () => hero.classList.add('play')
    if (still) go()
    else (document.fonts?.ready || Promise.resolve()).then(() => requestAnimationFrame(go))
  }

  // Navigation
  const toggle = $('#toggle'), nav = $('#nav')
  if (toggle) toggle.onclick = () => toggle.setAttribute('aria-expanded', nav.classList.toggle('open'))

  // Confirm destructive buttons
  document.addEventListener('submit', e => {
    const msg = e.submitter?.dataset.confirm || e.target.dataset.confirm
    if (msg && !confirm(msg)) e.preventDefault()
  })

  // Filters: sort and quick filters submit straight away; on small screens the filters slide up as a sheet.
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
  const SAVED = 'gessowren:saved'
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

  // Compare up to three listings; the tray slides up once the first one is picked.
  const CMP = 'gessowren:compare'
  let picks = store.get(CMP)
  const tray = $('#compare-tray')
  const paintCompare = added => {
    $$('[data-compare]').forEach(b => {
      const on = picks.some(p => p.id === b.dataset.compare)
      b.setAttribute('aria-pressed', on)
      b.querySelector('span').textContent = on ? 'Comparing' : 'Compare'
    })
    if (!tray) return
    if (!picks.length) { tray.classList.remove('show'); setTimeout(() => { if (!picks.length) tray.hidden = true }, still ? 0 : 400); return }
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
  $('#tray-go')?.addEventListener('click', e => { if (picks.length < 2) e.preventDefault() })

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

  // On phones a bar at the bottom jumps to the request card, and steps aside once the card or the compare tray is on screen.
  const jump = $('[data-jump]'), card = $('#request')
  if (jump && card && 'IntersectionObserver' in window) {
    let cardSeen = false
    const sync = () => jump.classList.toggle('is-hidden', cardSeen || (tray && !tray.hidden))
    new IntersectionObserver(([en]) => { cardSeen = en.isIntersecting; sync() }).observe(card)
    if (tray) new MutationObserver(sync).observe(tray, { attributes: true, attributeFilter: ['hidden'] })
  }

  // Price bars, slot wells and rating bars fill once, when they scroll into view.
  const io = 'IntersectionObserver' in window && new IntersectionObserver(entries => entries.forEach(en => {
    if (!en.isIntersecting) return
    en.target.classList.add('is-in')
    $$('[data-count]', en.target).forEach(el => {
      const to = parseFloat(el.dataset.count), pre = el.dataset.prefix || ''
      el.dataset.v = 0
      tween(el, to, v => pre + Math.round(v).toLocaleString('en-US'), 900)
    })
    io.unobserve(en.target)
  }), { threshold: .25 })
  $$('.wells, [data-reveal], .market').forEach(el => io ? io.observe(el) : el.classList.add('is-in'))

  // Steppers
  $$('.stepper').forEach(s => {
    const input = $('input', s)
    s.addEventListener('click', e => {
      const b = e.target.closest('[data-step]')
      if (!b) return
      input.value = Math.min(+input.max || 99, Math.max(+input.min || 1, (+input.value || 1) + +b.dataset.step))
      input.dispatchEvent(new Event('change', { bubbles: true }))
    })
  })

  // Request quote: the sheet panes pick the tier, and every change re-prices the commission.
  const form = $('#request-form')
  if (form) {
    const tiers = JSON.parse(form.dataset.tiers), fees = JSON.parse(form.dataset.fees)
    const extra = +form.dataset.extra, licence = +form.dataset.commercial, rushRate = +form.dataset.rush, depositRate = +form.dataset.deposit
    const names = { sketch: 'Sketch', colour: 'Colour study', finished: 'Finished piece' }
    const field = n => form.elements[n]
    // Carry only quote choices through sign-in. Check the current offer and availability again.
    const draftKey = 'gessowren:quote:' + location.pathname
    const choices = ['tier', 'subjects', 'format', 'commercial', 'rush', 'month']
    if ($('#submit-request')) {
      try {
        const draft = JSON.parse(sessionStorage.getItem(draftKey))
        sessionStorage.removeItem(draftKey)
        if (draft && Date.now() - draft.time < 30 * 60 * 1000) {
          for (const input of form.elements) {
            if (!choices.includes(input.name) || input.disabled) continue
            const value = draft[input.name]
            if (input.type === 'number') input.value = Math.min(+input.max, Math.max(1, +value || 1))
            if (input.type === 'checkbox') input.checked = value === input.value
            if (input.type === 'radio' && input.value === value) input.checked = true
          }
        }
      } catch {}
    } else {
      form.addEventListener('click', e => {
        if (!e.target.closest('a[href]')) return
        const data = new FormData(form)
        const draft = { time: Date.now() }
        choices.forEach(name => { draft[name] = data.get(name) })
        try { sessionStorage.setItem(draftKey, JSON.stringify(draft)) } catch {}
      })
    }
    const setRow = (id, v) => { const row = $('#' + id + '-row'); row.hidden = !v; if (v) $('#' + id).textContent = money(v) }
    const run = () => {
      const tier = document.querySelector('[form=request-form][name=tier]:checked')?.value || Object.keys(tiers).pop()
      const t = tiers[tier]
      const subjects = Math.max(1, Math.min(+(field('subjects').max || 1), parseInt(field('subjects').value) || 1))
      const commercial = !!field('commercial')?.checked, rush = !!field('rush')?.checked
      const format = form.querySelector('[name=format]:checked')?.value
      const ex = (subjects - 1) * extra
      const lic = commercial ? licence : 0
      const r = rush ? Math.round((t.price + ex) * rushRate * 100) / 100 : 0
      const fee = fees[format] || 0
      const total = t.price + ex + lic + r + fee
      const days = rush ? Math.max(1, Math.ceil(t.days * (1 - rushRate))) : t.days
      $('#q-tier').textContent = names[tier]
      $('#q-line').textContent = names[tier] + (subjects > 1 ? ', ' + subjects + ' subjects' : '')
      $('#q-base').textContent = money(t.price)
      setRow('q-extra', ex); setRow('q-licence', lic); setRow('q-rush', r)
      $('#q-fee').textContent = fee ? money(fee) : 'Included'
      $('#q-days').textContent = days + ' days of work, ' + t.rev + ' revision' + (t.rev === 1 ? '' : 's')
      tween($('#q-total'), total, money)
      tween($('#q-sum'), total, money)
      $('#q-deposit').textContent = money(Math.round(total * depositRate * 100) / 100)
    }
    document.addEventListener('change', e => { if (e.target.form === form || e.target.getAttribute('form') === 'request-form') run() })
    form.addEventListener('input', e => { if (e.target.name === 'subjects') run() })
    run()
  }

  // Listing form: originals can't be shipped for digital work.
  const listing = $('[data-listing]')
  if (listing) {
    const medium = $('[data-medium]', listing), original = $('[data-original]', listing)
    const sync = () => {
      const digital = medium.value === 'Digital'
      original.hidden = digital
      if (digital) $('input', original).checked = false
    }
    medium.addEventListener('change', sync)
    sync()
  }

  // Attachment fields show the chosen file name.
  $$('.reply .attach input, .upload input').forEach(i => i.addEventListener('change', () => {
    i.closest('label').classList.toggle('has-file', !!i.files.length)
    i.closest('label').title = i.files[0]?.name || 'Attach an image'
  }))

  // Commission income calculator
  const calc = $('#calc')
  if (calc) {
    const s = $('#c-slots'), p = $('#c-price'), c = $('#c-cost')
    const run = () => {
      $('#o-slots').textContent = s.value
      $('#o-price').textContent = money(+p.value)
      $('#o-cost').textContent = money(+c.value)
      const net = Math.max(0, (+p.value - +c.value) * +s.value)
      tween($('#c-net'), Math.round(net), v => '$' + Math.round(v).toLocaleString('en-US'))
      $('#c-detail').textContent = 'a month from ' + s.value + ' commission' + (+s.value === 1 ? '' : 's') + ', ' + money(+p.value * +s.value) + ' before costs'
    }
    calc.addEventListener('input', run)
    run()
  }
})()
