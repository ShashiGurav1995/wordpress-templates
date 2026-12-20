/* Tendlark workspace: sidebar, alerts, appointment dialog and drag-to-reschedule calendar. */
(function(){
'use strict';
var d=document;
var cfg=window.TL||{};
function $(s,c){return (c||d).querySelector(s);}
function $$(s,c){return Array.prototype.slice.call((c||d).querySelectorAll(s));}
var SLOT=15;

function toast(msg,err){
    var box=$('#toast-live');if(!box)return;
    var p=d.createElement('p');p.textContent=msg;if(err)p.className='err';
    box.appendChild(p);setTimeout(function(){p.remove();},4200);
}
function post(action,data){
    var body=new FormData();
    body.append('tl_do',action);body.append('tl_nonce',cfg.nonce||'');body.append('tl_ajax','1');
    Object.keys(data||{}).forEach(function(k){body.append(k,data[k]);});
    return fetch(cfg.url||location.href,{method:'POST',body:body,credentials:'same-origin'})
        .then(function(r){return r.json().catch(function(){return {success:false,data:{message:'The server sent an unexpected reply.'}};});})
        .then(function(j){if(!j.success)throw new Error((j.data&&j.data.message)||'That did not work. Please try again.');return j.data;});
}
function pad(n){return (n<10?'0':'')+n;}
function hm(min){return pad(Math.floor(min/60))+':'+pad(min%60);}
function label(min){var h=Math.floor(min/60),m=min%60,ap=h<12?'am':'pm';h=h%12||12;return h+':'+pad(m)+' '+ap;}

/* Sidebar on small screens */
var app=$('.app');
$$('[data-side-open]').forEach(function(b){b.addEventListener('click',function(){app.classList.add('side-open');var c=$('.side-close');if(c)c.focus();});});
$$('[data-side-close]').forEach(function(b){b.addEventListener('click',function(){app.classList.remove('side-open');});});

/* Alerts popover */
var bell=$('[data-bell]'),pop=$('#bell-pop');
if(bell&&pop){
    function setOpen(open){
        pop.hidden=!open;bell.setAttribute('aria-expanded',open);
        if(open){
            var badge=$('em',bell);
            if(badge){
                post('alerts_read',{}).then(function(){badge.remove();bell.classList.remove('has');bell.setAttribute('aria-label','Alerts');},function(){});
            }
        }
    }
    bell.addEventListener('click',function(e){e.stopPropagation();setOpen(pop.hidden);});
    d.addEventListener('click',function(e){if(!pop.hidden&&!pop.contains(e.target))setOpen(false);});
    d.addEventListener('keydown',function(e){if(e.key==='Escape'&&!pop.hidden){setOpen(false);bell.focus();}});
    var readForm=$('[data-ajax-read]',pop);
    if(readForm)readForm.addEventListener('submit',function(e){
        e.preventDefault();
        post('alerts_read',{}).then(function(){$$('.unread',pop).forEach(function(r){r.classList.remove('unread');});readForm.remove();},function(err){toast(err.message,true);});
    });
}

/* Appointment dialog */
var dlg=$('#appt-dialog');
if(dlg){
    var form=$('form',dlg),title=$('#appt-dialog-h'),svc=form.elements.service,staff=form.elements.staff,date=form.elements.appt_date,time=form.elements.appt_time;
    var search=$('[data-pt-search]',form),hidden=form.elements.patient,list=$('#pt-list');
    var staffOpts=$$('option',staff);

    function filterStaff(){
        var opt=svc.options[svc.selectedIndex];if(!opt)return;
        var ok=(opt.getAttribute('data-staff')||'').split(',').filter(Boolean);
        var firstOk=null;
        staffOpts.forEach(function(o){
            var allowed=!ok.length||ok.indexOf(o.value)>-1;
            o.disabled=!allowed;o.hidden=!allowed;
            if(allowed&&!firstOk)firstOk=o;
        });
        var cur=staff.options[staff.selectedIndex];
        if((!cur||cur.disabled)&&firstOk)staff.value=firstOk.value;
    }
    svc.addEventListener('change',filterStaff);

    function ptMode(m){
        $$('input[name="pt_mode"]',form).forEach(function(r){r.checked=r.value===m;});
        $$('[data-pt]',form).forEach(function(b){b.hidden=b.getAttribute('data-pt')!==m;});
        if(form.elements.pt_name)form.elements.pt_name.required=m==='new';
        if(search)search.required=m==='existing';
    }
    $$('input[name="pt_mode"]',form).forEach(function(r){r.addEventListener('change',function(){ptMode(r.value);});});

    if(search){
        search.addEventListener('input',function(){
            hidden.value='';
            $$('option',list).some(function(o){if(o.value===search.value){hidden.value=o.getAttribute('data-id');return true;}return false;});
            search.setCustomValidity('');
        });
    }
    form.addEventListener('submit',function(e){
        var mode=(form.querySelector('input[name="pt_mode"]:checked')||{}).value;
        if(mode==='existing'&&search&&!hidden.value){
            e.preventDefault();
            search.setCustomValidity('Pick a patient from the list, or choose New patient.');
            search.reportValidity();
        }
    });

    function openDialog(o){
        o=o||{};
        form.reset();
        form.elements.appt.value=o.appt||0;
        title.textContent=o.appt?'Edit appointment':'New appointment';
        if(o.service)svc.value=o.service;
        filterStaff();
        if(o.staff&&!$('option[value="'+o.staff+'"]',staff).disabled)staff.value=o.staff;
        if(o.date)date.value=o.date;
        if(o.time&&$('option[value="'+o.time+'"]',time))time.value=o.time;
        ptMode('existing');
        if(search){search.value=o.patient_label||'';hidden.value=o.patient||'';search.setCustomValidity('');}
        if(form.elements.note)form.elements.note.value=o.note||'';
        if(typeof dlg.showModal==='function')dlg.showModal();else dlg.setAttribute('open','');
        setTimeout(function(){(o.patient?svc:(search||svc)).focus();},60);
    }
    function closeDialog(){if(dlg.close)dlg.close();else dlg.removeAttribute('open');}
    $$('[data-close]',dlg).forEach(function(b){b.addEventListener('click',closeDialog);});
    dlg.addEventListener('click',function(e){if(e.target===dlg)closeDialog();});

    d.addEventListener('click',function(e){
        var n=e.target.closest('[data-new-appt]');
        if(n){e.preventDefault();openDialog({patient:n.getAttribute('data-patient'),patient_label:n.getAttribute('data-patient-label')});return;}
        var ed=e.target.closest('[data-edit-appt]');
        if(ed){e.preventDefault();try{openDialog(JSON.parse(ed.getAttribute('data-edit-appt')));}catch(err){openDialog();}}
    });
    filterStaff();
    window.tlOpenAppt=openDialog;
}

/* Drawer: scrim and Escape close it */
var drawer=$('.drawer');
if(drawer){
    var closeLink=$('.drawer-head a',drawer);
    var shut=function(){if(closeLink)location.href=closeLink.href;};
    var scrim=$('.drawer-scrim');if(scrim)scrim.addEventListener('click',shut);
    d.addEventListener('keydown',function(e){if(e.key==='Escape'&&!(dlg&&dlg.open))shut();});
}

/* Calendar: click empty time to book, drag to reschedule */
var cal=$('.calendar');
if(cal){
    var from=parseInt(cal.getAttribute('data-from'),10)||480;
    var canMove=cal.getAttribute('data-can-move')==='1';
    var slotPx=function(){var s=parseFloat(getComputedStyle(cal).getPropertyValue('--slot'));return s||18;};
    var cols=$$('.day-col',cal);
    function minuteAt(col,clientY){
        var r=col.getBoundingClientRect();
        return from+Math.max(0,Math.floor((clientY-r.top)/slotPx()))*SLOT;
    }
    function colAt(x,y){
        var hit=null;
        cols.forEach(function(c){var r=c.getBoundingClientRect();if(x>=r.left&&x<r.right&&y>=r.top-40&&y<r.bottom+40)hit=c;});
        return hit;
    }

    if(canMove&&dlg){
        cols.forEach(function(col){
            var hover=d.createElement('span');hover.className='hover-slot';hover.setAttribute('aria-hidden','true');col.appendChild(hover);
            col.addEventListener('pointermove',function(e){
                if(e.target.closest('.appt')){hover.style.opacity='0';return;}
                hover.style.opacity='';
                var m=minuteAt(col,e.clientY);
                hover.style.top=((m-from)/SLOT*slotPx())+'px';
                hover.textContent='+ '+label(m);
            });
            col.addEventListener('click',function(e){
                if(e.target.closest('.appt')||dragged)return;
                var m=minuteAt(col,e.clientY);
                window.tlOpenAppt({staff:col.getAttribute('data-staff'),date:col.getAttribute('data-date'),time:hm(m)});
            });
        });
    }

    var drag=null,dragged=false;
    $$('.appt[data-move]',cal).forEach(function(el){
        el.addEventListener('pointerdown',function(e){
            if(e.button!==0)return;
            var r=el.getBoundingClientRect();
            drag={el:el,startX:e.clientX,startY:e.clientY,offY:e.clientY-r.top,len:parseInt(el.getAttribute('data-len'),10),origCol:el.parentNode,active:false,ghost:null,col:null,min:null};
            dragged=false;
        });
    });
    d.addEventListener('pointermove',function(e){
        if(!drag)return;
        if(!drag.active){
            if(Math.abs(e.clientX-drag.startX)+Math.abs(e.clientY-drag.startY)<6)return;
            drag.active=true;dragged=true;
            drag.el.classList.add('dragging');
            drag.ghost=d.createElement('span');drag.ghost.className='drop-ghost';
            drag.ghost.style.height=(drag.len/SLOT*slotPx()-2)+'px';
        }
        e.preventDefault();
        var col=colAt(e.clientX,e.clientY)||drag.col||drag.origCol;
        var top=e.clientY-drag.offY,cr=col.getBoundingClientRect();
        var q=Math.round((top-cr.top)/slotPx());
        var maxQ=Math.round(cr.height/slotPx())-drag.len/SLOT;
        q=Math.max(0,Math.min(maxQ,q));
        drag.min=from+q*SLOT;drag.col=col;
        if(drag.ghost.parentNode!==col)col.appendChild(drag.ghost);
        drag.ghost.style.top=(q*slotPx()+1)+'px';
        drag.ghost.textContent=label(drag.min)+(col!==drag.origCol?' · '+(col.getAttribute('data-staff-name')||''):'');
        drag.el.style.transform='translate('+(e.clientX-drag.startX)+'px,'+(e.clientY-drag.startY)+'px)';
    });
    function endDrag(e){
        if(!drag)return;
        var g=drag;drag=null;
        if(!g.active)return;
        e&&e.preventDefault();
        if(g.ghost)g.ghost.remove();
        g.el.classList.remove('dragging');
        var same=g.col===g.origCol&&g.min===parseInt(g.el.getAttribute('data-min'),10);
        if(same||g.min===null){g.el.style.transform='';setTimeout(function(){dragged=false;},0);return;}
        // Put the block where it was dropped while the server checks the time.
        g.el.style.transform='';
        g.col.appendChild(g.el);
        g.el.style.setProperty('--top',(g.min-from)/SLOT);
        g.el.classList.add('saving');
        post('appt_move',{appt:g.el.getAttribute('data-appt'),staff:g.col.getAttribute('data-staff'),appt_date:g.col.getAttribute('data-date'),minutes:g.min})
            .then(function(res){
                g.el.classList.remove('saving');g.el.setAttribute('data-min',g.min);
                toast(res.message||'Appointment moved.');
                setTimeout(function(){location.reload();},900);
            },function(err){
                g.el.classList.remove('saving');
                g.origCol.appendChild(g.el);
                g.el.style.setProperty('--top',(parseInt(g.el.getAttribute('data-min'),10)-from)/SLOT);
                toast(err.message,true);
            });
        setTimeout(function(){dragged=false;},0);
    }
    d.addEventListener('pointerup',endDrag);
    d.addEventListener('pointercancel',function(){if(drag&&drag.active){drag.el.classList.remove('dragging');drag.el.style.transform='';if(drag.ghost)drag.ghost.remove();}drag=null;dragged=false;});
    cal.addEventListener('dragstart',function(e){if(e.target.closest&&e.target.closest('.appt'))e.preventDefault();});
    // A drag must not also follow the appointment's link.
    cal.addEventListener('click',function(e){if(dragged&&e.target.closest('.appt')){e.preventDefault();e.stopPropagation();}},true);
    // Keep the current time in view.
    var now=$('.now',cal);
    if(now&&cal.scrollHeight>cal.clientHeight)cal.scrollTop=Math.max(0,now.offsetTop-cal.clientHeight/3);
}

/* Working hours: switching a day off greys out its times */
$$('[data-day-toggle]').forEach(function(t){
    t.addEventListener('change',function(){var row=t.closest('.hours-row');if(row){row.classList.toggle('off',!t.checked);$$('input[type=time]',row).forEach(function(i){i.disabled=!t.checked;});}});
});

/* Invite: practitioners take appointments by default */
var roleSel=$('[data-role-select]'),bookable=$('[data-bookable]');
if(roleSel&&bookable){
    var sync=function(){bookable.checked=roleSel.value==='practitioner'||(roleSel.value==='owner'&&bookable.checked);};
    roleSel.addEventListener('change',sync);sync();
}

/* Fade flash notices after a while */
$$('.notice.ok').forEach(function(n){setTimeout(function(){n.style.transition='opacity .6s';n.style.opacity='.0';setTimeout(function(){n.remove();},650);},7000);});
})();
