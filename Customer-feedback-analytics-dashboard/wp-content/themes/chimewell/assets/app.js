/* Chimewell app screens and the public survey. Every feature also works without this file; it adds speed and motion. */
(function(){
'use strict';
var reduce=window.matchMedia('(prefers-reduced-motion: reduce)').matches;
var $=function(s,el){return (el||document).querySelector(s);};
var $$=function(s,el){return Array.prototype.slice.call((el||document).querySelectorAll(s));};
var post=function(data){
    return fetch(window.location.href,{method:'POST',body:data,credentials:'same-origin',headers:{'Accept':'application/json'}})
        .then(function(r){return r.json().then(function(j){if(!r.ok||!j.ok)throw new Error(j.error||'Something went wrong.');return j;});});
};
var toast=function(text,bad){
    var t=document.createElement('div');t.className='toast';t.setAttribute('role','status');
    t.innerHTML='<span></span>';t.firstChild.textContent=text;
    if(bad)t.style.background='var(--berry-ink)';
    document.body.appendChild(t);
    setTimeout(function(){t.classList.add('out');setTimeout(function(){t.remove();},400);},3600);
};

/* Sidebar on small screens */
var side=$('[data-side]'),scrim=$('[data-side-scrim]'),tog=$('[data-side-toggle]');
if(side&&tog){
    var setSide=function(open){side.classList.toggle('open',open);scrim.classList.toggle('on',open);tog.setAttribute('aria-expanded',open?'true':'false');};
    tog.addEventListener('click',function(){setSide(!side.classList.contains('open'));});
    scrim.addEventListener('click',function(){setSide(false);});
    document.addEventListener('keydown',function(e){if(e.key==='Escape')setSide(false);});
}

/* Toast after a saved form: hide it after a moment and tidy the address bar. */
var flash=$('[data-toast]');
if(flash){
    var hide=function(){flash.classList.add('out');setTimeout(function(){flash.remove();},400);};
    $('[data-toast-close]',flash).addEventListener('click',hide);
    setTimeout(hide,6000);
    if(window.history.replaceState){
        var u=new URL(window.location.href);['done','n','skipped'].forEach(function(k){u.searchParams.delete(k);});
        window.history.replaceState(null,'',u.pathname+(u.search||'')+u.hash);
    }
}

/* Bell: opening it marks alerts as read in the background. */
var bell=$('[data-bell]');
if(bell){
    bell.addEventListener('toggle',function(){
        var form=$('.bell-panel form',bell);
        if(!bell.open||!form||form.dataset.sent)return;
        form.dataset.sent='1';
        setTimeout(function(){
            var d=new FormData(form);d.append('ajax','1');
            post(d).then(function(){
                var em=$('[data-unread]',bell);if(em)em.remove();
                $('.bell-ico',bell).classList.remove('ringing');
                form.remove();
            }).catch(function(){delete form.dataset.sent;});
        },1500);
    });
    document.addEventListener('click',function(e){if(bell.open&&!bell.contains(e.target))bell.open=false;});
}

/* Small helpers used across screens */
$$('[data-autosubmit]').forEach(function(s){s.addEventListener('change',function(){var f=s.form;if(f.requestSubmit)f.requestSubmit();else f.submit();});});
$$('form[data-confirm]').forEach(function(f){f.addEventListener('submit',function(e){if(!window.confirm(f.dataset.confirm))e.preventDefault();});});
$$('[data-copy]').forEach(function(b){
    b.addEventListener('click',function(){
        var src=$(b.dataset.copy);if(!src)return;
        var text=src.value!==undefined?src.value:src.textContent;
        var done=function(){
            var label=$('span',b),old=label?label.textContent:'';
            b.classList.add('copied');if(label)label.textContent='Copied';
            setTimeout(function(){b.classList.remove('copied');if(label)label.textContent=old;},1600);
        };
        if(navigator.clipboard&&window.isSecureContext)navigator.clipboard.writeText(text).then(done,function(){src.select&&src.select();document.execCommand('copy');done();});
        else{var a=document.createElement('textarea');a.value=text;a.style.position='fixed';a.style.opacity='0';document.body.appendChild(a);a.select();document.execCommand('copy');a.remove();done();}
    });
});
$$('[data-insert]').forEach(function(b){
    b.addEventListener('click',function(){
        var t=document.getElementById(b.dataset.target);if(!t)return;
        t.value=t.value.trim()?t.value.replace(/\s*$/,'\n\n')+b.dataset.insert:b.dataset.insert;
        t.focus();t.setSelectionRange(t.value.length,t.value.length);
    });
});
var colorIn=$('[data-color-preview]'),colorCode=$('[data-color-code]');
if(colorIn&&colorCode)colorIn.addEventListener('input',function(){colorCode.textContent=colorIn.value.toUpperCase();});

/* Feedback list: tick rows, then apply one action to all of them. */
var bulk=$('[data-bulk]');
if(bulk){
    var bar=$('[data-bulk-bar]',bulk),boxes=$$('input[name="ids[]"]',bulk),all=$('[data-check-all]',bulk),n=$('[data-bulk-n]',bulk);
    var sync=function(){
        var c=boxes.filter(function(b){return b.checked;}).length;
        if(n)n.textContent=c;if(bar)bar.classList.toggle('on',c>0);
        boxes.forEach(function(b){b.closest('.fb-row').classList.toggle('selected',b.checked);});
        if(all){all.checked=c&&c===boxes.length;all.indeterminate=c>0&&c<boxes.length;}
    };
    boxes.forEach(function(b){b.addEventListener('change',sync);});
    if(all)all.addEventListener('change',function(){boxes.forEach(function(b){b.checked=all.checked;});sync();});
    bulk.addEventListener('submit',function(e){
        var op=$('select[name=bulk]',bulk);
        if(op&&op.value==='delete'&&!window.confirm('Delete the selected feedback for good?'))e.preventDefault();
    });
    sync();
}

/* Board: drag a card to another column, or use its menu. */
var board=$('[data-board]');
if(board){
    var nonce=$('input[name=cw_nonce]',board),dragged=null;
    var counts=function(){
        $$('[data-col]',board).forEach(function(col){
            var body=$('[data-drop]',col),cards=$$('.b-card',body).length,em=$('[data-col-count]',col),empty=$('.col-empty',body);
            if(em&&em.dataset.base===undefined)em.dataset.base=em.textContent;
            if(em)em.textContent=parseInt(em.dataset.base,10)+(cards-parseInt(col.dataset.start,10));
            if(empty)empty.hidden=cards>0;
        });
    };
    $$('[data-col]',board).forEach(function(col){col.dataset.start=$$('.b-card',col).length;});
    var move=function(card,to,from){
        var body=$('[data-drop="'+to+'"]',board);if(!body||card.parentNode===body)return;
        var prev=card.parentNode,next=card.nextSibling;
        body.insertBefore(card,body.firstChild);
        card.classList.remove('dropped');void card.offsetWidth;card.classList.add('dropped');
        var sel=$('[data-move]',card);if(sel)sel.value=to;
        counts();
        var d=new FormData();d.append('cw_action','fb_move');d.append('cw_nonce',nonce.value);d.append('item_id',card.dataset.id);d.append('status',to);d.append('ajax','1');
        post(d).then(function(j){toast('Moved to '+j.label+'.');}).catch(function(err){
            prev.insertBefore(card,next);if(sel)sel.value=from;counts();toast(err.message,true);
        });
    };
    $$('.b-card[draggable]',board).forEach(function(card){
        card.addEventListener('dragstart',function(e){dragged=card;card.classList.add('dragging');e.dataTransfer.effectAllowed='move';e.dataTransfer.setData('text/plain',card.dataset.id);});
        card.addEventListener('dragend',function(){card.classList.remove('dragging');dragged=null;$$('.over',board).forEach(function(b){b.classList.remove('over');});});
        var sel=$('[data-move]',card);
        if(sel)sel.addEventListener('change',function(){move(card,sel.value,card.closest('[data-col]').dataset.col);});
    });
    $$('[data-drop]',board).forEach(function(body){
        body.addEventListener('dragover',function(e){if(!dragged)return;e.preventDefault();body.classList.add('over');});
        body.addEventListener('dragleave',function(e){if(!body.contains(e.relatedTarget))body.classList.remove('over');});
        body.addEventListener('drop',function(e){
            e.preventDefault();body.classList.remove('over');
            if(dragged)move(dragged,body.dataset.drop,dragged.closest('[data-col]').dataset.col);
        });
    });
}

/* Add feedback: the score scale follows the kind, and the tags preview as you type. */
var addForm=$('[data-analyze-form]');
if(addForm){
    var kinds=$$('[data-kind]',addForm),out=$('[data-analyze-out]',addForm),text=$('[data-analyze]',addForm),timer=null;
    var curKind=function(){var k=$('[data-kind]:checked',addForm);return k?k.value:'text';};
    var showScale=function(){
        var k=curKind();
        $$('[data-score-for]',addForm).forEach(function(f){
            var on=f.dataset.scoreFor===k;f.hidden=!on;
            if(!on)$$('input',f).forEach(function(i){i.checked=false;});
        });
    };
    var esc=function(s){var d=document.createElement('div');d.textContent=s;return d.innerHTML;};
    var analyze=function(){
        if(text.value.trim().length<3){out.innerHTML='<p class="muted small">Start typing to see how it will be tagged.</p>';return;}
        var d=new FormData();
        d.append('cw_action','analyze');d.append('cw_nonce',$('input[name=cw_nonce]',addForm).value);d.append('ajax','1');
        d.append('kind',curKind());d.append('comment',text.value);
        var s=$('input[name=score]:checked',addForm);d.append('score',s?s.value:'');
        out.classList.add('busy');
        post(d).then(function(j){
            var se=j.sentiment>0?['pos','Positive']:(j.sentiment<0?['neg','Negative']:['neu','Neutral']);
            var html='<span class="senti se-'+se[0]+'"><span>'+se[1]+'</span></span>';
            if(j.urgent)html+='<span class="urgent-tag">Urgent</span>';
            html+=j.topics.length?j.topics.map(function(t,i){return '<span class="chip" style="--c:'+esc(t.color)+';animation-delay:'+(i*60)+'ms">'+esc(t.name)+'</span>';}).join(''):'<span class="muted small">No topic matched yet</span>';
            out.innerHTML=html;
        }).catch(function(){}).finally(function(){out.classList.remove('busy');});
    };
    kinds.forEach(function(k){k.addEventListener('change',function(){showScale();analyze();});});
    $$('input[name=score]',addForm).forEach(function(i){i.addEventListener('change',function(){if(text.value.trim())analyze();});});
    text.addEventListener('input',function(){clearTimeout(timer);timer=setTimeout(analyze,450);});
    showScale();if(text.value.trim())analyze();
}
$$('[data-drop-file]').forEach(function(z){
    var inp=$('input[type=file]',z),name=$('[data-file-name]',z);
    ['dragenter','dragover'].forEach(function(ev){z.addEventListener(ev,function(){z.classList.add('over');});});
    ['dragleave','drop'].forEach(function(ev){z.addEventListener(ev,function(){z.classList.remove('over');});});
    inp.addEventListener('change',function(){if(inp.files[0])name.innerHTML='<b></b>';if(inp.files[0])name.firstChild.textContent=inp.files[0].name;});
});

/* Alert rules: show only the fields the chosen rule uses. */
var ruleForm=$('[data-rule-form]');
if(ruleForm){
    var setRule=function(){
        var t=$('[data-rule-type]:checked',ruleForm);t=t?t.value:'detractor';
        $$('[data-for]',ruleForm).forEach(function(f){
            var on=f.dataset.for.split(' ').indexOf(t)>=0;
            f.classList.toggle('show',on);
            $$('input,select',f).forEach(function(i){i.disabled=!on;});
        });
    };
    $$('[data-rule-type]',ruleForm).forEach(function(r){r.addEventListener('change',setRule);});
    setRule();
}

/* Survey editor: a live phone preview. */
var sForm=$('[data-survey-form]');
if(sForm){
    var pv=function(k){return $('[data-pv="'+k+'"]');};
    $$('[data-preview]',sForm).forEach(function(i){
        var k=i.dataset.preview;
        var upd=function(){
            var el=pv(k);if(!el)return;
            el.textContent=k==='l'?(i.value?' · '+i.value:''):i.value;
            el.classList.remove('pulse');void el.offsetWidth;el.classList.add('pulse');
        };
        i.addEventListener('input',upd);i.addEventListener('change',upd);
    });
    var q=$('[data-preview="q"]',sForm);
    $$('[data-preview-kind]',sForm).forEach(function(r){
        r.addEventListener('change',function(){
            $$('[data-pv-scale]').forEach(function(s){s.hidden=s.dataset.pvScale!==r.value;});
            var other=r.value==='nps'?q.dataset.csatQ:q.dataset.npsQ;
            if(q.value===other||!q.value){q.value=r.value==='nps'?q.dataset.npsQ:q.dataset.csatQ;q.dispatchEvent(new Event('input'));}
        });
    });
    var em=$('[data-preview-email]',sForm),pvEm=$('[data-pv-email]');
    if(em&&pvEm)em.addEventListener('change',function(){pvEm.hidden=!em.checked;});
}

/* Public survey: reveal the comment box once a score is picked, with a follow-up question to match. */
var sv=$('form[data-survey]');
if(sv){
    var more=$('[data-more]',sv),follow=$('[data-follow]',sv),kind=sv.dataset.survey;
    var stock='What\'s the main reason for your score?';
    var open=function(score,scroll){
        var seg=kind==='nps'?(score>=9?'p':(score>=7?'a':'d')):(score>=5?'p':(score>=3?'a':'d'));
        if(follow&&follow.dataset.default===stock)follow.textContent={p:'What did you love? We\'ll tell the team.',a:'What would have made it a 10?',d:'We\'re sorry. What went wrong?'}[seg];
        if(!more.classList.contains('open')){
            more.classList.add('open');
            if(scroll&&!reduce)setTimeout(function(){more.scrollIntoView({behavior:'smooth',block:'nearest'});},120);
        }
    };
    $$('input[name=score]',sv).forEach(function(r){r.addEventListener('change',function(){open(parseInt(r.value,10),true);});});
    var pre=$('input[name=score]:checked',sv);if(pre)open(parseInt(pre.value,10),false);
    if($('.form-error',sv))more.classList.add('open');
}
})();
