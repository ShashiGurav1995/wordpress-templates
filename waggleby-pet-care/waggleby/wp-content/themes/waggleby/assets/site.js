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
  const box=one('.datebox')
  if(box){
    const from=one('[name=start_date]'),until=one('[name=end_date]')
    const label=v=>new Date(v+'T12:00').toLocaleDateString('en-US',{month:'short',day:'numeric'})
    const updateDates=()=>{
      until.min=from.value||from.min
      if(until.value<from.value) until.value=''
      if(!from.value && until.value)from.value=until.value
      box.querySelector('em').textContent=from.value?label(from.value)+(until.value?' – '+label(until.value):''):'Add dates'
    }
    box.onchange=updateDates
    updateDates()
    one('#clear-dates').onclick=()=>{from.value=until.value='';updateDates()}
    one('#apply-dates').onclick=()=>{box.open=false}
    document.addEventListener('click',e=>{if(!box.contains(e.target))box.open=false})
    document.addEventListener('keydown',e=>{if(e.key==='Escape')box.open=false})
    one('#filters').onclick=()=>one('#filter-dialog').showModal()
    const active=one('.categories [aria-current]')
    one('.categories').scrollLeft=Math.max(0,active.offsetLeft-innerWidth/2)
    const location=one('[name=area]')
    location.onfocus=()=>location.select()
  }
  const rail=one('.rail')
  if(rail){
    const move=direction=>rail.scrollBy({left:direction*(rail.children[1].offsetLeft-rail.children[0].offsetLeft),behavior:matchMedia('(prefers-reduced-motion: reduce)').matches?'instant':'smooth'})
    one('#next').onclick=()=>move(1)
    one('#prev').onclick=()=>move(-1)
    const sync=()=>{
      one('#prev').disabled=rail.scrollLeft<2
      one('#next').disabled=rail.scrollWidth-rail.clientWidth-rail.scrollLeft<2
    }
    rail.onscroll=sync
    window.addEventListener('resize',sync)
    sync()
  }
  const key = 'waggleby:'+one('.brand').href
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
  const booking=one('#booking')
  if(booking){
    const {care,pet_type,start_date,end_date,intent}=booking.elements
    const refresh=()=>{
      const enquiry=intent.value==='enquire'
      one('#when').hidden=enquiry
      start_date.disabled=end_date.disabled=enquiry
      const dog=care.querySelector('[data-unit=walk]')
      if(dog){
        dog.disabled=pet_type.value==='Cat'
        if(dog.disabled && dog.selected)care.value=care.querySelector('option:not(:disabled)').value
      }
      const service=care.selectedOptions[0]
      end_date.min=start_date.value||start_date.min
      if(end_date.value<start_date.value)end_date.value=''
      if(!start_date.value && end_date.value)start_date.value=end_date.value
      const days=(end_date.valueAsNumber-start_date.valueAsNumber)/86400000+1||1
      end_date.setCustomValidity(!enquiry && days>31?'Please choose 31 dates or fewer.':'')
      one('#quote').textContent=days+' '+service.dataset.unit+(days>1?'s':'')+' · $'+days*Number(service.dataset.price)
      const send=one('#submit-contact')
      send.value=intent.value
      send.textContent=enquiry?'Send enquiry':'Request booking'
    }
    booking.onchange=refresh
    refresh()
  }
})()
