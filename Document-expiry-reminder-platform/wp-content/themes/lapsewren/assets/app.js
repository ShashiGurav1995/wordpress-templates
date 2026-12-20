/* Lapsewren app screens and the holder upload page. Loads after site.js. */
(function(){
'use strict';
var d=document;
var $=function(s,c){return (c||d).querySelector(s)};
var $$=function(s,c){return Array.prototype.slice.call((c||d).querySelectorAll(s))};
var still=window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
var esc=function(s){return String(s).replace(/[&<>"']/g,function(c){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]})};

/* Sidebar on small screens. */
var side=$('[data-side]'),opener=$('[data-side-open]');
var setSide=function(open){if(!side)return;side.classList.toggle('open',open);if(opener)opener.setAttribute('aria-expanded',open);if(open){var a=$('a',side);if(a)a.focus()}};
if(opener)opener.addEventListener('click',function(){setSide(true)});
$$('[data-side-close]').forEach(function(b){b.addEventListener('click',function(){setSide(false);if(opener)opener.focus()})});
d.addEventListener('keydown',function(e){if(e.key==='Escape' && side && side.classList.contains('open')){setSide(false);if(opener)opener.focus()}});

/* Toast: shown once, then the ?done= key leaves the address bar. */
var toast=$('[data-toast]');
if(toast){
    var hide=function(){toast.classList.add('out');setTimeout(function(){toast.remove()},360)};
    $('[data-toast-close]',toast).addEventListener('click',hide);
    setTimeout(hide,toast.classList.contains('warn')?9000:4800);
    try{var u=new URL(location.href);if(u.searchParams.has('done')){u.searchParams.delete('done');history.replaceState(null,'',u)}}catch(_){}
}

/* Menus built on <details>: close on outside click and Escape. */
var menus=$$('details.me,details.more');
d.addEventListener('click',function(e){menus.forEach(function(m){if(m.open && !m.contains(e.target))m.open=false})});
d.addEventListener('keydown',function(e){if(e.key!=='Escape')return;menus.forEach(function(m){if(m.open){m.open=false;$('summary',m).focus()}})});

/* Filters and role selects submit on change. */
$$('form[data-autosubmit]').forEach(function(f){
    f.addEventListener('change',function(e){if(e.target.matches('select,input[type=checkbox],input[type=radio]'))f.requestSubmit?f.requestSubmit():f.submit()});
});

/* Confirm before destructive buttons. */
d.addEventListener('click',function(e){
    var b=e.target.closest('[data-confirm]');
    if(b && !confirm(b.getAttribute('data-confirm'))){e.preventDefault();e.stopPropagation()}
},true);

/* Copy the holder link. */
$$('[data-copy]').forEach(function(b){
    b.addEventListener('click',function(){
        var src=$('[data-copy-src]',b.parentNode),label=$('span',b),old=label.textContent;
        var done=function(){label.textContent='Copied';b.classList.add('ok');setTimeout(function(){label.textContent=old;b.classList.remove('ok')},1600)};
        if(navigator.clipboard)navigator.clipboard.writeText(src.value).then(done,function(){src.select();d.execCommand('copy');done()});
        else{src.select();d.execCommand('copy');done()}
    });
});

/* "Record renewal" opens the form and moves focus into it. */
$$('[data-open]').forEach(function(a){
    a.addEventListener('click',function(e){
        var t=$('[data-'+a.getAttribute('data-open')+']');if(!t)return;
        e.preventDefault();t.open=true;
        t.scrollIntoView({behavior:still?'auto':'smooth',block:'center'});
        var i=$('input[type=date]',t);if(i)setTimeout(function(){i.focus({preventScroll:true})},still?0:400);
    });
});

/* Saving a renewal stamps the page before the form posts. */
$$('[data-confirm-stamp]').forEach(function(btn){
    var form=btn.form,fx=$('[data-stamp]');
    if(!form||!fx||still)return;
    form.addEventListener('submit',function(e){
        if(form.dataset.sent)return;
        if(!form.checkValidity())return;
        e.preventDefault();form.dataset.sent='1';btn.disabled=true;
        fx.classList.add('go');
        setTimeout(function(){HTMLFormElement.prototype.submit.call(form)},700);
    });
});

/* Dashboard numbers count up. */
$$('[data-count-up]').forEach(function(el){
    var n=+el.getAttribute('data-count-up');
    if(window.LW && LW.countUp && n>0)LW.countUp(el,n);
});

/* "/" jumps to search. */
d.addEventListener('keydown',function(e){
    if(e.key!=='/'||e.ctrlKey||e.metaKey||e.altKey)return;
    var t=e.target;if(t.closest('input,textarea,select,[contenteditable]'))return;
    var q=$('#q');if(q){e.preventDefault();q.focus();q.select()}
});

/* File drop zones. */
var sizeLabel=function(n){return n>1048576?(n/1048576).toFixed(1)+' MB':Math.max(1,Math.round(n/1024))+' KB'};
$$('[data-drop]').forEach(function(z){
    var input=$('[data-drop-input]',z),name=$('[data-drop-name]',z),first=name.textContent;
    var show=function(){
        var f=input.files && input.files[0];
        z.classList.toggle('has',!!f);
        name.textContent=f?f.name+' ('+sizeLabel(f.size)+')':first;
        if(f && f.size>10485760){name.textContent=f.name+' is over 10 MB. Pick a smaller file.';z.classList.remove('has');input.value=''}
    };
    input.addEventListener('change',show);
    ['dragenter','dragover'].forEach(function(t){z.addEventListener(t,function(e){e.preventDefault();z.classList.add('over')})});
    ['dragleave','drop'].forEach(function(t){z.addEventListener(t,function(){z.classList.remove('over')})});
    z.addEventListener('drop',function(e){
        e.preventDefault();
        if(e.dataTransfer && e.dataTransfer.files.length){try{input.files=e.dataTransfer.files}catch(_){}show();input.dispatchEvent(new Event('change',{bubbles:true}))}
    });
});

/* Holder page and import: one click only. */
$$('form[data-renew],form[data-import],form[data-signup]').forEach(function(f){
    f.addEventListener('submit',function(){var b=$('button[type=submit]',f);if(b){setTimeout(function(){b.disabled=true},0);b.classList.add('busy')}});
});

/* Document form: type sets category, hint, suggested expiry and matching rules. */
var df=$('[data-docform]');
if(df){
    var types={},rules=[];
    try{types=JSON.parse(df.getAttribute('data-types'))||{};rules=JSON.parse(df.getAttribute('data-rules'))||[]}catch(_){}
    var typeSel=$('[data-type]',df),cat=$('[data-cat]',df),issued=$('[data-issued]',df),exp=$('[data-expires]',df),hint=$('[data-type-hint]',df),prev=$('[data-rule-preview]',df),daysOut=$('[data-type-days]',d);
    var isNew=$('input[name=doc_id]',df).value==='0',catTouched=!isNew,expTouched=!!exp.value;
    cat.addEventListener('change',function(){catTouched=true;preview()});
    exp.addEventListener('input',function(){expTouched=!!exp.value;updateHint()});
    var addMonths=function(s,m){
        // Clamp leap-day anniversaries to the last day of the destination month.
        var date=new Date(s+'T00:00:00Z'),day=date.getUTCDate();
        date.setUTCMonth(date.getUTCMonth()+m+1,0);
        date.setUTCDate(Math.min(day,date.getUTCDate()));
        return date.toISOString().slice(0,10);
    };
    var preview=function(){
        var t=typeSel.value,c=cat.value,list=rules.filter(function(r){return r.scope==='all'||(r.scope==='type' && r.match===t)||(r.scope==='cat' && r.match===c)});
        prev.innerHTML=list.length?list.map(function(r){return '<li>'+esc(r.text)+'</li>'}).join(''):'<li class="sub">No active rule covers this document yet. Add one on the Rules page.</li>';
    };
    var onType=function(initial){
        var ty=types[typeSel.value];if(!ty)return;
        if(!catTouched && !initial){for(var i=0;i<cat.options.length;i++)if(cat.options[i].value===ty.cat||cat.options[i].text===ty.cat){cat.selectedIndex=i;break}}
        if(daysOut)daysOut.textContent=ty.days.join(', ');
        if(!expTouched){
            var suggested=ty.months && issued.value?addMonths(issued.value,ty.months):'';
            if(exp.value!==suggested){
                exp.value=suggested;
                if(suggested){exp.classList.add('flash');setTimeout(function(){exp.classList.remove('flash')},800)}
            }
        }
        updateHint();preview();
    };
    var updateHint=function(){
        var ty=types[typeSel.value];
        if(!ty||!ty.months){hint.textContent='Expiry varies for this type. Copy it from the document.';return}
        var duration=ty.months%12===0?(ty.months/12)+' year'+(ty.months===12?'':'s'):ty.months+' months';
        hint.textContent='Usually valid for '+duration+'. '+(expTouched?'Check the expiry against the document.':exp.value?'Expiry filled in from the issue date. Check it against the document.':'Enter the issue date to suggest an expiry.');
    };
    typeSel.addEventListener('change',function(){onType(false)});
    issued.addEventListener('change',function(){onType(true)});
    onType(true);
}

/* Rule form: scope picker, extra emails and the live sentence. */
var RECIP={owner:'the document owner',holder:'the holder',admins:'owners and admins',emails:'extra emails'};
$$('[data-ruleform]').forEach(function(f){
    var live=$('[data-rule-live]',f),emails=$('[data-emails]',f),et=$('[data-emails-toggle]',f);
    var list=function(a){if(!a.length)return '';var last=a.pop();return (a.length?a.join(', ')+' and ':'')+last};
    var render=function(){
        var sc=($('input[name=scope]:checked',f)||{}).value||'all';
        $$('[data-scope-for]',f).forEach(function(l){l.classList.toggle('on',l.getAttribute('data-scope-for')===sc)});
        if(emails)emails.classList.toggle('on',!!(et && et.checked));
        var what=sc==='type'?'a '+$('select[name=match_type]',f).selectedOptions[0].text.toLowerCase():sc==='cat'?'a document in '+$('select[name=match_cat]',f).value:'any document';
        var days=$$('input[name="days[]"]:checked',f).map(function(i){return +i.value});
        var cu=parseInt($('input[name=custom_days]',f).value,10);if(cu>=0 && cu<=730 && days.indexOf(cu)<0)days.push(cu);
        days.sort(function(a,b){return b-a});
        var to=$$('input[name="to[]"]:checked',f).map(function(i){return RECIP[i.value]||i.value});
        if(!days.length||!to.length){live.textContent=!days.length?'Pick at least one day.':'Pick who to remind.';return}
        var dp=list(days.map(function(n){return n===0?'on the day':n+(n===1?' day':' days')}));
        var when=days.length===1 && days[0]===0?'on the day it expires':dp+(days.indexOf(0)>-1?'':' before it expires');
        live.textContent='When '+what+' is '+when+', remind '+list(to)+'.';
    };
    f.addEventListener('input',render);f.addEventListener('change',render);
    render();
});

/* CSV import: preview what was pasted and offer an example. */
var csv=$('[data-csv-text]');
if(csv){
    var pv=$('[data-csv-preview]');
    var split=function(line){var out=[],cur='',q=false;for(var i=0;i<line.length;i++){var ch=line[i];if(q){if(ch==='"' && line[i+1]==='"'){cur+='"';i++}else if(ch==='"')q=false;else cur+=ch}else if(ch==='"')q=true;else if(ch===','){out.push(cur);cur=''}else cur+=ch}out.push(cur);return out.map(function(s){return s.trim()})};
    var known=['title','document','name','document name','type','document type','category','department','group','holder','holder name','employee','person','vehicle','asset','holder email','email','expires','expiry','expiry date','expiration','expiration date','expires on','issued','issue date','issued on','reference','ref','number','license number','policy number','owner','owner email'];
    var show=function(){
        var lines=csv.value.split(/\r?\n/).filter(function(l){return l.trim()});
        if(!lines.length){pv.innerHTML='';return}
        var head=split(lines[0]).map(function(h){return h.toLowerCase().replace(/_/g,' ')}),used=head.filter(function(h){return known.indexOf(h)>-1}),skip=head.filter(function(h){return h && known.indexOf(h)<0});
        var hasT=head.some(function(h){return ['title','document','name','document name'].indexOf(h)>-1}),hasE=head.some(function(h){return ['expires','expiry','expiry date','expiration','expiration date','expires on'].indexOf(h)>-1});
        pv.innerHTML='<b>'+(lines.length-1)+' row'+(lines.length===2?'':'s')+'</b> found. Columns we read: '+(used.length?esc(used.join(', ')):'none')+'.'+(skip.length?' Ignored: '+esc(skip.join(', '))+'.':'')+(!hasT||!hasE?' <b>Needs a title and an expiry column.</b>':'');
    };
    csv.addEventListener('input',show);show();
    var fill=$('[data-fill-sample]');
    if(fill)fill.addEventListener('click',function(){csv.value=csv.getAttribute('placeholder');show();csv.focus()});
}
})();
