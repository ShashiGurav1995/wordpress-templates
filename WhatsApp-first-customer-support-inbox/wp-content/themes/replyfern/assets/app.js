/* Replyfern app: the inbox, composer and settings screens. Works on top of plain forms. */
(function(){
'use strict';
var $=function(s,r){return (r||document).querySelector(s)};
var $$=function(s,r){return Array.prototype.slice.call((r||document).querySelectorAll(s))};
var typing=function(el){return el&&(el.isContentEditable||/^(INPUT|TEXTAREA|SELECT)$/.test(el.tagName))};

/* Side menu on small screens */
var side=$('[data-side]'),opener=$('[data-side-open]');
function closeSide(){if(!side)return;side.classList.remove('open');if(opener)opener.setAttribute('aria-expanded','false')}
if(side&&opener){
    opener.addEventListener('click',function(){side.classList.add('open');opener.setAttribute('aria-expanded','true');var a=$('a',side);if(a)a.focus()});
    $$('[data-side-close]').forEach(function(b){b.addEventListener('click',function(){closeSide();opener.focus()})});
}

/* Toasts: say it, then get out of the way, and drop ?done= so a reload doesn't repeat it. */
var toast=$('[data-toast]');
if(toast){
    var hide=function(){toast.classList.add('out');setTimeout(function(){toast.remove()},320)};
    var tm=setTimeout(hide,6000);
    toast.addEventListener('mouseenter',function(){clearTimeout(tm)});
    var x=$('[data-toast-close]',toast);if(x)x.addEventListener('click',hide);
}
try{
    var u=new URL(location.href);
    if(u.searchParams.has('done')){u.searchParams.delete('done');history.replaceState(null,'',u.pathname+(u.search||'')+location.hash)}
}catch(e){}

/* Keyboard: / searches, j and k move through the conversation list, Escape closes menus. */
var links=$$('.clist-items li a');
document.addEventListener('keydown',function(e){
    if(e.key==='Escape'){
        closeSide();
        $$('details.me[open],details.qr-pick[open]').forEach(function(d){d.open=false});
        return;
    }
    if(typing(e.target)||e.ctrlKey||e.metaKey||e.altKey)return;
    if(e.key==='/'){var q=$('#q');if(q){e.preventDefault();q.focus();q.select()}}
    if((e.key==='j'||e.key==='k')&&links.length){
        e.preventDefault();
        var i=links.indexOf(document.activeElement);
        if(i<0)i=links.findIndex(function(a){return a.getAttribute('aria-current')==='page'});
        i=e.key==='j'?Math.min(links.length-1,i+1):Math.max(0,i<0?0:i-1);
        links.forEach(function(a){a.parentNode.classList.remove('kb')});
        links[i].parentNode.classList.add('kb');links[i].focus();links[i].scrollIntoView({block:'nearest'});
    }
});
document.addEventListener('click',function(e){
    $$('details.me[open],details.qr-pick[open]').forEach(function(d){if(!d.contains(e.target))d.open=false});
});

/* Selects that save on change */
$$('[data-autosubmit]').forEach(function(s){
    s.addEventListener('change',function(){var f=s.form;if(f.requestSubmit)f.requestSubmit();else f.submit()});
});

/* Thread: start at the newest message */
var thread=$('[data-thread]');
if(thread)thread.scrollTop=thread.scrollHeight;

/* Composer tabs */
var tabs=$$('[data-ctab]');
function showTab(name,focus){
    tabs.forEach(function(t){t.setAttribute('aria-selected',t.getAttribute('data-ctab')===name?'true':'false')});
    $$('[data-cpanel]').forEach(function(p){
        if(p.getAttribute('data-cpanel')===name)p.removeAttribute('data-hide');else p.setAttribute('data-hide','');
    });
    if(focus){var t=$('[data-cpanel="'+name+'"] textarea');if(t)t.focus()}
}
tabs.forEach(function(t){t.addEventListener('click',function(){showTab(t.getAttribute('data-ctab'),true)})});

/* Reply box: / opens quick replies, Ctrl+Enter sends */
var reply=$('[data-reply]'),menu=$('[data-qr-menu]'),qrId=$('[data-qr-id]'),count=$('[data-count]');
var replies=[];
try{replies=JSON.parse(($('[data-qr-data]')||{}).textContent||'[]')}catch(e){}
var active=0,shown=[];
function token(){
    var before=reply.value.slice(0,reply.selectionStart),m=before.match(/(^|\s)\/([\w-]*)$/);
    return m?{start:before.length-m[2].length-1,word:m[2].toLowerCase()}:null;
}
function closeMenu(){if(menu){menu.hidden=true;reply.setAttribute('aria-expanded','false')}}
function insert(r,tok){
    var v=reply.value,s=tok?tok.start:reply.selectionStart,e=reply.selectionEnd;
    reply.value=v.slice(0,s)+r.text+v.slice(e);
    var at=s+r.text.length;reply.setSelectionRange(at,at);
    if(qrId)qrId.value=r.id;
    closeMenu();reply.focus();updateCount();
}
function renderMenu(tok){
    shown=replies.filter(function(r){return !tok.word||r.short.toLowerCase().replace('/','').indexOf(tok.word)===0||r.title.toLowerCase().indexOf(tok.word)>=0}).slice(0,8);
    active=0;
    menu.innerHTML=shown.length?shown.map(function(r,i){
        return '<li role="option" id="qr-'+i+'" aria-selected="'+(i===0)+'" data-i="'+i+'"><b>'+RF.esc(r.short)+' '+RF.esc(r.title)+'</b><span>'+RF.esc(r.text)+'</span></li>';
    }).join(''):'<li class="qr-none">No quick reply starts with /'+RF.esc(tok.word)+'</li>';
    menu.hidden=false;reply.setAttribute('aria-expanded','true');
    if(shown.length)reply.setAttribute('aria-activedescendant','qr-0');
}
function move(d){
    if(!shown.length)return;
    active=(active+d+shown.length)%shown.length;
    $$('li',menu).forEach(function(li,i){li.setAttribute('aria-selected',i===active?'true':'false')});
    reply.setAttribute('aria-activedescendant','qr-'+active);
    var li=$('#qr-'+active,menu);if(li)li.scrollIntoView({block:'nearest'});
}
function updateCount(){if(count&&reply)count.textContent=reply.value.length?reply.value.length+' of 4096':''}
if(reply&&menu){
    reply.setAttribute('role','combobox');reply.setAttribute('aria-autocomplete','list');reply.setAttribute('aria-controls','qr-menu');reply.setAttribute('aria-expanded','false');
    menu.id='qr-menu';
    reply.addEventListener('input',function(){
        var t=token();if(t&&replies.length)renderMenu(t);else closeMenu();
        if(!reply.value&&qrId)qrId.value='';
        updateCount();
    });
    reply.addEventListener('keydown',function(e){
        if(!menu.hidden){
            if(e.key==='ArrowDown'){e.preventDefault();move(1);return}
            if(e.key==='ArrowUp'){e.preventDefault();move(-1);return}
            if((e.key==='Enter'||e.key==='Tab')&&shown.length){e.preventDefault();insert(shown[active],token());return}
            if(e.key==='Escape'){e.preventDefault();e.stopPropagation();closeMenu();return}
        }
        if(e.key==='Enter'&&(e.ctrlKey||e.metaKey)){
            e.preventDefault();
            var send=$('button[name=intent][value=send]',reply.form);
            if(reply.form.requestSubmit)reply.form.requestSubmit(send);else send.click();
        }
    });
    reply.addEventListener('blur',function(){setTimeout(closeMenu,150)});
    menu.addEventListener('mousedown',function(e){
        var li=e.target.closest('[data-i]');if(!li)return;
        e.preventDefault();insert(shown[+li.getAttribute('data-i')],token());
    });
    updateCount();
}
$$('[data-qr-insert]').forEach(function(b){
    b.addEventListener('click',function(){
        var r=replies.find(function(x){return x.id===b.getAttribute('data-qr-insert')});
        if(!r||!reply)return;
        var d=b.closest('details');if(d)d.open=false;
        reply.focus();insert(r,token());
    });
});

/* Templates: only the chosen one shows its blanks */
function syncTpl(scope){
    var picked=$('[data-tpl-radio]:checked',scope);
    $$('[data-tpl-vars]',scope).forEach(function(v){
        var on=picked&&v.getAttribute('data-tpl-vars')===picked.value;
        v.classList.toggle('on',!!on);
        $$('input',v).forEach(function(i){i.required=!!on});
    });
}
$$('.tpl-pick').forEach(function(p){p.addEventListener('change',function(){syncTpl(p)});syncTpl(p)});

/* New conversation: phone and name only for someone new */
var nc=$('[data-new-contact]'),nf=$('[data-new-fields]');
if(nc&&nf){
    var sync=function(){nf.hidden=!!nc.value;var ph=$('input[name=phone]',nf);if(ph)ph.required=!nc.value};
    nc.addEventListener('change',sync);sync();
}

/* Quick reply preview */
var src=$('[data-preview-src]'),prev=$('[data-preview]');
if(src&&prev){
    var fill=function(){
        prev.textContent=(src.value||'Your reply shows here.').replace(/\{name\}/g,prev.getAttribute('data-name')).replace(/\{agent\}/g,prev.getAttribute('data-agent')).replace(/\{business\}/g,prev.getAttribute('data-business'));
    };
    src.addEventListener('input',fill);fill();
}

/* Template checks, the same rules the server applies, plus one example field per placeholder */
var tf=$('[data-tpl-form]');
if(tf){
    var body=$('[data-tpl-body]',tf),samples=$('[data-tpl-samples]',tf),checks=$('[data-tpl-checks]',tf),name=$('input[name=tpl_name]',tf);
    var run=function(){
        var b=body.value,nums=(b.match(/\{\{(\d{1,2})\}\}/g)||[]).map(function(x){return +x.replace(/\D/g,'')}),n=nums.length?Math.max.apply(null,nums):0,out=[];
        var have=$$('label',samples);
        for(var i=have.length;i<n;i++){
            var l=document.createElement('label');
            l.innerHTML='<span>Example for {{'+(i+1)+'}}</span><input name="samples[]">';
            samples.appendChild(l);
        }
        // Only as many example fields as placeholders; none when there are none.
        $$('label',samples).forEach(function(l,i){l.hidden=i>=n});
        if(!b.trim()&&(!name||!name.value)){checks.innerHTML='';return}
        if(name)out.push(/^[a-z0-9_]{3,}$/.test(name.value)?['ok','Name: '+name.value]:['bad','Name it in lowercase with underscores, such as appointment_reminder.']);
        if(b.trim().length<10)out.push(['bad','Write the message.']);
        for(var k=1;k<=n;k++)if(nums.indexOf(k)<0){out.push(['bad','Placeholders go in order. {{'+k+'}} is missing.']);break}
        if(/^\s*\{\{\d+\}\}|\{\{\d+\}\}\s*$/.test(b))out.push(['bad','Starts or ends with a placeholder. Add a word before or after it.']);
        if(n)out.push(['ok',n+(n===1?' placeholder':' placeholders')+'. Give an example for each so reviewers see a real message.']);
        if(b.length>550)out.push(['warn','Long templates are harder to read on a phone.']);
        checks.innerHTML=out.map(function(c){return '<li class="'+c[0]+'">'+RF.esc(c[1])+'</li>'}).join('');
    };
    body.addEventListener('input',run);if(name)name.addEventListener('input',run);run();
}

/* Simulator samples */
$$('[data-sim]').forEach(function(b){
    b.addEventListener('click',function(){
        var d=JSON.parse(b.getAttribute('data-sim'));
        $('[data-sim-name]').value=d[0];$('[data-sim-phone]').value=d[1];
        var t=$('[data-sim-text]');t.value=d[2];t.focus();
    });
});
})();
