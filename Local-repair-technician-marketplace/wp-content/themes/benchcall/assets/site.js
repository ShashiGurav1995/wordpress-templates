(() => {
  const $ = (s, el = document) => el.querySelector(s)
  const $$ = (s, el = document) => [...el.querySelectorAll(s)]
  document.documentElement.classList.add('js')
  const still = matchMedia('(prefers-reduced-motion: reduce)').matches
  const money = n => '$' + (Number.isInteger(n) ? n.toLocaleString('en-US') : n.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }))

  // Counts a number toward its new value so a changed total reads as a change.
  const tween = (el, to, format, ms = 650) => {
    if (!el) return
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

  // Header: compact once the page scrolls
  const header = $('.header')
  const onScroll = () => header?.classList.toggle('scrolled', scrollY > 12)
  addEventListener('scroll', onScroll, { passive: true }); onScroll()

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

  // Hero: the broken device in the headline rotates, the van drives to the pin, the price tag counts up
  const swap = $('[data-words]')
  if (swap && !still) {
    const words = JSON.parse(swap.dataset.words)
    let i = 0, timer
    const next = () => {
      swap.classList.add('out')
      setTimeout(() => {
        i = (i + 1) % words.length
        swap.textContent = words[i]
        swap.classList.remove('out')
      }, 360)
    }
    const run = () => { clearInterval(timer); timer = setInterval(next, 2600) }
    document.addEventListener('visibilitychange', () => document.hidden ? clearInterval(timer) : run())
    run()
  }
  const scene = $('.scene svg')
  if (scene && still && scene.pauseAnimations) { scene.setCurrentTime(4.4); scene.pauseAnimations() }
  const heroPrice = $('#hero-price')
  if (heroPrice && !still) {
    const to = +heroPrice.dataset.to
    heroPrice.textContent = '0'
    setTimeout(() => tween(heroPrice, to, v => Math.round(v), 900), 1200)
  }

  // Filters sheet
  const sheet = $('#filters')
  $('#open-filters')?.addEventListener('click', () => sheet.showModal())
  sheet?.addEventListener('click', e => { if (e.target === sheet || e.target.closest('[data-close]')) sheet.close() })

  // Saved listings live in this browser only
  const key = 'benchcall:saved'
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
    const adding = !saved.has(id)
    adding ? saved.add(id) : saved.delete(id)
    try { localStorage.setItem(key, JSON.stringify([...saved])) } catch {}
    b.classList.remove('pop'); void b.offsetWidth; b.classList.add('pop')
    if (adding && !still) {
      for (let n = 0; n < 8; n++) {
        const s = document.createElement('i')
        s.className = 'burst'
        s.style.setProperty('--a', (n * 45) + 'deg')
        b.append(s)
        setTimeout(() => s.remove(), 650)
      }
    }
    paint()
  })
  addEventListener('pageshow', e => { if (e.persisted) { saved = read(); paint() } })
  paint()

  // Reveal blocks once, as they arrive, and count their figures up
  const counters = root => $$('[data-count]', root).forEach(el => {
    const to = parseFloat(el.dataset.count), pre = el.dataset.prefix || ''
    el.dataset.v = 0
    tween(el, to, v => pre + Math.round(v).toLocaleString('en-US'), 1000)
  })
  const io = 'IntersectionObserver' in window && new IntersectionObserver(entries => entries.forEach(en => {
    if (!en.isIntersecting) return
    en.target.classList.add('is-in')
    counters(en.target)
    io.unobserve(en.target)
  }), { threshold: 0, rootMargin: '0px 0px -40px 0px' })
  $$('[data-reveal], .tech-card, .tech-hero').forEach(el => {
    ;[...el.children].forEach((c, n) => c.style.setProperty('--n', n))
    io ? io.observe(el) : el.classList.add('is-in')
  })
  const cardIo = 'IntersectionObserver' in window && new IntersectionObserver(entries => entries.forEach(en => {
    if (en.isIntersecting) { en.target.classList.add('is-in'); cardIo.unobserve(en.target) }
  }), { threshold: 0 })
  $$('.card').forEach(c => cardIo ? cardIo.observe(c) : c.classList.add('is-in'))

  // Booking card: repair method, open windows, the device tray and the running total
  const form = $('#booking')
  if (form) {
    const { date, window: win, items, intent } = form.elements
    const price = +form.dataset.price, multi = +form.dataset.multi, from = +form.dataset.from, callout = +form.dataset.callout
    const open = JSON.parse(form.dataset.open || '{}'), addressModes = JSON.parse(form.dataset.addressModes || '[]')
    const send = $('#submit-booking'), warn = $('#date-warn'), tray = $('#tray'), icon = $('#tray-icon')
    const fmtDate = d => new Date(d + 'T12:00').toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric' })
    let drawn = 0
    const drawTray = n => {
      if (!tray || !icon) return
      while (tray.children.length > n) tray.lastElementChild.remove()
      for (let k = tray.children.length; k < n; k++) {
        const s = document.createElement('span')
        s.className = 'dev' + (k >= drawn && !still ? ' new' : '')
        s.style.setProperty('--k', k - drawn)
        s.append(icon.content.cloneNode(true))
        tray.append(s)
      }
      $$('.dev', tray).forEach((s, k) => s.classList.toggle('multi', !!multi && n >= from))
      drawn = n
    }
    const modeValue = () => $('input[name="mode"]:checked', form)?.value || ''
    const update = () => {
      const ask = intent?.value === 'enquire'
      const visit = addressModes.includes(modeValue())
      const only = $('#booking-only'), addr = $('#address-field')
      if (only) { only.hidden = ask; $$('input,textarea', only).forEach(f => f.disabled = ask) }
      if (addr) { addr.hidden = ask || !visit; $('textarea', addr).disabled = ask || !visit }
      if (date) date.required = !ask && form.method === 'post'
      $('#fine-book').hidden = ask; $('#fine-ask').hidden = !ask
      // Windows the technician has open on the chosen date
      let msg = ''
      if (date?.value) {
        const free = open[date.value]
        $$('option', win).forEach(o => o.disabled = !ask && !!free && !free.includes(o.value))
        if (!free && !ask) {
          const nextOpen = Object.keys(open).find(d => d > date.value) || Object.keys(open)[0]
          msg = 'The technician isn’t taking bookings then.' + (nextOpen ? ' Next open: ' + fmtDate(nextOpen) + '.' : '')
        } else if (free && !free.includes(win.value) && !ask) {
          win.value = free[0]
        }
      }
      warn.hidden = !msg
      $('span', warn).textContent = msg
      date?.setCustomValidity(msg && !ask ? msg : '')
      const n = +items.value, useMulti = multi && n >= from, each = useMulti ? multi : price
      const fee = visit ? callout : 0, sub = each * n
      drawTray(n)
      $('#q-line').textContent = money(each) + ' × ' + n + ' device' + (n > 1 ? 's' : '')
      $('#q-multi').hidden = !useMulti
      $('#q-callout').hidden = !fee
      tween($('#q-sub'), sub, v => money(Math.round(v)))
      tween($('#q-total'), sub + fee, v => money(Math.round(v)))
      if (send.name) {
        send.value = ask ? 'enquire' : 'book'
        send.textContent = ask ? 'Send question' : send.dataset.book
      }
    }
    form.addEventListener('change', update)
    form.addEventListener('input', e => { if (e.target === date) update() })
    update()
  }

  // Price index: what a repair would cost at the lowest, median and highest listed price
  const est = $('#estimator[data-cats]')
  if (est) {
    const cats = JSON.parse(est.dataset.cats), cat = $('#est-cat'), range = $('#est-items'), visit = $('#est-visit'), rows = $$('.bars li', est)
    const run = () => {
      const c = cats[cat.value], n = +range.value, fee = visit.checked ? c[3] : 0
      $('#est-n').textContent = n
      const totals = [0, 1, 2].map(k => c[k] * n + fee), top = Math.max(...totals)
      rows.forEach((r, k) => {
        $('i', r).style.transform = `scaleX(${(totals[k] / top).toFixed(3)})`
        tween($('b', r), Math.round(totals[k]), v => money(Math.round(v)))
      })
    }
    est.addEventListener('input', run); est.addEventListener('change', run)
    run()
  }

  // Technician earnings estimate
  const calc = $('#calc')
  if (calc) {
    const p = $('#c-price'), j = $('#c-jobs'), co = $('#c-callout'), pa = $('#c-parts')
    const run = () => {
      const price = +p.value, jobs = +j.value, fee = +co.value, parts = +pa.value / 100
      $('#o-price').textContent = '$' + price; $('#o-jobs').textContent = jobs; $('#o-callout').textContent = '$' + fee; $('#o-parts').textContent = pa.value + '%'
      const month = jobs * 4.3, gross = price * month + fee * month / 2, net = gross - price * month * parts
      tween($('#c-net'), Math.round(net), v => money(Math.round(v)), 500)
      $('#c-detail').textContent = money(Math.round(gross)) + ' in jobs and callouts, minus about ' + money(Math.round(price * month * parts)) + ' of parts'
    }
    calc.addEventListener('input', run)
    run()
  }
})()
