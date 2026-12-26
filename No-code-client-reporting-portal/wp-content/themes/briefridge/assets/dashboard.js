const app=$('#app');
const dialog=$('#dialog');
const demo=['demo','home'].includes(RIDGE.page);
const h=escapeHTML;
const formats={number:'Number',usd:'USD ($)',percent:'Percent (%)'};
const colors=['#2967ff','#8b55f7','#05b58a','#ff9244','#ec588e','#287d98','#c59826','#567190'];
const number=(value,unit='number')=>(unit==='usd'?'$':'')+Number(value).toLocaleString('en-US',{maximumFractionDigits:2})+(unit==='percent'?'%':'');
const date=stamp=>new Date(Number(stamp)*1000).toLocaleDateString('en-US',{month:'short',day:'numeric',year:'numeric'});
const now=()=>Math.floor(Date.now()/1000);
const timeRanges=['Last 30 days','Last 14 days','Last 7 days'];
const samples=[
    ['Northstar','Marketing overview','marketing',[
        ['Total revenue','usd',75020,84320],['Visitors','number',40212,48294],['Conversions','number',2520,2847],['Conversion rate','percent',5.41,5.89]
    ],'Revenue and conversions grew over the reporting period. Organic search brought the largest share of visits.'],
    ['Evergreen','Sales performance','sales',[
        ['Pipeline','usd',147000,165000],['New leads','number',376,485],['Deals won','number',110,132],['Win rate','percent',18.2,20.1]
    ],'Referrals accounted for most new business. The team closed more deals than at the beginning of the period.'],
    ['Forma Goods','Store overview','commerce',[
        ['Sales','usd',42200,53900],['Orders','number',840,980],['Order value','usd',50.24,55],['Repeat buyers','percent',19,22]
    ],'Order volume increased, and returning shoppers made up a larger share of total orders.']
];
function demoData(){
    const reports=samples.map(([client,title,type,rows,summary],index)=>({
        id:String(index+1),client,title,type,summary,period:timeRanges[0],updated:now()-index*86400,revision:1,
        url:RIDGE.routes.demo+'?sample='+type,
        metrics:rows.map(([label,unit,start,end],k)=>{
            const values=Array.from({length:30},(_,i)=>{
                const ratio=i===0?0:i===29?1:(i/29)+.14*Math.sin(i*1.23+k*2)+.085*Math.cos(i*2.5+index+k)+.12*Math.sin(i*.53+k*3);
                return Number((start+(end-start)*ratio).toFixed(unit==='percent'?2:0));
            });
            return {label,unit,values};
        })
    }));
    return {name:'Orbit Studio',user:'Olivia Mason',role:'Owner',reports,subscription:{plan:'studio',cycle:'monthly',state:'preview'},
        events:[{id:1,message:'Marketing overview is ready to share.',happened:now()}],seen:0};
}
let uid=0;
function curve(values,color,large=false){
    const width=large?600:180,height=large?164:48;
    const min=Math.min(...values),max=Math.max(...values);
    const points=values.map((v,i)=>[i*width/(values.length-1),min===max?height/2:height-4-(v-min)/(max-min)*(height-9)]);
    let path='M'+points[0].join(' ');
    for(let i=1;i<points.length;i++){
        const [x,y]=points[i], [px,py]=points[i-1];
        const offset=(x-px)*.44;
        path+=' C'+(px+offset)+' '+py+' '+(x-offset)+' '+y+' '+x+' '+y;
    }
    const id='fill-'+(++uid);
    return `<svg class="chart" viewBox="0 0 ${width} ${height}" preserveAspectRatio="none" aria-hidden="true">
    <defs><linearGradient id="${id}" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="${color}" stop-opacity=".22"/><stop offset="1" stop-color="${color}" stop-opacity=".01"/></linearGradient></defs>
    <path d="${path} V${height} H0 Z" fill="url(#${id})"/>
    <path class="chart-line" d="${path}" pathLength="1" fill="none" stroke="${color}" stroke-width="${large?2.6:2}" vector-effect="non-scaling-stroke" stroke-linecap="round"/></svg>`;
}
function stats(metrics){
    return `<div class="stats">${metrics.map(({label,unit,values},i)=>{
        const initial=values[0],latest=values.at(-1);
        const diff=initial?(latest-initial)/Math.abs(initial)*100:null;
        const trend=diff===null?'':`<span class="delta ${diff<0?'negative':''}">${icon(diff<0?'trending-down':'trending-up')}${number(Math.abs(+diff.toFixed(1)))}%</span>`;
        return `<article class="stat box"><span>${h(label)}</span><div class="stat-value"><strong>${number(latest,unit)}</strong>${trend}</div>${curve(values,colors[i])}</article>`;
    }).join('')}</div>`;
}
function detailChart(metric,index=0){
    const {label,unit,values}=metric;
    const low=Math.min(...values),high=Math.max(...values);
    return `<article class="box graph"><h3>${h(label)} trend</h3><div class="plot"><div class="axis">
        ${[high,(high+low)/2,low].map(n=>`<span>${number(n,unit)}</span>`).join('')}</div>
        <div class="lines">${curve(values,colors[index],true)}</div></div><div class="axis-x"><span>Start</span><span>Latest</span></div></article>`;
}
function donut(type){
    const labels=type==='sales'?['Referral','Outbound','Inbound','Other']:type==='commerce'?['Direct','Social','Organic','Other']:['Organic search','Direct','Social','Referral'];
    return `<article class="box sources"><h3>${type==='sales'?'Lead sources':'Traffic sources'}</h3><div><div class="ring" aria-hidden="true"></div><div class="legend">${labels.map((label,i)=>`<div><i style="background:${colors[i]}"></i>${label}<b>${[42,28,18,12][i]}%</b></div>`).join('')}</div></div></article>`;
}
function graphContent(report){
    const metrics=report.metrics;
    return stats(metrics)+`<div class="graphs ${report.type?'sample-graph':''}">${detailChart(metrics[0])}${report.type?donut(report.type):''}</div>`+
        (report.summary?`<article class="box summary"><h3>Summary</h3><p>${h(report.summary)}</p></article>`:'')+
        `<details class="box raw"><summary>View measurements ${icon('chevron-down')}</summary>
        ${metrics.map(m=>`<p><strong>${h(m.label)}</strong> · ${m.values.map(n=>number(n,m.unit)).join(' → ')}</p>`).join('')}</details>`;
}
function modal(title,body,action,submit){
    dialog.innerHTML=`<div class="row"><h2 id="dialog-title">${h(title)}</h2><button class="icon-btn" aria-label="Close" data-dismiss>${icon('x')}</button></div>
    ${action?`<form>${body}<p class="error" role="alert"></p><button class="button">${action}</button></form>`:body}`;
    $('[data-dismiss]',dialog).onclick=()=>dialog.close();
    if(action)bindForm($('form',dialog),submit);
    if(!dialog.open)dialog.showModal();
    dialog.scrollTop=0;
}
function publicView(name,report){
    app.innerHTML=`<article class="client-report"><div class="row"><div class="overline">${h(name)}</div><button class="soft" data-print>${icon('download')} Print / PDF</button></div>
        <h1>${h(report.title)}</h1><p>${h(report.client)} · ${h(report.period)} · Updated ${date(report.updated)}</p>
        ${graphContent(report)}</article>`;
    $('[data-print]').onclick=()=>window.print();
}
function reportError(err){
    app.innerHTML=`<div class="empty"><h2>Unable to open portal</h2><p>${h(err.message)}</p><a class="button" href="${h(RIDGE.home)}">Return home</a></div>`;
}
if(app){
    if(RIDGE.page==='report'){
        const key=params.get('key');
        if(key) api('public',{key}).then(d=>publicView(d.name,d.report)).catch(reportError);
        else reportError(new Error('Open the complete report link shared by your workspace.'));
    }else dashboard().catch(reportError);
}

