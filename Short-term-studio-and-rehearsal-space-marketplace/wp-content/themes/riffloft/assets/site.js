(() => {
  const one = (query, node = document) => node.querySelector(query)
  const all = (query, node = document) => [...node.querySelectorAll(query)]
  const menu = one('#toggle')
  function openMenu(show) {
    menu.setAttribute('aria-expanded', show)
    one('header').classList.toggle('open',show)
  }
  menu.onclick = () => openMenu(menu.getAttribute('aria-expanded') !== 'true')
  document.addEventListener('keydown', e => { if(e.key === 'Escape') openMenu(false) })
  all('[data-open]').forEach(btn => btn.onclick = () => {
    openMenu(false)
    document.getElementById(btn.dataset.open).showModal()
  })
  all('[data-close]').forEach(btn => btn.onclick = () => btn.closest('dialog').close())
  all('dialog').forEach(dialog => dialog.addEventListener('click',e => {
    const box = dialog.getBoundingClientRect()
    if(e.target === dialog && (e.clientX < box.left || e.clientX > box.right || e.clientY < box.top || e.clientY > box.bottom)) dialog.close()
  }))
  const auth = one('#auth')
  function authenticate(mode,role) {
    openMenu(false)
    const login = mode === 'login'
    auth.classList.toggle('login',login)
    one('[name=full_name]',auth).disabled = login
    one('[name=task]',auth).value = login ? 'login' : 'signup'
    one('[name=password]',auth).autocomplete = login ? 'current-password' : 'new-password'
    one('[name=password]',auth).minLength = login ? 1 : 8
    one('#authTitle').textContent = login ? 'Welcome back' : 'Join Riffloft'
    one('.submit',auth).textContent = login ? 'Log in' : 'Sign up'
    one(role === 'host' ? '[value=host]' : '[value=guest]',auth).checked = true
    if(!auth.open) auth.showModal()
  }
  all('[data-auth]').forEach(btn => btn.onclick = () => authenticate(btn.dataset.auth,btn.dataset.role))
  if(auth?.dataset.start) authenticate(auth.dataset.start,auth.dataset.role)

  let saved = []
  const key = 'riffloft:saved:' + one('.logo').pathname
  try { saved = JSON.parse(localStorage.getItem(key) || '[]') } catch {}
  function syncSaved() {
    all('[data-save]').forEach(btn => {
      const on = saved.includes(btn.dataset.save)
      btn.setAttribute('aria-pressed',on)
      if(btn.closest('.saved')) btn.closest('.card').hidden = !on
    })
    if(one('#noSaved')) one('#noSaved').hidden = Boolean(one('.saved article:not([hidden])'))
  }
  all('[data-save]').forEach(btn => btn.onclick = () => {
    const id = btn.dataset.save
    saved = saved.includes(id) ? saved.filter(item => item !== id) : [...saved,id]
    try { localStorage.setItem(key,JSON.stringify(saved)) } catch {}
    syncSaved()
  })
  syncSaved()
  window.addEventListener('pageshow',() => {
    try { saved = JSON.parse(localStorage.getItem(key) || '[]') } catch {}
    syncSaved()
  })
  all('form.confirm').forEach(form => form.onsubmit = () => confirm('Cancel this session?'))
  let current = 0
  const scenes = all('.scene')
  all('[data-move]').forEach(btn => btn.onclick = () => {
    current = (current + Number(btn.dataset.move) + scenes.length) % scenes.length
    scenes.forEach((img,i) => img.classList.toggle('on',current === i))
    all('.credit').forEach((link,i) => link.hidden = i !== current)
  })
  const input = one('#where'), places = one('#places')
  if(input) {
    const suggest = () => {
      places.hidden = false
      all('[data-place]').forEach(item => item.hidden = item.dataset.place !== '' && !item.dataset.place.toLowerCase().includes(input.value.toLowerCase()))
    }
    input.addEventListener('input',suggest)
    input.addEventListener('focus',suggest)
    input.addEventListener('click',suggest)
    input.onkeydown = e => {
      if(e.key === 'Escape') places.hidden = true
      if(e.key === 'ArrowDown') { e.preventDefault(); one('button:not([hidden])',places)?.focus() }
    }
    all('[data-place]').forEach(item => item.onclick = () => {
      input.value = item.dataset.place
      places.hidden = true
    })
    for(const event of ['click','focusin']) document.addEventListener(event,e => {
      if(!e.target.closest('.location')) places.hidden = true
    })
    const day = one('.date input')
    day.onchange = () => one('#dateText').textContent = day.value ? new Date(day.value+'T12:00:00').toLocaleDateString('en-US',{month:'short',day:'numeric',year:'numeric'}) : 'Any date'
    day.onchange()
    day.onclick = () => { try { day.showPicker() } catch {} }
    one('#finder').addEventListener('formdata',event => {
      for(const [name,value] of [...event.formData.entries()]) if(value === '') event.formData.delete(name)
    })
    const active = one('.types .selected')
    if(active) active.parentElement.scrollLeft = Math.max(0,active.offsetLeft-active.parentElement.offsetLeft-10)
  }
  const booking = one('#booking')
  if(booking) {
    const {day,hour,duration} = booking.elements
    const draft = 'riffloft:draft:' + booking.elements.space.value
    const bookButton = one('.submit',booking)
    if(bookButton.dataset.auth) {
      bookButton.addEventListener('click',() => {
        const fields = ['day','hour','duration','guests','message']
        try { sessionStorage.setItem(draft,JSON.stringify(Object.fromEntries(fields.map(key => [key,booking.elements[key].value])))) } catch {}
      })
    } else {
      try {
        const saved = JSON.parse(sessionStorage.getItem(draft) || '{}')
        for(const key of ['day','hour','duration','guests','message']) if(saved[key]) booking.elements[key].value = saved[key]
        sessionStorage.removeItem(draft)
      } catch {}
    }
    function update() {
      const taken = JSON.parse(booking.dataset.busy)
      const n = Number(duration.value)
      for(const option of hour.options) {
        const h = Number(option.value)
        option.disabled = h+n > Number(booking.dataset.closeHour) ||
          (day.value === booking.dataset.today && h <= Number(booking.dataset.now)) ||
          taken.some(([d,a,b]) => d===day.value && h<b && h+n>a)
      }
      if(!hour.selectedOptions.length || hour.selectedOptions[0].disabled) hour.selectedIndex = [...hour.options].findIndex(o => !o.disabled)
      one('#noTimes').hidden = hour.selectedIndex !== -1
      one('.submit',booking).disabled = hour.selectedIndex === -1
      one('#quote').textContent = '$'+(n*Number(booking.dataset.rate))
    }
    booking.addEventListener('change',update)
    update()
  }
})()