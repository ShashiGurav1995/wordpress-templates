/* Bidwren: shared behaviour for the marketing site, the client quote page and the app shell. */
(() => {
  const $ = (s, r = document) => r.querySelector(s)
  const $$ = (s, r = document) => [...r.querySelectorAll(s)]
  const still = matchMedia('(prefers-reduced-motion: reduce)').matches
  document.documentElement.classList.add('js')

  const money = (n, cents = true) => {
    const whole = Math.abs(n - Math.round(n)) < 0.005
    return (n < 0 ? '-$' : '$') + Math.abs(n).toLocaleString('en-US', { minimumFractionDigits: cents && !whole ? 2 : 0, maximumFractionDigits: cents && !whole ? 2 : 0 })
  }
  const qtyFmt = q => q.toLocaleString('en-US', { maximumFractionDigits: 2 })
  window.bwMoney = money

  // Counts a number up to its target once; used by the hero total and the KPI tiles.
  const tween = (el, to, { prefix = '$', suffix = '', ms = 700, from } = {}) => {
    const start = from ?? (parseFloat((el.dataset.v ?? '0')) || 0)
    el.dataset.v = to
    if (still) { el.textContent = prefix === '$' ? money(to, false) + suffix : prefix + Math.round(to).toLocaleString('en-US') + suffix; return }
    const t0 = performance.now()
    const step = t => {
      const p = Math.min(1, (t - t0) / ms)
      const e = 1 - Math.pow(1 - p, 3)
      const v = start + (to - start) * e
      el.textContent = prefix === '$' ? money(Math.round(v), false) + suffix : prefix + Math.round(v).toLocaleString('en-US') + suffix
      if (p < 1) requestAnimationFrame(step)
    }
    requestAnimationFrame(step)
  }

  /* Header and menu */
  const head = $('[data-head]')
  if (head) {
    const onScroll = () => head.classList.toggle('scrolled', scrollY > 8)
    addEventListener('scroll', onScroll, { passive: true }); onScroll()
  }
  const menuBtn = $('[data-menu]')
  menuBtn?.addEventListener('click', () => {
    const nav = $('#nav')
    const open = nav.classList.toggle('open')
    menuBtn.setAttribute('aria-expanded', open)
  })

  /* Range sliders paint their filled part */
  const paintRange = r => r.style.setProperty('--p', ((r.value - r.min) / (r.max - r.min) * 100) + '%')

  /* Calculator: lines priced per unit measured, shared by the hero pad and the cost guides */
  const buildLines = (lines, size) => lines.map(l => {
    const qty = l.fixed ? l.factor : Math.ceil(size * l.factor * 100) / 100
    return { ...l, qty, amount: Math.round(qty * l.rate * 100) / 100 }
  })
  const renderLines = (tbody, rows, animate) => {
    tbody.innerHTML = ''
    rows.forEach((l, i) => {
      const tr = document.createElement('tr')
      if (animate) { tr.className = 'in'; tr.style.setProperty('--i', i) }
      const cells = [l.label, `${qtyFmt(l.qty)} ${l.unit} at ${money(l.rate)}`, money(l.amount)]
      cells.forEach(c => { const td = document.createElement('td'); td.textContent = c; tr.append(td) })
      tbody.append(tr)
    })
    return rows.reduce((s, l) => s + l.amount, 0)
  }

  $$('[data-calc]').forEach(root => {
    const data = JSON.parse(root.dataset.calc)
    const range = $('[data-calc-size]', root), out = $('[data-calc-out]', root)
    const tbody = $('[data-calc-lines]', root), total = $('[data-calc-total]', root)
    const lines = data.lines.map(l => ({ ...l, factor: l.fixed ? l.qty : l.qty }))
    const update = () => {
      paintRange(range)
      const size = +range.value
      out.textContent = `${size.toLocaleString('en-US')} ${data.unit}`
      tween(total, renderLines(tbody, buildLines(lines, size), false), { ms: 350 })
    }
    total.dataset.v = parseFloat(total.textContent.replace(/[^0-9.]/g, '')) || 0
    range.addEventListener('input', update)
    paintRange(range)
  })

  /* Hero quote pad: pick a job, drag the measurement, send it and watch it get signed */
  const pad = $('[data-demo]')
  if (pad) {
    const jobs = JSON.parse(pad.dataset.demo)
    const sel = $('[data-demo-job]', pad), range = $('[data-demo-size]', pad), out = $('[data-demo-out]', pad)
    const label = $('[data-demo-measure]', pad), tbody = $('[data-demo-lines]', pad), total = $('[data-demo-total]', pad)
    const send = $('[data-demo-send]', pad), status = $('[data-demo-status]', pad), steps = $$('[data-demo-track] li', pad)
    const lineDefs = key => jobs[key].lines.map(l => ({ ...l, factor: l.fixed ? l.qty : l.qty }))
    let timers = []
    const reset = () => {
      timers.forEach(clearTimeout); timers = []
      pad.classList.remove('signed')
      steps.forEach(s => s.classList.remove('on'))
      setStatus('draft', 'Draft')
      send.disabled = false
    }
    const setStatus = (cls, text) => {
      status.className = 'status s-' + cls
      status.textContent = text
      if (!still) { status.classList.remove('pop'); void status.offsetWidth; status.classList.add('pop') }
    }
    const update = (animate = false) => {
      const job = jobs[sel.value], size = +range.value
      paintRange(range)
      out.textContent = `${size.toLocaleString('en-US')} ${job.unit}`
      tween(total, renderLines(tbody, buildLines(lineDefs(sel.value), size), animate), { ms: animate ? 900 : 300 })
    }
    sel.addEventListener('change', () => {
      const job = jobs[sel.value]
      range.min = job.min; range.max = job.max; range.step = job.step; range.value = job.typical
      label.textContent = job.measure; range.setAttribute('aria-label', job.measure)
      reset(); update(true)
    })
    range.addEventListener('input', () => { if (pad.classList.contains('signed') || steps[0].classList.contains('on')) reset(); update() })
    send.addEventListener('click', () => {
      reset()
      send.disabled = true
      const seq = [[0, 'sent', 'Sent'], [1100, 'viewed', 'Viewed'], [2400, 'accepted', 'Accepted']]
      seq.forEach(([at, cls, text], i) => timers.push(setTimeout(() => {
        setStatus(cls, text)
        steps[i].classList.add('on')
        if (cls === 'accepted') pad.classList.add('signed')
      }, still ? 0 : at)))
    })
    // The opening moment: the measurement slides up from zero and the lines tally in.
    paintRange(range)
    if (!still) {
      const target = +range.value, min = +range.min
      total.dataset.v = 0
      const t0 = performance.now()
      const run = t => {
        const p = Math.min(1, (t - t0) / 900), e = 1 - Math.pow(1 - p, 3)
        range.value = Math.round((min + (target - min) * e) / range.step) * range.step
        paintRange(range)
        out.textContent = `${(+range.value).toLocaleString('en-US')} ${jobs[sel.value].unit}`
        if (p < 1) requestAnimationFrame(run)
        else { range.value = target; update(true) }
      }
      tbody.innerHTML = ''
      total.textContent = '$0'
      setTimeout(() => requestAnimationFrame(run), 250)
    }
  }

  /* How it works: the sample quote moves through its stages as you read the steps */
  const stage = $('.mini-quote')
  const stepEls = $$('.steps li')
  if (stage && stepEls.length) {
    $$('.mq-lines li', stage).forEach((li, i) => li.style.setProperty('--i', i))
    const chip = $('.mq-head .status', stage)
    const states = { 1: ['draft', 'Draft'], 2: ['draft', 'Draft'], 3: ['viewed', 'Viewed'], 4: ['accepted', 'Accepted'] }
    const io = new IntersectionObserver(entries => {
      entries.forEach(en => {
        if (!en.isIntersecting) return
        const n = en.target.dataset.step
        stepEls.forEach(s => s.classList.toggle('on', s.dataset.step <= n))
        stage.dataset.stage = n
        chip.className = 'status s-' + states[n][0]; chip.textContent = states[n][1]
      })
    }, { rootMargin: '-45% 0px -45% 0px' })
    stepEls.forEach(s => io.observe(s))
    if (still) { stage.dataset.stage = 4; stepEls.forEach(s => s.classList.add('on')) }
  }

  /* Tabs with a sliding underline */
  $$('[data-tabs]').forEach(root => {
    const tabs = $$('[role=tab]', root), ink = $('.tab-ink', root)
    const place = t => { ink.style.width = t.offsetWidth + 'px'; ink.style.transform = `translateX(${t.offsetLeft}px)` }
    const select = (t, focus) => {
      tabs.forEach(x => {
        const on = x === t
        x.setAttribute('aria-selected', on); x.tabIndex = on ? 0 : -1
        $('#' + x.getAttribute('aria-controls')).hidden = !on
      })
      place(t); if (focus) t.focus()
    }
    tabs.forEach((t, i) => {
      t.addEventListener('click', () => select(t))
      t.addEventListener('keydown', e => {
        const d = { ArrowRight: 1, ArrowLeft: -1 }[e.key]
        if (d) { e.preventDefault(); select(tabs[(i + d + tabs.length) % tabs.length], true) }
      })
    })
    const first = tabs.find(t => t.getAttribute('aria-selected') === 'true')
    requestAnimationFrame(() => place(first))
    addEventListener('resize', () => place(tabs.find(t => t.getAttribute('aria-selected') === 'true')))
  })

  /* Monthly and yearly prices */
  $$('.cycle').forEach(group => {
    const scope = group.closest('section, .billing') || document
    group.addEventListener('click', e => {
      const b = e.target.closest('[data-cycle]'); if (!b) return
      const cycle = b.dataset.cycle
      $$('[data-cycle]', group).forEach(x => x.setAttribute('aria-pressed', x === b))
      $$('.price b[data-month]', scope).forEach(p => {
        const span = $('span', p)
        span.textContent = p.dataset[cycle]
        if (!still) { p.classList.remove('flip'); void p.offsetWidth; p.classList.add('flip') }
      })
      $$('[data-cycle-note]', scope).forEach(n => { n.textContent = cycle === 'year' ? 'billed yearly' : 'billed monthly' })
      $$('[data-cycle-input]', scope).forEach(i => { i.value = cycle })
    })
  })

  /* Numbers count up when they scroll into view */
  const countIO = new IntersectionObserver(entries => entries.forEach(en => {
    if (!en.isIntersecting) return
    en.target.classList.add('in-view')
    $$('[data-count]', en.target).forEach(el => tween(el, +el.dataset.count, { prefix: el.dataset.prefix ?? '', suffix: el.dataset.suffix ?? '', ms: 1100, from: 0 }))
    countIO.unobserve(en.target)
  }), { threshold: .35 })
  $$('[data-count-scope]').forEach(s => countIO.observe(s))

  /* Review filter by trade */
  $$('[data-filter-scope]').forEach(scope => {
    $$('[data-filter]', scope).forEach(b => b.addEventListener('click', () => {
      $$('[data-filter]', scope).forEach(x => x.setAttribute('aria-pressed', x === b))
      $$('[data-trade]', scope).forEach(r => { r.hidden = !!b.dataset.filter && r.dataset.trade !== b.dataset.filter })
    }))
  })

  /* Demo booking: show the times for the chosen day */
  const book = $('[data-demo-book]')
  if (book) {
    const show = () => {
      const day = $('input[name=demo_date]:checked', book)?.value
      $$('.time-group', book).forEach(g => g.classList.toggle('show', g.dataset.day === day))
      $$('input[name=demo_time]', book).forEach(i => { if (i.dataset.for !== day) i.checked = false })
    }
    book.addEventListener('change', e => { if (e.target.name === 'demo_date') show() })
    show()
  }

  /* Small form helpers */
  $$('[data-pass-toggle]').forEach(b => b.addEventListener('click', () => {
    const input = b.parentElement.querySelector('input')
    const on = input.type === 'password'
    input.type = on ? 'text' : 'password'
    b.setAttribute('aria-pressed', on)
  }))
  const sig = $('[data-sig]'), sigOut = $('[data-sig-preview]')
  if (sig && sigOut) { const f = () => { sigOut.textContent = sig.value }; sig.addEventListener('input', f); f() }
  document.addEventListener('submit', e => {
    const msg = e.target.dataset.confirm || e.submitter?.dataset.confirmBtn
    if (msg && !confirm(msg)) e.preventDefault()
  })
  $$('[data-autosubmit] select').forEach(s => s.addEventListener('change', () => s.form.requestSubmit()))

  /* Copy link buttons */
  $$('[data-copy]').forEach(b => b.addEventListener('click', async () => {
    const input = b.parentElement.querySelector('[data-copy-src]')
    try { await navigator.clipboard.writeText(input.value) } catch { input.select(); document.execCommand('copy') }
    const label = $('span', b), old = label.textContent
    b.classList.add('copied'); label.textContent = 'Copied'
    setTimeout(() => { b.classList.remove('copied'); label.textContent = old }, 1800)
  }))

  /* App shell */
  const toast = $('[data-toast]')
  if (toast) {
    const hide = () => { toast.classList.add('out'); setTimeout(() => toast.remove(), 400) }
    $('[data-toast-close]', toast).addEventListener('click', hide)
    setTimeout(hide, 5000)
    const url = new URL(location.href); url.searchParams.delete('done'); history.replaceState(null, '', url)
  }
  const sideBtn = $('[data-side-toggle]'), side = $('[data-side]')
  sideBtn?.addEventListener('click', () => { const o = side.classList.toggle('open'); sideBtn.setAttribute('aria-expanded', o) })
  document.addEventListener('click', e => {
    if (side?.classList.contains('open') && !side.contains(e.target) && !sideBtn.contains(e.target)) { side.classList.remove('open'); sideBtn.setAttribute('aria-expanded', false) }
    $$('details.bell[open], details.more[open]').forEach(d => { if (!d.contains(e.target)) d.open = false })
  })
  document.addEventListener('keydown', e => { if (e.key === 'Escape') $$('details.bell[open], details.more[open]').forEach(d => { d.open = false; $('summary', d).focus() }) })
  const bell = $('[data-bell]')
  if (bell && $('[data-unread]', bell) && !sessionStorage.getItem('bw-rang')) { bell.classList.add('ring'); sessionStorage.setItem('bw-rang', '1') }

  /* Unsaved settings note */
  $$('form[data-dirty]').forEach(f => {
    const bar = $('.save-bar', f), note = $('[data-dirty-note]', f)
    f.addEventListener('input', () => { bar?.classList.add('dirty'); if (note) note.hidden = false }, { once: true })
  })
})()
