(() => {
'use strict';
const root=document.querySelector('#preview');
if(!root) return;
const $=s=>root.querySelector(s);
const branch=$('#branch'), period=$('#period'), body=$('.demo-body');
const names=['Downtown','West End','Riverside','North Park','Hillcrest','Oak Street','Waterfront','Old Town','Lakeside','East Village','Broadway','Southbank','Central','Parkside','Meadow Lane','Midtown','Maple Grove','Harbor Point','The Heights','Willow Creek','Greenwood','Union Square','High Street','Westfield'];
const incidents=['Replace front light','Cold display needs service','Missing price labels','Receipt printer jam','Restock paper bags','Damaged window decal'];
const people=['Alex Morgan','Daniel Park','Mia Harper','Theo Garcia','Maya Brooks','Leo Davis'];
const tasks=['Inspect the entrance','Check the sales floor','Test the payment terminal','Confirm opening stock'];
const sites=names.map((name,i)=>{
    branch.add(new Option(name,i));
    return {name,id:i,issue:i%2===0,done:[true,true,i%2===1,false]};
});
let view='Overview';
const colors=['#7650fb','#10b486','#ff8246','#4388fa'];
const patterns=[
    [5,5,8,7,13,11,16,16,21,20,24],
    [8,12,9,15,14,19,13,15,22,20,26],
    [21,17,19,11,15,14,19,12,14,9,6],
    [6,13,11,17,12,14,21,16,22,20,26]
];
function spark(i,offset){
    const line=patterns[i].map((v,n)=>n*8+','+(29-v+(n%3-1)*offset)).join(' ');
    return '<svg viewBox="0 0 80 32" aria-hidden="true"><defs><linearGradient id="spark'+i+'" x2="0" y2="1"><stop stop-color="'+colors[i]+'" stop-opacity=".26"/><stop offset="1" stop-color="'+colors[i]+'" stop-opacity="0"/></linearGradient></defs><polygon fill="url(#spark'+i+')" points="0,32 '+line+' 80,32"/><polyline points="'+line+'" fill="none" stroke="'+colors[i]+'" stroke-linejoin="round" stroke-width="2.1"/></svg>';
}
const block=(title,content,tab)=>'<section class="demo-panel"><div class="bar"><h3>'+title+'</h3>'+(tab?'<button data-view="'+tab+'">View all →</button>':'')+'</div>'+content+'</section>';
function trend(days,offset){
    const values=[80,82,81,86,85,88,91,87,89,94,93,96,95,98].map((v,i)=>v-offset+(i%3)*(days===7?0:1));
    const path=values.map((v,i)=>[i*30,150-(v-70)*4.7]);
    let d='M'+path[0];
    for(let i=1;i<path.length;i++){
        const [x,y]=path[i],last=path[i-1];
        d+=' C'+(x-16)+' '+last[1]+','+(x-14)+' '+y+','+x+' '+y;
    }
    const daysList=Array.from({length:5},(_,i)=>{
        let date=new Date();date.setDate(date.getDate()-Math.round((days-1)*(4-i)/4));return date.toLocaleDateString('en-US',{month:'short',day:'numeric'});
    });
    return '<div class="trend"><div><span>100%</span><span>90%</span><span>80%</span><span>70%</span></div><svg role="img" aria-label="Illustrative completion trend" preserveAspectRatio="none" viewBox="0 0 390 150"><defs><linearGradient id="shade" x2="0" y2="1"><stop stop-color="#754cff" stop-opacity=".26"/><stop offset="1" stop-color="#754cff" stop-opacity=".015"/></linearGradient></defs><path d="M0 9H390 M0 56H390 M0 103H390 M0 150H390" stroke="#eae9ef" stroke-dasharray="5 4"/><path d="'+d+' L390 150H0Z" fill="url(#shade)"/><path class="plot" d="'+d+'" stroke="#7852fc" stroke-width="3" fill="none"/></svg></div><div class="dates bar">'+daysList.map(day=>'<span>'+day+'</span>').join('')+'</div>';
}
function render(){
    const id=Number(branch.value),days=Number(period.value);
    const scope=id<0?sites:[sites[id]];
    const offset=(id+1)%5+({7:0,30:2,90:4})[days];
    const flags=scope.filter(s=>s.issue);
    const issues=flags.length+(id<0?({7:0,30:3,90:5})[days]:0);
    const completed=scope.filter(s=>s.done.every(Boolean)).length;
    const data=[scope.length,Math.min(100,94-offset+completed)+'%',issues,Math.min(100,96-offset+completed)+'%'];
    const delta=[id===-1?'+2':'0','↑ '+(5+offset)+'%','↓ 3','↑ '+(2+offset)+'%'];
    const label=['locations','completion','issues','compliance'];
    $('#desk-title').textContent=view==='Overview'?'Operations overview':view;
    $('#issue-total').textContent=issues;
    root.querySelectorAll('aside button').forEach(b=>b.classList.toggle('chosen',b.dataset.view===view));
    root.querySelectorAll('.metric').forEach((m,i)=>{
        m.querySelector('strong').textContent=data[i];
        m.querySelector('.spark').innerHTML=spark(i,offset%4);
        m.querySelector('small').innerHTML='<b>'+delta[i]+'</b> vs last '+days+' days';
        m.setAttribute('aria-label',label[i]+': '+data[i]+'. Open '+m.dataset.view);
    });
    const row=(s,extra='')=>'<button class="sample-row" data-store="'+s.id+'"><span><i class="mini m'+(s.id%4)+'">'+s.name[0]+'</i>'+s.name+'</span><strong>'+ (extra || Math.min(100,99-(s.id*3)%13-offset)+'%')+'</strong></button>';
    const rows=scope.map(s=>row(s));
    if(view==='Overview'){
        body.innerHTML=block('Task completion trend',trend(days,offset),'Reports')+block('Location performance',rows.slice(0,4).join(''),'Locations');
    }
    if(view==='Locations') body.innerHTML=block('Location performance',rows.join(''));
    if(view==='Reports')body.innerHTML=block('Task completion · Last '+days+' days',trend(days,offset));
    if(view==='Team')body.innerHTML=block('Network team',people.map((p,i)=>'<div class="sample-row">'+p+'<strong>'+(['Owner','Manager'][i]||'Location lead')+'</strong></div>').join(''));
    if(view==='Alerts'||view==='Issues'){
        const list=flags.map(s=>row(s,incidents[(s.id/2)%6]));
        if(id===-1)for(let n=0;n<issues-flags.length;n++) list.push(row(sites[n*2+1],incidents[(n+2)%6]));
        body.innerHTML=block(view==='Issues'?'Issues needing attention':'Issue alerts',list.join('')||'<p>No open issues in this location.</p>');
    }
    if(view==='Checklists'){
        const s=scope[0];
        body.innerHTML=block('Opening checklist · '+s.name,tasks.map((t,i)=>'<label class="sample-task"><input type="checkbox" data-task="'+i+'" '+(s.done[i]?'checked':'')+'>'+t+'</label>').join('')+'<button class="mini-btn" data-issue>'+ (s.issue?'Resolve issue':'Flag an issue')+'</button>');
    }
    body.classList.toggle('single',view!=='Overview');
}
root.addEventListener('click',e=>{
    const btn=e.target.closest('button');
    if(!btn) return;
    if(btn.dataset.view) view=btn.dataset.view;
    if(btn.hasAttribute('data-store')){branch.value=btn.dataset.store;view='Checklists'}
    if(btn.hasAttribute('data-issue')){
        const s=sites[Math.max(0,+branch.value)]; s.issue=!s.issue;
    }
    render();
});
root.addEventListener('change',e=>{
    const idx=e.target.dataset.task;
    if(idx!==undefined)sites[Math.max(0,+branch.value)].done[idx]=e.target.checked;
    render();
    if(idx!==undefined)$('[data-task="'+idx+'"]').focus({preventScroll:true});
});
render();
})();
