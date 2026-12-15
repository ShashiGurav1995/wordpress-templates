/* Bidwren app: live quote editor and job template editor. The server recomputes every total on save. */
(() => {
  const $ = (s, r = document) => r.querySelector(s)
  const $$ = (s, r = document) => [...r.querySelectorAll(s)]
  const still = matchMedia('(prefers-reduced-motion: reduce)').matches
  const money = n => window.bwMoney ? window.bwMoney(n) : '$' + n.toFixed(2)

  const ed = $('[data-editor]')
  if (ed) {
    const templates = JSON.parse(ed.dataset.templates || '{}')
    const items = JSON.parse(ed.dataset.items || '{}')
    const body = $('[data-lines] tbody', ed)
    const rowTpl = $('[data-line-tpl]', ed)
    const tplSel = $('[data-tpl]', ed), measure = $('[data-measure]', ed), measureLabel = $('[data-measure-label]', ed)
    const fillBtn = $('[data-fill]', ed), fillNote = $('[data-fill-note]', ed)
    const sums = Object.fromEntries($$('[data-sum]', ed).map(el => [el.dataset.sum, el]))
    const num = el => { const v = parseFloat(el?.value); return isFinite(v) ? v : 0 }

    const field = (tr, f) => $(`[data-f="${f}"]`, tr)
    const addRow = (l, animate = true) => {
      const tr = rowTpl.content.firstElementChild.cloneNode(true)
      field(tr, 'item').value = l.item || 0
      field(tr, 'label').value = l.label || ''
      field(tr, 'qty').value = +(+l.qty || 0).toFixed(2)
      field(tr, 'unit').value = l.unit || 'each'
      field(tr, 'rate').value = +(+l.rate || 0).toFixed(2)
      field(tr, 'kind').value = l.kind || 'labor'
      tr.dataset.cost = l.cost || 0
      if (animate && !still) tr.classList.add('added')
      body.append(tr)
      return tr
    }
    // Lines loaded from the server carry their cost through the price book item.
    $$('tr[data-line]', body).forEach(tr => { tr.dataset.cost = items[field(tr, 'item').value]?.cost || 0 })

    const bump = el => { if (still || !el) return; el.classList.remove('bump'); void el.offsetWidth; el.classList.add('bump') }
    const recalc = () => {
      let sub = 0, cost = 0
      $$('tr[data-line]', body).forEach(tr => {
        const amt = Math.round(num(field(tr, 'qty')) * num(field(tr, 'rate')) * 100) / 100
        $('[data-amount]', tr).textContent = money(amt)
        sub += amt
        cost += num(field(tr, 'qty')) * (+tr.dataset.cost || 0)
      })
      const discount = Math.min(Math.max(0, num($('[data-discount]', ed))), sub)
      const net = sub - discount
      const tax = Math.round(net * num($('[data-tax]', ed))) / 100
      const total = Math.round((net + tax) * 100) / 100
      const deposit = Math.round(total * num($('[data-deposit]', ed))) / 100
      const set = (k, v) => { if (sums[k] && sums[k].textContent !== v) { sums[k].textContent = v; bump(sums[k]) } }
      set('subtotal', money(sub)); set('discount', discount ? '-' + money(discount) : '$0'); set('tax', money(tax))
      set('total', money(total)); set('deposit', money(deposit))
      if (sums.margin) set('margin', net > 0 && cost > 0 ? Math.round((net - cost) / net * 1000) / 10 + '%' : '–')
    }

    const fill = () => {
      const t = templates[tplSel.value]
      if (!t) return
      const size = num(measure)
      if (size <= 0) { measure.focus(); fillNote.textContent = 'Enter the measurement first.'; return }
      const rows = $$('tr[data-line]', body)
      rows.forEach(r => r.remove())
      t.lines.forEach((l, i) => {
        const row = t.rows.find(r => +r.item === +l.item) || {}
        const qty = row.fixed ? +row.factor : Math.ceil(size * +row.factor * 100) / 100
        const tr = addRow({ ...l, qty }, true)
        tr.style.animationDelay = (i * 70) + 'ms'
      })
      fillNote.textContent = `${t.lines.length} lines filled for ${size.toLocaleString('en-US')} ${t.unit}. Edit any of them before sending.`
      recalc()
    }
    tplSel.addEventListener('change', () => {
      const t = templates[tplSel.value]
      measureLabel.textContent = t ? `${t.measure} (${t.unit})` : 'Measurement'
      if (t && !num(measure)) measure.value = t.typical || ''
      fillBtn.disabled = !t
    })
    fillBtn.addEventListener('click', fill)
    measure.addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); fill() } })
    fillBtn.disabled = !templates[tplSel.value]

    $('[data-add-item]', ed).addEventListener('change', e => {
      const it = items[e.target.value]
      if (!it) return
      const tr = addRow({ item: e.target.value, label: it.label, unit: it.unit, rate: it.rate, kind: it.kind, cost: it.cost, qty: 1 })
      e.target.value = ''
      field(tr, 'qty').select()
      recalc()
    })
    $('[data-add-custom]', ed).addEventListener('click', () => { const tr = addRow({ qty: 1 }); field(tr, 'label').focus(); recalc() })
    body.addEventListener('click', e => {
      const b = e.target.closest('[data-remove]'); if (!b) return
      const tr = b.closest('tr')
      if (still) { tr.remove(); recalc(); return }
      tr.classList.add('leaving')
      tr.addEventListener('animationend', () => { tr.remove(); recalc() }, { once: true })
    })
    // A line typed by hand stops being tied to a price book item once its rate changes.
    body.addEventListener('change', e => {
      if (e.target.dataset.f === 'rate' || e.target.dataset.f === 'label') {
        const tr = e.target.closest('tr'), it = items[field(tr, 'item').value]
        if (it && (+field(tr, 'rate').value !== it.rate || field(tr, 'label').value !== it.label)) { field(tr, 'item').value = 0; tr.dataset.cost = 0 }
      }
    })
    ed.addEventListener('input', recalc)
    // Without any lines yet, start from the template so a new quote is one click from done.
    if (!$$('tr[data-line]', body).length && templates[tplSel.value] && num(measure)) fill()
    recalc()
  }

  /* Job template editor: add and remove item rows, keep the "once per job" value in step */
  const te = $('[data-tpl-editor]')
  if (te) {
    const list = $('[data-tpl-lines]', te)
    const sync = row => { $('[data-fixed-val]', row).value = $('[data-fixed]', row).checked ? '1' : '0' }
    list.addEventListener('change', e => { if (e.target.matches('[data-fixed]')) sync(e.target.closest('[data-tpl-line]')) })
    list.addEventListener('click', e => {
      const b = e.target.closest('[data-tpl-remove]'); if (!b) return
      if ($$('[data-tpl-line]', list).length > 1) b.closest('[data-tpl-line]').remove()
      else { const row = b.closest('[data-tpl-line]'); $('select', row).value = ''; }
    })
    $('[data-tpl-add]', te).addEventListener('click', () => {
      const rows = $$('[data-tpl-line]', list)
      const row = rows[rows.length - 1].cloneNode(true)
      $('select', row).value = ''; $('input[type=number]', row).value = 1
      $('[data-fixed]', row).checked = false; sync(row)
      list.append(row); $('select', row).focus()
    })
  }
})()