async function dashboard(){
    let data=demo?demoData():await api('load');
    let active=data.reports.find(r=>r.type===params.get('sample'))?.id || data.reports[0]?.id;
    const owner=()=>data.role==='Owner';
    const editor=()=>data.role!=='Viewer';
    let tab=owner() && !demo && params.has('plan') && params.get('plan')!=='free'?'Billing':'Overview';
    let range=0;
    let pending=false;
    const find=id=>data.reports.find(r=>String(r.id)===String(id));
    const initials=name=>name.trim().split(/\s+/).slice(0,2).map(x=>x[0]).join('').toUpperCase();
    function render(){
        const report=find(active) || data.reports[0];
        if(report)active=report.id;
        const links=[['Overview','layout-dashboard'],['Reports','file-text'],['Clients','users']];
        if(editor())links.push(['Templates','panels-top-left']);
        const group=[['Alerts','bell']];
        if(owner()&&!demo)group.push(['Team','users'],['Billing','credit-card']);
        const menu=items=>items.map(([t,i])=>`<button data-tab="${t}" aria-pressed="${tab===t}">${icon(i)}${t}${t==='Alerts'&&data.events.some(e=>Number(e.id)>data.seen)?'<b class="dot"></b>':''}</button>`).join('');
        app.innerHTML=`<div class="shell">
            <aside class="sidebar">
            <button class="org" data-org><span class="org-icon">${demo?'<i></i>':h(initials(data.name))}</span><strong>${h(data.name)}</strong>${icon('chevrons-up-down')}</button>
            <div class="side-links">${menu(links)}<hr>${menu(group)}</div>
            <div class="profile">${demo?`<img src="${RIDGE.assets}avatar.jpg" alt="">`:`<span class="org-icon">${h(initials(data.user))}</span>`}<div><b>${h(data.user)}</b><small>${h(data.role)}</small></div></div>
            </aside>
            <div class="work" id="work"></div></div>`;
        if(tab==='Overview') overview(report);
        else if(tab==='Reports') reports();
        else if(tab==='Clients') clients();
        else if(tab==='Templates') templates();
        else if(tab==='Alerts') alerts();
        else if(tab==='Team') team();
        else if(tab==='Billing') billing();
    }
    function head(title,tools=''){
        return `<div class="row work-head"><h2>${h(title)}</h2><div class="tools">${tools}</div></div>`;
    }
    function empty(){
        return `<div class="box empty">${icon('chart-no-axes-combined')}<h3>${editor()?'Create your first report':'No published reports yet'}</h3>
            <p>${editor()?'Start with a template or add your own metrics.':'Reports will appear here when an editor publishes them.'}</p>
            ${editor()?'<button class="primary" data-new>New report</button> <button class="soft" data-tab="Templates">Browse templates</button>':''}</div>`;
    }
    function overview(report){
        if(!report){$('#work').innerHTML=head('Overview')+empty();return;}
        const tools=report.type?`<label class="soft range">${icon('calendar-days')}${timeRanges[range]} ${icon('chevron-down')}
            <select id="period" aria-label="Time period">${timeRanges.map((r,i)=>`<option value="${i}" ${range===i?'selected':''}>${r}</option>`).join('')}</select></label>`:`<span class="period">${h(report.period)}</span>`;
        const edit=!report.type&&editor()?`<button class="soft" data-edit="${report.id}">${icon('pen-line')} Edit</button>`:'';
        const share=report.url ? `<button class="primary" data-share="${report.id}">${icon('share-2')} Share</button>`:editor()?`<button class="primary" data-publish="${report.id}">Publish</button>`:'';
        const selected=report.type?{...report,metrics:report.metrics.map(m=>({...m,values:m.values.slice(-[30,14,7][range])}))}:report;
        $('#work').innerHTML=head(report.title,tools+edit+share)+
            (!report.type?`<p class="small-note">${h(report.client)} · ${report.url?'Published':'Draft'}</p>`:'')+graphContent(selected);
        if($('#period'))$('#period').onchange=e=>{range=Number(e.target.value);overview(report);};
    }
    const createButton=()=>editor()?`<button class="primary" data-new>${icon('plus')} New report</button>`:'';
    function reportRows(rows){
        return rows.map(r=>`<article class="box row record">
            <button class="record-title" data-open="${r.id}"><strong>${h(r.title)}</strong>
            <small>${h(r.client)} · ${h(r.period)} · ${r.url?'Published':'Draft'}</small></button>
            <div class="tools">${editor()?`<button class="soft" data-edit="${r.id}">Edit</button>`:''}
            ${r.url?`<button class="soft" data-share="${r.id}">Share</button>`:''}
            ${editor()?`<button class="soft" data-${r.url?'revoke':'publish'}="${r.id}">${r.url?'Revoke':'Publish'}</button>
            <button class="icon-btn" aria-label="Delete ${h(r.title)}" data-delete="${r.id}">${icon('trash-2')}</button>`:''}</div></article>`).join('');
    }
    function reports(){
        $('#work').innerHTML=head('Reports',createButton())+(data.reports.length?reportRows(data.reports):empty());
    }
    function clients(){
        const names=[...new Set(data.reports.map(r=>r.client))];
        $('#work').innerHTML=head('Clients',createButton())+(names.map(c=>`<h3 class="group-title">${h(c)}</h3>${reportRows(data.reports.filter(r=>r.client===c))}`).join('')||empty());
    }
    function templates(){
        $('#work').innerHTML=head('Report templates')+'<p>Choose a starting point. Replace the example figures before publishing.</p>'+
            demoData().reports.map((r,i)=>`<div class="row box record"><div><strong>${h(r.title)}</strong><small>${r.metrics.map(m=>h(m.label)).join(' · ')}</small></div>
            <button class="soft" data-template="${i}">Use template</button></div>`).join('');
    }
    function alerts(){
        $('#work').innerHTML=head('Workspace alerts')+data.events.map(e=>`<div class="row box record"><span>${h(e.message)}</span><small>${date(e.happened)}</small></div>`).join('');
    }
    function team(){
        $('#work').innerHTML=head('Team','<button class="primary" data-invite>Invite member</button>')+
            '<p>Editors manage all reports. Viewers can open every published report. Send a report link for single-client access.</p>'+
            data.team.map(person=>`<div class="row box record"><div><strong>${h(person.name)}</strong><small>${h(person.email)}</small></div>
            ${person.role==='Owner'?'<b>Owner</b>':`<div class="tools"><button class="soft" data-role="${person.id}">${person.role} · Edit</button>
            <button class="soft" data-remove="${person.id}">Remove</button></div>`}</div>`).join('');
    }
    function billing(){
        const current=data.subscription;
        $('#work').innerHTML=head('Billing')+`<p>Current plan · ${RIDGE.plans[current.plan].name} (${current.state==='free'?'free':current.cycle+' preview'}). No payments are taken during preview.</p>
        <div class="cycle"><button data-cycle="monthly">Monthly</button><button data-cycle="yearly">Yearly</button></div>
        <div class="columns">${Object.entries(RIDGE.plans).map(([slug,p])=>`<div class="box"><h3>${p.name}</h3>
            <div class="price" data-monthly="${p.monthly}" data-yearly="${p.yearly}"></div><p>${p.reports} reports · ${p.seats} seats</p>
            <button class="primary" data-plan="${slug}">${slug==='free'?'Choose Free':'Preview '+p.name}</button></div>`).join('')}</div>`;
        updatePrices(cycle);
    }
    function exampleSave(op,values){
        const report=find(values.id);
        if(op==='save'){
            const saved={...values,updated:now(),id:report?.id||String(Date.now()),url:report?.type?'':report?.url||''};
            data.reports=[saved,...data.reports.filter(r=>r!==report)];
            active=saved.id;
        }else if(op==='delete')data.reports=data.reports.filter(r=>r!==report);
        else if(op==='revoke')report.url='';
        else if(op==='publish')report.url=report.type?RIDGE.routes.demo+'?sample='+report.type:'#preview';
        data.events.unshift({id:Date.now(),message:'Demo reports updated.',happened:now()});
    }
    async function save(op,values,message){
        if(pending)return;
        pending=true;
        try{
            if(demo)exampleSave(op,values);
            else{
                const result=await api(op,op==='save'?{...values,metrics:JSON.stringify(values.metrics)}:values);
                if(result.checkout){location.assign(result.checkout);return;}
                if(op==='save')active=values.id||result.reports.find(row=>!find(row.id))?.id;
                data=result;
            }
            if(op==='save'){tab='Overview';range=0;}
            dialog.close();render();toast(message);
            if(op==='publish')share(find(values.id));
        }finally{pending=false;}
    }
    function metricRow(metric={}){
        return `<div class="metric-row"><label>Metric name<input name="metric" required maxlength="60" placeholder="Revenue" value="${h(metric.label)}"></label>
            <label>Format<select name="unit">${Object.entries(formats).map(([key,label])=>`<option value="${key}" ${metric.unit===key?'selected':''}>${label}</option>`).join('')}</select></label>
            <button type="button" class="icon-btn" aria-label="Remove metric">${icon('trash-2')}</button>
            <label>Values, oldest to newest<textarea name="values" rows="2" required placeholder="2100, 2400, 3100">${h(metric.values?.join(', '))}</textarea></label></div>`;
    }
    function edit(report={},template=false){
        const existing=report.id&&!template;
        modal(existing?'Edit report':'New report',`<label>Report title<input name="title" required maxlength="120" value="${h(report.title)}" placeholder="Monthly performance"></label>
            <div class="pair"><label>Client name<input name="client" required maxlength="100" value="${template?'':h(report.client)}"></label>
            <label>Reporting period<input name="period" required maxlength="80" placeholder="April 2026" value="${h(report.period)}"></label></div>
            <label>Summary<textarea name="summary" rows="2" maxlength="3000">${template?'':h(report.summary)}</textarea></label>
            <p>Paste 2–52 values per metric, separated by commas or spaces. Use plain numbers without currency symbols or thousands separators.</p>
            <div id="metrics">${(report.metrics||[{}]).map(metricRow).join('')}</div>
            <button class="text-link" type="button" id="add-metric">+ Add metric</button>
            ${existing&&report.url?'<p>Saving updates the published report immediately.</p>':''}`,
            existing?'Save changes':'Save draft',async values=>{
                const metrics=$$('.metric-row',dialog).map(el=>{
                    const raw=$('textarea',el).value.trim().split(/[,;\s]+/);
                    if(raw.length<2||raw.length>52||raw.some(n=>!n||!Number.isFinite(Number(n))))throw Error('Enter 2–52 valid numbers for each metric.');
                    return {label:$('input',el).value.trim(),unit:$('select',el).value,values:raw.map(Number)};
                });
                const {title,client,period,summary}=values;
                if(![title,client,period,...metrics.map(m=>m.label)].every(s=>s.trim()))throw Error('Fill in the report and metric names.');
                await save('save',{title,client,period,summary,metrics,id:existing?report.id:'',revision:existing?report.revision:0},'Report saved');
            });
        const box=$('#metrics');
        box.onclick=e=>{
            const remove=e.target.closest('button');
            if(!remove)return;
            if(box.children.length>1)remove.closest('.metric-row').remove();
            else $('.error',dialog).textContent='Keep at least one metric.';
        };
        $('#add-metric').onclick=()=>{
            if(box.children.length>=8){$('.error',dialog).textContent='Up to eight metrics per report.';return;}
            box.insertAdjacentHTML('beforeend',metricRow());
            $('input',box.lastElementChild).focus();
        };
    }
    function linkDialog(title,text,url){
        modal(title,`<p>${h(text)}</p><input aria-label="Shareable link" readonly value="${h(url)}">
            <a class="text-link" target="_blank" rel="noopener noreferrer" href="${h(url)}">Open link ${icon('external-link')}</a>`,'Copy link',async()=>{
                const input=$('input',dialog);
                input.select();
                try{await navigator.clipboard.writeText(url);}
                catch{if(!document.execCommand('copy'))throw Error('Copy the highlighted address.');}
                dialog.close();toast('Link copied');
            });
    }
    function share(report){
        if(demo&&!report.type){
            modal('Client preview',`<p>Demo edits stay in this tab. Create a workspace to share a real report.</p><h3>${h(report.title)}</h3>${stats(report.metrics)}
            <a class="button" href="${RIDGE.logged?RIDGE.routes.dashboard:RIDGE.routes.signup}">Open workspace</a>`);
        }else linkDialog(demo?'Share sample dashboard':'Share report',demo?'This link opens the interactive example with its original data.':'Anyone with this link can read this report. Revoke access from Reports.',report.url);
    }
    const roles=current=>['Viewer','Editor'].map(r=>`<option ${current===r?'selected':''}>${r}</option>`).join('');
    app.addEventListener('click',async event=>{
        const button=event.target.closest('button');
        if(!button||pending)return;
        const d=button.dataset;
        try{
            if(d.tab){
                tab=d.tab;
                if(!demo && ['Reports','Clients','Team','Overview'].includes(tab)) data=await api('load');
                if(!owner()&&['Team','Billing'].includes(tab))tab='Overview';
                if(!editor()&&tab==='Templates')tab='Overview';
                if(tab==='Alerts'){
                    const id=data.events[0]?.id||0;
                    if(!demo) Object.assign(data,await api('seen',{id}));
                    else data.seen=id;
                }
                render();
            }
            if(d.open){active=d.open;range=0;tab='Overview';render();}
            if(d.org!==undefined){
                if(owner()&&!demo)modal('Workspace settings',`<label>Workspace name<input name="workspace" required maxlength="80" value="${h(data.name)}"></label><p>This name appears on published reports.</p>`,'Save name',v=>save('rename',v,'Workspace renamed'));
                else modal('Workspace',`<p>${h(data.name)} · ${h(data.role)}</p>${demo?'<p>This is a sample workspace. Edits are temporary.</p>':''}<a href="${RIDGE.logged?RIDGE.routes.dashboard:RIDGE.routes.signup}" class="text-link">${RIDGE.logged?'My dashboard':'Create a workspace'}</a>`);
            }
            if(d.new!==undefined)edit();
            if(d.template!==undefined)edit(demoData().reports[Number(d.template)],true);
            if(d.edit)edit(find(d.edit));
            if(d.share)share(find(d.share));
            for(const op of ['publish','revoke','delete']){
                if(!d[op])continue;
                const r=find(d[op]);
                const label={publish:'Publish report',revoke:'Revoke link',delete:'Delete report'}[op];
                const text={publish:'Anyone with the link will be able to read this report.',revoke:'The current link will stop working. Publishing again generates a new link.',delete:'This permanently removes the report and any shared link.'}[op];
                modal(label+'?',`<p><strong>${h(r.title)}</strong></p><p>${demo?'This change affects only the demo in this tab.':text}</p>`,label,
                    ()=>save(op,{id:r.id,revision:r.revision},{publish:'Report published',revoke:'Link revoked',delete:'Report deleted'}[op]));
            }
            if(d.invite!==undefined)modal('Invite a teammate',`<label>Email address<input type="email" name="email" required></label><label>Role<select name="role">${roles()}</select></label>
                <p>Share the invitation privately. The invited email must be new to Briefridge.</p>`,'Create invitation',async v=>{
                    const url=await api('invite',v);
                    linkDialog('Invitation ready','Send this 48-hour invitation to '+v.email+' to join as '+v.role+'.',url);
                });
            if(d.role){
                const person=data.team.find(m=>String(m.id)===d.role);
                modal('Change role',`<label>${h(person.name)}<select name="role">${roles(person.role)}</select></label>`,'Save role',v=>save('role',{id:d.role,...v},'Role updated'));
            }
            if(d.remove)modal('Remove member?','<p>They will lose access to this workspace.</p>','Remove member',()=>save('remove',{id:d.remove},'Team updated'));
            if(d.cycle)updatePrices(d.cycle);
            if(d.plan)modal('Choose '+RIDGE.plans[d.plan].name,`<p>Apply this ${cycle} plan to your workspace? This is a preview and you will not be charged.</p>`,
                'Confirm plan',()=>save('billing',{cycle,plan:d.plan},'Plan updated'));
        }catch(err){toast(err.message);}
    });
    if(!params.has('cycle')&&data.subscription)cycle=data.subscription.cycle;
    render();
    if(tab==='Billing'&&Object.hasOwn(RIDGE.plans,params.get('plan'))&&params.get('plan')!=='free'){
        $('[data-plan="'+params.get('plan')+'"]').click();
        history.replaceState(null,'',RIDGE.routes.dashboard);
    }
    if($('#reset'))$('#reset').onclick=()=>location.reload();
    if(!demo){
        const interval=setInterval(async()=>{
            if(document.hidden||dialog.open||pending)return;
            try{
                const old=Number(data.events[0]?.id||0);
                const updates=await api('poll');
                if(pending||dialog.open)return;
                if(Number(updates.events[0]?.id||0)>old){
                    data=await api('load');
                    if(!owner()&&['Team','Billing'].includes(tab)||!editor()&&tab==='Templates')tab='Overview';
                    toast(data.events[0].message);render();
                }
            }catch(err){toast(err.message);}
        },15000);
        window.addEventListener('pagehide',()=>clearInterval(interval),{once:true});
        window.addEventListener('pageshow',e=>{if(e.persisted)location.reload();});
    }
}
