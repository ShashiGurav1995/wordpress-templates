const courses=JSON.parse($('#owned').textContent);
const editor=$('#editor'),library=$('#library');
const esc=value=>String(value??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const field=(name,label,value,max=80)=>`<label>${label}<input required maxlength="${max}" name="${name}" value="${esc(value)}"></label>`;
function lessonRow(lesson={}){
    return `<section class="panel lesson-editor">
    <div class="row"><h3>Lesson</h3><button class="link" data-drop type="button">Remove lesson</button></div>
    ${field('title','Lesson title',lesson.title)}
    ${field('tip','Practice instructions',lesson.tip,400)}
    <label class="check"><input name="plus" type="checkbox" ${lesson.plus?'checked':''}> Plus access only</label>
    ${(lesson.words||[{},{},{}]).map(w=>`<div class="trio">${field('term','Native script',w.term)}${field('sound','Pronunciation',w.sound)}${field('meaning','English meaning',w.meaning)}</div>`).join('')}</section>`;
}
function editCourse(course={}){
    library.hidden=true;editor.hidden=false;
    editor.innerHTML=`<form><div class="panel setup"><h2>${course.id?'Edit course':'Create a course'}</h2>
        <div class="trio">${field('name','Language name',course.name)}${field('native','Native name',course.native)}${field('lang','Language code (e.g. hi)',course.lang,3)}</div>
        ${field('region','Region',course.region)}${field('desc','Course description',course.desc,400)}
        <label>Illustration<select name="art">${['Hawa Mahal','Temple tower','Victoria Memorial','Gateway of India','Golden Temple','Charminar','Houseboat','Mysore Palace'].map((place,i)=>`<option value="${i}" ${i===course.art?'selected':''}>${place}</option>`).join('')}</select></label>
        <p>Keep the first lesson free. Each set of three phrases becomes a quiz. Changing a phrase resets progress for that lesson.</p>
    </div><div id="units">${(course.lessons||[{}]).map(lessonRow).join('')}</div>
    <button type="button" id="add" class="link">+ Add lesson</button><p role="alert" class="error"></p>
    <div class="actions"><button class="button">Publish course</button><button class="link" id="cancel" type="button">Cancel</button></div></form>`;
    $('#cancel').onclick=()=>{editor.hidden=true;library.hidden=false;};
    $('#add').onclick=()=>{$('#units').insertAdjacentHTML('beforeend',lessonRow());$('#units').lastElementChild.scrollIntoView();};
    $('#units').onclick=e=>{
        if(!e.target.closest('[data-drop]'))return;
        if($('#units').children.length===1){notify('A course needs at least one lesson.');return;}
        e.target.closest('section').remove();
    };
    bind($('form',editor),async values=>{
        const {name,native,lang,region,desc,art}=values;
        const lessons=$$('.lesson-editor',editor).map(box=>({
            title:$('[name=title]',box).value,tip:$('[name=tip]',box).value,plus:$('[name=plus]',box).checked,
            words:$$('.trio',box).map(row=>Object.fromEntries($$('input',row).map(input=>[input.name,input.value])))
        }));
        const result=await api('save',{id:course.id||'',data:JSON.stringify({name,native,lang,region,desc,art,lessons})});
        location.assign(result.url);
    });
}
$('#new-course').onclick=()=>editCourse();
$$('[data-edit]').forEach(button=>button.onclick=()=>editCourse(courses[button.dataset.edit]));
$$('[data-remove]').forEach(button=>button.onclick=async()=>{
    const course=courses[button.dataset.remove];
    if(!confirm('Move '+course.name+' to the trash? This removes it from the catalogue.'))return;
    try{await api('remove',{id:course.id});location.reload();}catch(err){notify(err.message);}
});
