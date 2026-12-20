/* Interactive product sample. All figures are illustrative and local to this page. */
(() => {
  'use strict';
  const frame = document.querySelector('#preview');
  const find = selector => frame.querySelector(selector);
  const stats = [...frame.querySelectorAll('.stat')];
  const period = find('.period select');
  const list = find('.demo-list');
  const overview = find('.overview');
  const plot = find('.plot');
  const money = n => '$' + Math.round(n).toLocaleString('en-US');
  const reduce = matchMedia('(prefers-reduced-motion: reduce)');
  const sky = document.querySelector('.sky');
  const stars = sky.querySelector('.stars');
  for (let i = 0; i < 66; i++) {
    const star = document.createElement('i');
    const size = Math.random() * 1.55 + .55;
    Object.assign(star.style, {
      top: Math.random() * 96 + '%', left: Math.random() * 100 + '%',
      width: size + 'px', height: size + 'px', animationDelay: -Math.random() * 8 + 's'
    });
    stars.append(star);
  }
  let queued = false;
  function parallax() {
    queued = false;
    const distance = reduce.matches ? 0 : Math.min(850, scrollY);
    sky.style.setProperty('--rise', distance * .18 + 'px');
    sky.style.setProperty('--stars', distance * .43 + 'px');
  }
  window.addEventListener('scroll', () => {
    if (!queued) requestAnimationFrame(parallax);
    queued = true;
  }, {passive:true});
  reduce.addEventListener('change', parallax);
  parallax();

  const panels = {
    Subscriptions: [
      ['Customer','Plan','Status'],
      ['Fernhill Studio','Pro','Active'],['Orchard & Vale','Team','Past due'],['Tandem Bikes','Team','Trialing'],['Kestrel Robotics','Team','Active'],['Saltmarsh Media','Starter','Paused']
    ],
    Customers: [
      ['Customer','Contact','Active plans'],
      ['Fernhill Studio','Mila Hart',1],['Orchard & Vale','Jules Davis',0],['Tandem Bikes','Theo Ellis',0],['Kestrel Robotics','Alex Woods',2],['Saltmarsh Media','Robin Kelly',0]
    ],
    Invoices: [
      ['Invoice','Amount','Status'],
      ['INV-1185','$359.10','Paid'],['INV-1184','$60.00','Failed'],['INV-1183','$4,800.00','Paid'],['INV-1182','$180.00','Paid'],['INV-1181','$48.00','Open']
    ],
    Plans: [
      ['Plan','Monthly rate','Subscriptions'],
      ['Starter','$19',674],['Pro','$49',385],['Team','$12 per seat',225]
    ],
    Automations: [
      ['Trigger','Action','Schedule'],
      ['Payment failed','Retry payment','Days 3, 5 and 7'],['Trial ending','Notify team','3 days before'],['Annual renewal','Send reminder','7 days before']
    ],
    Alerts: [
      ['Customer','Event','Next step'],
      ['Orchard & Vale','Payment failed','Retry in 3 days'],['Tandem Bikes','Trial ending','Confirm seats'],['Kestrel Robotics','Annual renewal','Review invoice']
    ]
  };
  function showPanel(name) {
    frame.querySelectorAll('nav button').forEach(button => {
      button.setAttribute('aria-pressed', button.dataset.panel === name);
    });
    find('h2').textContent = name;
    const main = name === 'Overview';
    overview.hidden = !main;
    period.parentElement.hidden = !main;
    list.hidden = main;
    if (main) return;
    if (name === 'Alerts') find('.demo-bell').classList.add('read');
    const table = document.createElement('table');
    panels[name].forEach((row, index) => {
      const tr = table.insertRow();
      row.forEach(value => {
        const cell = document.createElement(index ? 'td' : 'th');
        cell.textContent = value;
        tr.append(cell);
      });
    });
    const heading = document.createElement('h3');
    heading.textContent = 'Sample ' + name.toLowerCase();
    list.replaceChildren(heading, table);
  }
  frame.querySelectorAll('[data-panel]').forEach(button => {
    button.addEventListener('click', () => showPanel(button.dataset.panel));
  });
  document.querySelector('[data-tour]').addEventListener('click', () => {
    showPanel('Overview');
    frame.querySelector('nav').scrollLeft = 0;
    draw();
  });

  const trends = [
    [35,33,29,31,28,24,22,24,20,13,11,15,17,15,12,6,8,4,3],
    [34,33,30,26,28,30,24,20,16,18,17,21,17,10,11,6,9,6,4],
    [36,34,31,32,29,23,20,23,21,15,14,11,13,14,8,5,9,6,3],
    [5,7,13,12,10,13,15,22,24,22,18,21,29,25,27,32,30,35,33]
  ];
  const ranges = {
    7:{changes:[2.9,1.7,1.3,0.1],base:46851},
    30:{changes:[12.8,8.2,5.6,0.4],base:42739},
    90:{changes:[48.6,32.1,23.6,0.9],base:32443}
  };
  // Cubic segments keep the drawn line within neighboring sample values.
  function curve(root, ys, w, h) {
    const step = w / (ys.length - 1);
    let d = 'M0 ' + ys[0];
    ys.slice(1).forEach((y,i) => {
      const x = step * i;
      d += ' C' + [x+step*.42,ys[i],x+step*.58,y,x+step,y].join(' ');
    });
    const line = root.querySelector('.trend');
    line.setAttribute('d',d);
    root.querySelector('.shade').setAttribute('d',d+' V'+h+' H0 Z');
    line.getAnimations().forEach(animation => {animation.cancel(); animation.play();});
  }
  let values = [], dates = [];
  function draw() {
    const days = +period.value;
    const range = ranges[days];
    stats.forEach((stat,i) => {
      stat.querySelector('small span').textContent = range.changes[i]+'%';
      const points = trends[i].map((v,j) => v + (days === 30 ? 0 : Math.sin(days*j)*3));
      curve(stat,points,180,42);
    });
    const end = new Date();
    dates = Array.from({length:days+1},(_,i)=>{
      const date = new Date(end);
      date.setDate(date.getDate() + i - days);
      return date.toLocaleDateString('en-US',{month:'short',day:'numeric'});
    });
    values = dates.map((_,i)=>{
      const t = i/days;
      return range.base + (48210-range.base)*t + Math.sin(t*Math.PI)*
        (Math.sin(t*19)+Math.sin(t*48)*.7+Math.sin(i*7.9)*.5)*Math.min(1700,days*45);
    });
    const floor = days===7 ? 44000 : days===30 ? 35000 : 20000;
    const scale = 50000 - floor;
    plot.querySelectorAll('.axis span').forEach((s,i)=>s.textContent='$'+(50-i*scale/3000)+'k');
    curve(plot,values.map(v=>(50000-v)*180/scale),600,180);
    plot.querySelector('.dates').replaceChildren(...[0,.25,.5,.75,1].map(f=>{
      const span = document.createElement('span');
      span.textContent = dates[Math.round(f*days)];
      return span;
    }));
    plot.querySelector('svg').setAttribute('aria-label','MRR over '+days+' days, from '+money(range.base)+' to $48,210');
  }
  const tip = plot.querySelector('output');
  plot.addEventListener('pointermove',e=>{
    const box = plot.getBoundingClientRect();
    const t = Math.max(0,Math.min(1,(e.clientX-box.left)/box.width));
    const index = Math.round(t*(values.length-1));
    tip.textContent = dates[index]+' · '+money(values[index]);
    tip.hidden = false;
    tip.style.left = Math.max(48,Math.min(box.width-60,t*box.width))+'px';
    tip.style.top = Math.max(28,e.clientY-box.top)+'px';
  });
  plot.addEventListener('pointerleave',()=>tip.hidden=true);
  period.addEventListener('change',draw);
  draw();
})();
