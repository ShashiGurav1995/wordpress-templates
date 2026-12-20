/* Sopwren app: shell, step editor, required reading and checklists. Shared helpers come from site.js (window.SW). */
(function(){
'use strict';
if(!window.SW)return;
var $=SW.$,$$=SW.$$;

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

/* Filters and selects that save on change */
document.addEventListener('change',function(e){
    var el=e.target.closest('[data-autosubmit]');
    if(!el||!el.form)return;
    if(el.form.requestSubmit)el.form.requestSubmit();else el.form.submit();
});

/* Step editor: add, remove, reorder and mark warnings. Warning checkboxes carry the row index, so renumber after every change. */
var stepsBox=$('[data-steps]');
if(stepsBox){
    var renumber=function(){
        $$('.step-row',stepsBox).forEach(function(li,i){
            var w=$('[data-warn]',li);w.value=i;
            li.classList.toggle('is-warn',w.checked);
            $('[data-up]',li).disabled=i===0;
            $('[data-down]',li).disabled=!li.nextElementSibling;
        });
    };
    var tpl=stepsBox.querySelector('.step-row').cloneNode(true);
    $('textarea',tpl).value='';$('[data-warn]',tpl).checked=false;tpl.classList.remove('is-warn');
    stepsBox.addEventListener('click',function(e){
        var li=e.target.closest('.step-row');if(!li)return;
        if(e.target.closest('[data-remove]')){
            if($$('.step-row',stepsBox).length>1){var nx=li.nextElementSibling||li.previousElementSibling;li.remove();var f=$('textarea',nx);if(f)f.focus();}
            else $('textarea',li).value='';
        }else if(e.target.closest('[data-up]')&&li.previousElementSibling){stepsBox.insertBefore(li,li.previousElementSibling);e.target.closest('button').focus();}
        else if(e.target.closest('[data-down]')&&li.nextElementSibling){stepsBox.insertBefore(li.nextElementSibling,li);e.target.closest('button').focus();}
        else return;
        renumber();
    });
    stepsBox.addEventListener('change',function(e){if(e.target.matches('[data-warn]'))renumber();});
    // Enter at the end of a step starts the next one.
    stepsBox.addEventListener('keydown',function(e){
        if(e.key!=='Enter'||e.shiftKey||!e.target.matches('textarea'))return;
        e.preventDefault();
        var li=e.target.closest('.step-row'),n=tpl.cloneNode(true);
        li.parentNode.insertBefore(n,li.nextElementSibling);renumber();$('textarea',n).focus();
    });
    var add=$('[data-add-step]');
    if(add)add.addEventListener('click',function(){var n=tpl.cloneNode(true);stepsBox.appendChild(n);renumber();$('textarea',n).focus();});
    renumber();
}

/* Required reading: show who it's for only when it's on */
var reads=$('[data-reads]');
if(reads){
    var aud=$('[data-audience]'),people=$('[data-people]');
    var sync=function(){
        aud.hidden=!reads.checked;
        var some=$('[data-aud][value=some]');
        people.hidden=!(some&&some.checked);
    };
    reads.addEventListener('change',sync);
    $$('[data-aud]').forEach(function(r){r.addEventListener('change',sync);});
    sync();
}

/* Checklist: tick through on the job. Nothing is saved; the count says how far along you are. */
var cl=$('[data-checklist]');
if(cl){
    var out=$('[data-check-count]'),boxes=$$('[data-tick]',cl);
    var count=function(){
        var n=boxes.filter(function(b){return b.checked;}).length;
        out.textContent=n?(n===boxes.length?'All '+n+' done.':n+' of '+boxes.length+' done.'):'';
        boxes.forEach(function(b){b.closest('li').classList.toggle('done',b.checked);});
    };
    cl.addEventListener('change',count);count();
}

/* Filters submit on change, so their button is only for no-JS */
$$('.no-js-only').forEach(function(b){b.hidden=true;});

window.addEventListener('pageshow',function(e){if(e.persisted)$$('button[type=submit]').forEach(function(b){b.disabled=false;});});
/* Stop double submits on plain forms */
document.addEventListener('submit',function(e){
    if(e.defaultPrevented)return;
    var f=e.target;
    if(f.method.toLowerCase()!=='post')return;
    setTimeout(function(){$$('button[type=submit]',f).forEach(function(b){b.disabled=true;});},0);
});
})();
