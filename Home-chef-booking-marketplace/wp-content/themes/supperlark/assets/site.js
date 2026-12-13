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

  // Hero: the occasion in the headline rotates, and the price tag counts up once the cloche lifts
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
      }, 380)
    }
    const run = () => { clearInterval(timer); timer = setInterval(next, 2800) }
    document.addEventListener('visibilitychange', () => document.hidden ? clearInterval(timer) : run())
    run()
  }
  const heroPrice = $('#hero-price')
  if (heroPrice && !still) {
    const to = +heroPrice.dataset.to
    heroPrice.textContent = '0'
    setTimeout(() => tween(heroPrice, to, v => Math.round(v), 900), 2900)
  }

  // Filters sheet
  const sheet = $('#filters')
  $('#open-filters')?.addEventListener('click', () => sheet.showModal())
  sheet?.addEventListener('click', e => { if (e.target === sheet || e.target.closest('[data-close]')) sheet.close() })

  // Saved menus live in this browser only
  const key = 'supperlark:saved'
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
      for (let n = 0; n < 6; n++) {
        const s = document.createElement('i')
        s.className = 'burst'
        s.style.setProperty('--a', (n * 60) + 'deg')
        b.append(s)
        setTimeout(() => s.remove(), 600)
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
  }), { threshold: .2, rootMargin: '0px 0px -40px 0px' })
  $$('[data-reveal]').forEach(el => {
    ;[...el.children].forEach((c, n) => c.style.setProperty('--n', n))
    io ? io.observe(el) : el.classList.add('is-in')
  })
  const cardIo = 'IntersectionObserver' in window && new IntersectionObserver(entries => entries.forEach(en => {
    if (en.isIntersecting) { en.target.classList.add('is-in'); cardIo.unobserve(en.target) }
  }), { threshold: .1 })
  $$('.card').forEach(c => cardIo ? cardIo.observe(c) : c.classList.add('is-in'))

  // Booking card: open dates, the table setting and the running total
  const form = $('#booking')
  if (form) {
    const { date, service, guests, intent } = form.elements
    const price = +form.dataset.price, group = +form.dataset.group, min = +form.dataset.min, from = +form.dataset.from
    const open = JSON.parse(form.dataset.open || '{}')
    const send = $('#submit-booking'), warn = $('#date-warn'), seats = $('#seats')
    const fmtDate = d => new Date(d + 'T12:00').toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric' })
    let drawn = 0
    const drawSeats = (n, billed) => {
      const total = Math.max(n, billed), r = total > 14 ? 6 : total > 8 ? 8 : 10
      seats.innerHTML = ''
      for (let k = 0; k < total; k++) {
        const a = (-90 + k * 360 / total) * Math.PI / 180
        const x = 110 + Math.cos(a) * 86, y = 75 + Math.sin(a) * 58
        const c = document.createElementNS('http://www.w3.org/2000/svg', 'circle')
        c.setAttribute('cx', x.toFixed(1)); c.setAttribute('cy', y.toFixed(1)); c.setAttribute('r', r)
        c.setAttribute('class', 'seat' + (k >= n ? ' ghost' : '') + (k >= drawn && k < n && !still ? ' new' : ''))
        c.style.setProperty('--k', Math.max(0, k - drawn))
        seats.append(c)
      }
      drawn = n
    }
    const update = () => {
      const ask = intent?.value === 'enquire'
      const only = $('#booking-only')
      if (only) { only.hidden = ask; $$('input,textarea', only).forEach(f => f.disabled = ask) }
      if (date) date.required = !ask && form.method === 'post'
      $('#fine-book').hidden = ask; $('#fine-ask').hidden = !ask
      // Meals the chef has open on the chosen date
      let msg = ''
      if (date?.value) {
        const free = open[date.value]
        $$('option', service).forEach(o => o.disabled = !ask && !!free && !free.includes(o.value))
        if (!free && !ask) {
          const nextOpen = Object.keys(open).find(d => d > date.value) || Object.keys(open)[0]
          msg = 'The chef isn’t taking bookings that day.' + (nextOpen ? ' Next open: ' + fmtDate(nextOpen) + '.' : '')
        } else if (free && !free.includes(service.value) && !ask) {
          service.value = free[0]
        }
      }
      warn.hidden = !msg
      $('span', warn).textContent = msg
      date?.setCustomValidity(msg && !ask ? msg : '')
      const n = +guests.value, billed = Math.max(n, min)
      const useGroup = group && billed >= from, each = useGroup ? group : price
      drawSeats(n, billed)
      $('#q-line').textContent = money(each) + ' × ' + billed + ' guest' + (billed > 1 ? 's' : '')
      $('#q-group').hidden = !useGroup
      $('#q-min').hidden = billed === n
      tween($('#q-sub'), each * billed, v => money(Math.round(v)))
      tween($('#q-total'), each * billed, v => money(Math.round(v)))
      if (send.name) {
        send.value = ask ? 'enquire' : 'book'
        send.textContent = ask ? 'Send question' : send.dataset.book
      }
    }
    form.addEventListener('change', update)
    form.addEventListener('input', e => { if (e.target === date) update() })
    update()
  }

  // Price guide: bars grow to each format's total for the chosen group size
  const est = $('#estimator')
  if (est && $('#est-guests')) {
    const range = $('#est-guests'), rows = $$('.bars li', est)
    const run = () => {
      const g = +range.value
      $('#est-n').textContent = g
      const max = Math.max(...rows.map(r => +r.dataset.each)) * g
      rows.forEach(r => {
        const t = +r.dataset.each * g
        $('i', r).style.transform = `scaleX(${(t / max).toFixed(3)})`
        tween($('b', r), Math.round(t), v => money(Math.round(v)))
      })
    }
    range.addEventListener('input', run)
    run()
  }

  // Chef earnings estimate
  const calc = $('#calc')
  if (calc) {
    const p = $('#c-price'), g = $('#c-guests'), ev = $('#c-events'), f = $('#c-food')
    const run = () => {
      const price = +p.value, guests = +g.value, events = +ev.value, food = +f.value / 100
      $('#o-price').textContent = '$' + price; $('#o-guests').textContent = guests; $('#o-events').textContent = events; $('#o-food').textContent = f.value + '%'
      const gross = price * guests * events, net = gross * (1 - food)
      tween($('#c-net'), Math.round(net), v => money(Math.round(v)), 500)
      $('#c-detail').textContent = money(Math.round(gross)) + ' in bookings, minus about ' + money(Math.round(gross * food)) + ' of groceries'
    }
    calc.addEventListener('input', run)
    run()
  }
})()
