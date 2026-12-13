(() => {
  const one = s => document.querySelector(s)
  const toggle = one('#toggle')
  if (!toggle) return
  toggle.onclick = () => toggle.setAttribute('aria-expanded', one('#nav').classList.toggle('open'))
  const browse = one('.browse')
  document.addEventListener('click', e => {
    if (!browse.contains(e.target)) browse.open = false
    if (e.target.matches('dialog') || e.target.closest('[data-close]')) e.target.closest('dialog').close()
  })
  document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
      browse.open = false
      one('#nav').classList.remove('open')
      toggle.setAttribute('aria-expanded','false')
    }
  })
  const sort = one('select[name="sort"]')
  if (sort) {
    one('.sort strong').textContent = sort.selectedOptions[0].textContent
    sort.onchange = () => sort.form.requestSubmit()
    one('#filters').onclick = () => one('#filter-dialog').showModal()
    const active=one('.categories [aria-current]')
    one('.categories').scrollLeft = Math.max(0,active.offsetLeft-innerWidth/2)
  }
  const dialog = one('#player')
  const video = one('#player video')
  document.querySelectorAll('[data-play]').forEach(el => el.onclick = () => {
    one('#player b').textContent = el.dataset.title
    video.src = el.dataset.play
    dialog.showModal()
    video.play().catch(()=>{})
  })
  dialog.onclose = () => {
    video.pause()
    video.removeAttribute('src')
    video.load()
  }
  const key = 'cutrove:'+one('.brand').href
  let saved = new Set()
  try { saved = new Set(JSON.parse(localStorage.getItem(key)||'[]')) } catch {}
  const update = () => {
    document.querySelectorAll('[data-save]').forEach(btn => {
      const active = saved.has(btn.dataset.save)
      btn.setAttribute('aria-pressed',active)
      if(one('.saved-list')) btn.closest('article').hidden = !active
    })
    one('.favorites').classList.toggle('has-saved',saved.size>0)
    if(one('.saved-list')) one('.empty').hidden = !!one('.card:not([hidden])')
  }
  document.querySelectorAll('[data-save]').forEach(btn => btn.onclick = () => {
    const id = btn.dataset.save
    if(saved.has(id)) saved.delete(id)
    else saved.add(id)
    try { localStorage.setItem(key,JSON.stringify([...saved])) } catch {}
    update()
  })
  update()
  window.addEventListener('pageshow',e=>{
    if(e.persisted) {
      try { saved = new Set(JSON.parse(localStorage.getItem(key)||'[]')) } catch {}
      update()
    }
  })
  document.querySelectorAll('[name="contact"]').forEach(input=>input.onchange=()=>{
    const book=input.value==='book'
    one('#deadline').hidden=!book
    one('[name="deadline"]').disabled=!book
    one('#submit-contact').value=input.value
    one('#submit-contact').textContent=book?'Request booking':'Send message'
  })
})()
