/* Nodquill app: shell, order form, rules tester, approvals. Shared helpers come from site.js (window.NQ). */
(function(){
'use strict';
if(!window.NQ)return;
var $=NQ.$,$$=NQ.$$,esc=NQ.esc,num=NQ.num,money=NQ.money,money2=NQ.money2;

/* Side menu on small screens */
var side=$('[data-side]'),opener=$('[data-side-open]');
if(side&&opener){
    var setSide=function(open){
        side.classList.toggle('open',open);
        opener.setAttribute('aria-expanded',open?'true':'false');
        if(open){var a=$('a',side);if(a)a.focus();}else opener.focus();
    };
    opener.addEventListener('click',function(){setSide(true);});
    $$('[data-side-close]').forEach(function(b){b.addEventListener('click',function(){setSide(false);});});
    document.addEventListener('keydown',function(e){if(e.key==='Escape'&&side.classList.contains('open'))setSide(false);});
}

/* Toast: close it, and drop ?done= so a reload doesn't show it again */
var toast=$('[data-toast]');
if(toast){
    var hide=function(){toast.classList.add('out');setTimeout(function(){toast.remove();},320);};
    var c=$('[data-toast-close]',toast);if(c)c.addEventListener('click',hide);
    setTimeout(hide,7000);
    try{var u=new URL(location.href);if(u.searchParams.has('done')){u.searchParams.delete('done');history.replaceState(null,'',u);}}catch(e){}
}

/* Press / to search */
var search=$('.top-search input');
if(search)document.addEventListener('keydown',function(e){
    if(e.key!=='/'||e.ctrlKey||e.metaKey||e.altKey)return;
    var t=e.target.tagName;
    if(t==='INPUT'||t==='TEXTAREA'||t==='SELECT'||e.target.isContentEditable)return;
    e.preventDefault();search.focus();
});

/* Clickable table rows; the link in the row stays the keyboard route */
document.addEventListener('click',function(e){
    var tr=e.target.closest('tr[data-href]');
    if(!tr||e.target.closest('a,button,input,select,label'))return;
    if(e.ctrlKey||e.metaKey)window.open(tr.getAttribute('data-href'));else location.href=tr.getAttribute('data-href');
});

/* Filters and selects that save on change */
document.addEventListener('change',function(e){
    var el=e.target.closest('[data-autosubmit]');
    if(!el||!el.form)return;
    if(el.form.requestSubmit)el.form.requestSubmit();else el.form.submit();
});

/* Receive: fill the ordered quantity */
document.addEventListener('click',function(e){
    var b=e.target.closest('[data-fill]');
    if(!b)return;
    var i=b.parentNode.querySelector('input');
    if(i){i.value=b.getAttribute('data-fill');i.dispatchEvent(new Event('input',{bubbles:true}));}
});

/* Rows that can be added and removed: order lines and departments */
$$('[data-lines]').forEach(function(body){
    var form=body.closest('form');
    var add=$('[data-add-line]',form);
    var blank=body.querySelector('tr').cloneNode(true);
    $$('input',blank).forEach(function(i){i.value=i.hasAttribute('data-q')?'1':'';});
    $$('select',blank).forEach(function(s){s.selectedIndex=0;});
    var update=function(){var rows=$$('tr',body);rows.forEach(function(r){var b=$('[data-remove]',r);if(b)b.disabled=rows.length<2;});};
    if(add)add.addEventListener('click',function(){
        var r=blank.cloneNode(true);r.classList.add('in');
        body.appendChild(r);update();
        var f=$('input:not([type=hidden])',r);if(f)f.focus();
        form.dispatchEvent(new Event('input'));
    });
    body.addEventListener('click',function(e){
        var b=e.target.closest('[data-remove]');
        if(!b||$$('tr',body).length<2)return;
        var r=b.closest('tr');
        var gone=function(){r.remove();update();form.dispatchEvent(new Event('input'));};
        if(NQ.still)gone();else{r.classList.add('out');setTimeout(gone,240);}
    });
    update();
});

/* Approval route, worked out in the browser from the workspace rules */
var routeFor=function(route,heads,total,dept,me){
    return route.filter(function(r){return total>=r.min&&(!r.dept||r.dept===dept);}).map(function(r){
        var who=r.label;
        if(r.who==='dept_head'){
            var h=heads[dept]||'';
            who=!h?'An owner, as '+dept+' has no head':h===me?'An owner, as you head '+dept:h+', '+dept+' head';
        }
        return {name:r.name,who:who};
    });
};
var drawRoute=function(ol,steps,emptyText){
    ol.innerHTML='';
    if(!steps.length){ol.innerHTML='<li class="r-ok r-in" style="--i:0"><span class="r-dot"></span><div><b>'+esc(emptyText)+'</b></div></li>';return;}
    steps.forEach(function(s,i){
        ol.insertAdjacentHTML('beforeend','<li class="r-wait r-in" style="--i:'+i+'"><span class="r-dot"></span><div><b>'+esc(s.name)+'</b><small>'+esc(s.who)+'</small></div></li>');
    });
};
var lowest=function(route){return route.length?Math.min.apply(null,route.map(function(r){return r.min;})):0;};

/* Rules page tester */
var tester=$('[data-route-test]');
if(tester){
    var tr=JSON.parse(tester.getAttribute('data-route')||'[]'),th=JSON.parse(tester.getAttribute('data-heads')||'{}');
    var ta=$('[data-t-amount]',tester),td=$('[data-t-dept]',tester),to=$('[data-t-route]',tester),tk='';
    var test=function(){
        var steps=routeFor(tr,th,num(ta.value),td.value,'');
        var k=JSON.stringify(steps);if(k===tk)return;tk=k;
        drawRoute(to,steps,tr.length?'Approved automatically':'No steps are on, so orders approve themselves');
    };
    ta.addEventListener('input',test);td.addEventListener('change',test);test();
}

/* Order form: line amounts, totals, route and budget */
var po=$('[data-po-form]');
if(po){
    var route=JSON.parse(po.getAttribute('data-route')||'[]'),heads=JSON.parse(po.getAttribute('data-heads')||'{}'),budgets=JSON.parse(po.getAttribute('data-budgets')||'{}'),me=po.getAttribute('data-me')||'';
    var deptEl=$('[data-dept]',po),out=$('[data-route-out]',po),note=$('[data-route-note]',po),bud=$('[data-bud]',po);
    var lastRoute='',lastTotal=null;
    var calc=function(){
        var sub=0;
        $$('[data-lines] tr',po).forEach(function(r){
            var a=num($('[data-q]',r).value)*num($('[data-p]',r).value);
            sub+=a;$('[data-amt]',r).textContent=money2(a);
        });
        sub=Math.round(sub*100)/100;
        var total=Math.round((sub+sub*num($('[data-tax]',po).value)/100+num($('[data-ship]',po).value))*100)/100;
        $('[data-subtotal]',po).textContent=money2(sub);
        var tEl=$('[data-total]',po);
        tEl.textContent=money2(total);
        if(lastTotal!==null&&lastTotal!==total&&!NQ.still){tEl.classList.remove('tick');void tEl.offsetWidth;tEl.classList.add('tick');}
        lastTotal=total;
        var dept=deptEl?deptEl.value:'';
        var steps=routeFor(route,heads,total,dept,me);
        var k=JSON.stringify(steps);
        if(k!==lastRoute){lastRoute=k;drawRoute(out,steps,'Approved as soon as you submit');}
        var low=lowest(route);
        note.textContent=!route.length?'No approval steps are on, so orders approve themselves.':steps.length?'Approvers are confirmed when you submit. You never approve your own order.':'Orders under '+money(low)+' need no approval.';
        var b=budgets[dept];
        if(bud){
            bud.hidden=!b;
            if(b){
                var left=b.b-b.c;
                $('[data-bud-name]',bud).textContent=dept+' this month';
                $('[data-bud-text]',bud).textContent=money(Math.max(0,left))+' left of '+money(b.b);
                $('[data-bud-text]',bud).classList.toggle('over',total>left);
                var bar=$('[data-bud-bar]',bud);
                var cp=Math.min(100,b.c/b.b*100),pp=Math.min(100-cp,total/b.b*100);
                bar.style.setProperty('--c',cp+'%');bar.style.setProperty('--p',Math.max(0,pp)+'%');
                $('[data-bud-warn]',bud).textContent=total>left?'This order takes '+dept+' '+money2(total-Math.max(0,left))+' over budget. Finance will be told when you submit.':'Striped: this order.';
            }
        }
    };
    po.addEventListener('input',calc);
    po.addEventListener('change',calc);
    calc();
    po.addEventListener('submit',function(e){
        var s=e.submitter;
        if(s){setTimeout(function(){$$('button[type=submit]',po).forEach(function(b){b.disabled=true;});},0);}
    });
}

/* Signature preview on the approval card */
var sigIn=$('[data-sig-input]'),sigOut=$('[data-sig-preview]');
if(sigIn&&sigOut){
    var t=0;
    sigIn.addEventListener('input',function(){
        sigOut.textContent=sigIn.value||' ';
        clearTimeout(t);
        if(NQ.still)return;
        t=setTimeout(function(){sigOut.classList.remove('draw');void sigOut.offsetWidth;sigOut.classList.add('draw');},350);
    });
    var decide=$('[data-decide]');
    if(decide)decide.addEventListener('submit',function(e){
        var s=e.submitter;
        if(s&&s.value==='po_approve'&&!sigIn.value.trim()){e.preventDefault();sigIn.focus();sigIn.setCustomValidity('Sign with your name to approve.');sigIn.reportValidity();}
    });
    sigIn.addEventListener('input',function(){sigIn.setCustomValidity('');});
}

window.addEventListener('pageshow',function(e){if(e.persisted)$$('button[type=submit]').forEach(function(b){b.disabled=false;});});
/* Stop double submits on plain forms */
document.addEventListener('submit',function(e){
    if(e.defaultPrevented)return;
    var f=e.target;
    if(f.method.toLowerCase()!=='post')return;
    setTimeout(function(){$$('button[type=submit]',f).forEach(function(b){b.disabled=true;});},0);
});
})();
