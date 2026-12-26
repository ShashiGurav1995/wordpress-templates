(() => {
    const stage = document.querySelector('.stage');
    if (!stage) return;
    const canvas=stage.querySelector('canvas'), ctx=canvas.getContext('2d');
    ctx.scale(2,2);
    const tau=2*Math.PI, rad=Math.PI/180, g=9.81;
    const reduce=matchMedia('(prefers-reduced-motion: reduce)');
    const blue='#5042c4', ink='#252445', gold='#ffad1d';
    function fill(color){ctx.fillStyle=color;ctx.fill();}
    function disk(x,y,r,color){
        ctx.beginPath();ctx.arc(x,y,r,0,tau);fill(color);
    }
    function ball(x,y,r,bright,dark){
        const grad=ctx.createRadialGradient(x-r*.35,y-r*.43,r*.04,x,y,r);
        grad.addColorStop(0,bright);grad.addColorStop(1,dark);
        disk(x,y,r,grad);
    }
    function line(x,y,x2,y2,color,width=3){
        ctx.beginPath();ctx.moveTo(x,y);ctx.lineTo(x2,y2);ctx.strokeStyle=color;
        ctx.lineWidth=width;ctx.lineCap='round';ctx.stroke();
    }
    function shape(points,color){
        ctx.beginPath();
        points.forEach(([x,y],i)=>i?ctx.lineTo(x,y):ctx.moveTo(x,y));
        ctx.closePath();fill(color);
    }
    function rect(x,y,w,h,color,r=10){
        ctx.beginPath();ctx.roundRect(x,y,w,h,r);fill(color);
    }
    function background(top,bottom){
        const gradient=ctx.createLinearGradient(0,0,0,320);
        gradient.addColorStop(0,top);gradient.addColorStop(1,bottom);
        ctx.fillStyle=gradient;ctx.fillRect(0,0,600,320);
    }
    function stars(){
        for(let i=0;i<50;i++) disk((i*317)%600,(i*97+15)%320,i%4===0?1.9:1,'#ffffff99');
    }
    function cloud(x,y){
        disk(x,y-8,24,'#ffffffc9');rect(x-46,y-12,95,26,'#ffffffda',13);
    }
    const models={
        volcano:{
            controls:[['Acid',1,10,1,3,' units'],['Baking soda',1,10,1,5,' units']],
            measure:(a,b)=>Math.min(a,b)+' gas units',
            draw(a,b,t){
                const gas=Math.min(a,b);
                background('#ffd5ad','#fff2cb');cloud(108,72);cloud(480,109);
                ball(410,481,239,'#a6d8a1','#78bf83');ball(128,434,192,'#7ccc98','#4aa286');
                rect(0,276,600,64,'#56ac95',0);
                shape([[73,285],[185,221],[250,155],[350,155],[419,227],[526,285]],'#ac593c');
                shape([[73,285],[185,221],[250,155],[288,155],[204,285]],'#d97748');
                shape([[288,155],[303,155],[365,285],[260,285]],'#924633');
                shape([[190,216],[250,155],[350,155],[410,216],[342,189],[337,217],[302,178],[251,212],[260,183]],'#ff7030');
                rect(245,148,110,16,'#ffb02f');
                for(let i=0;i<12;i++)disk(251+i*9,151+Math.sin(i)*3,10,'#fff4d3');
                if(t!==null){
                    for(let i=0;i<gas*6;i++){
                        const u=(i*.618+t*.75)%1;
                        const x=300+Math.sin(i*34)*(15+u*85);
                        const y=148-(34+9*gas)*4*u*(1-u)*(.55+.45*((i%7)/6));
                        ball(x,y,4+(i%6),'#fffdf3',i%2?'#ff792b':'#ffc354');
                    }
                }
            }
        },
        circuit:{
            controls:[['Voltage',1,12,1,6,' V'],['Resistance',1,12,1,3,' Ω']],
            measure:(v,r)=>(v/r).toFixed(2)+' A',
            draw(v,r,t){
                background('#bfe6ff','#e7f8ff');
                const power=v*v/r;
                ctx.beginPath();ctx.roundRect(128,118,344,126,26);ctx.strokeStyle=ink;ctx.lineWidth=10;ctx.stroke();
                if(t!==null) for(let i=0;i<20;i++){
                    const pos=(i/20+t*(v/r)*.06)%1*940;
                    const x=pos<344?128+pos:pos<470?472:pos<814?472-(pos-470):128;
                    const y=pos<344?118:pos<470?118+(pos-344):pos<814?244:244-(pos-814);
                    if(Math.min(Math.abs(x-128),Math.abs(x-472))>20 || (y>138&&y<224)) disk(x,y,3.2,'#75eaff');
                }
                rect(93,113,70,126,ink);rect(94,113,68,55,'#fb5361');rect(114,101,28,13,'#6c729c',4);
                line(119,137,137,137,'white',4);line(128,128,128,146,'white',4);line(119,214,137,214,'white',4);
                const glow=Math.min(1,Math.sqrt(power)/8);
                const halo=ctx.createRadialGradient(390,105,30,390,105,98);
                halo.addColorStop(0,'rgba(255,211,36,'+glow+')');halo.addColorStop(1,'#ffdc2200');
                disk(390,105,98,halo);
                rect(368,139,44,38,ink);
                for(let i=0;i<3;i++)line(370,149+i*9,410,149+i*9,'#8a91ba',5);
                ball(390,95,57,'#ffffff','#a1b5d5');
                disk(390,95,56,'rgba(255,194,0,'+glow+')');
                line(380,145,375,98,ink,3);line(375,98,405,98,'#fff8a1',6);line(405,98,400,145,ink,3);
                disk(367,69,10,'#ffffffbc');
            }
        },
        orbit:{
            controls:[['Orbit radius',100,400,25,100,' × 1,000 km'],['Planet mass',1,5,1,1,' Earths']],
            period:(r,m)=>tau*Math.sqrt((r*1000)**3/(398600.44*m))/86400,
            measure(r,m){return this.period(r,m).toFixed(2)+' days';},
            draw(r,m,t){
                background('#171846','#413899');stars();
                const radius=48+r*.23;
                const angle=(t||0)*tau*1.4/this.period(r,m)-.7;
                ctx.beginPath();ctx.arc(300,160,radius,0,tau);ctx.lineWidth=2;ctx.strokeStyle='#c9c5ff';ctx.stroke();
                const size=28+Math.cbrt(m)*10;
                ball(300,160,size,'#68e5ff','#2b62db');
                ctx.save();ctx.clip();
                shape([[256,140],[289,121],[301,151],[283,157],[286,177],[270,168]],'#61ce85');
                shape([[316,135],[341,150],[352,170],[323,162],[316,189],[304,160]],'#5fd486');
                ctx.restore();
                const x=300+radius*Math.cos(angle),y=160+radius*Math.sin(angle);
                ball(x,y,15,'#fff','#b9bdd7');disk(x+5,y-5,3,'#a5a9c8');disk(x-4,y+3,5,'#b0b4ce');
            }
        },
        prism:{
            controls:[['Beam',['White','Red','Green','Violet']],['Dispersion',1,5,1,3,'']],
            measure:beam=>beam?'1 color':'7 sample rays',
            draw(beam,s,t){
                background('#161839','#342871');stars();
                shape([[300,42],[165,270],[435,270]],'#a1d7ff4d');
                line(300,42,165,270,'#cdc9fe');line(300,42,435,270,'#f4f8ff');line(165,270,435,270,'#b1a9e3');
                const spectrum=['#ff5358','#ff983e','#ffed48','#46fa77','#48baff','#7773ff','#cd73ff'];
                const one=[-1,0,3,6][beam], color=beam?spectrum[one]:'#fff';
                ctx.shadowColor=color;ctx.shadowBlur=15;
                line(0,176,238,147,color,9);
                line(238,147,364,150,color,8);
                for(let i=0;i<7;i++){
                    if(beam && i!==one) continue;
                    ctx.shadowColor=spectrum[i];
                    line(364,150,600,180+i*(5+s*3),spectrum[i],7);
                }
                ctx.shadowBlur=0;
                if(t!==null)disk(238*((t*1.3)%1),176-29*((t*1.3)%1),5,color);
            }
        },
        launch:{
            controls:[['Angle',5,85,5,45,'°'],['Speed',6,30,1,24,' m/s']],
            measure:(a,v)=>(v*v*Math.sin(2*a*rad)/g).toFixed(1)+' m range',
            draw(a,v,t){
                background('#a0e0ff','#f2fdff');cloud(164,65);cloud(488,83);
                rect(0,280,600,55,'#6ecda2',0);
                for(let i=0;i<=9;i++)line(44+55*i,280,44+55*i,290,'#217b69',2);
                const duration=2*v*Math.sin(a*rad)/g;
                const xy=u=>[44+v*Math.cos(a*rad)*u*5.5,280-(v*Math.sin(a*rad)*u-g*u*u/2)*5.5];
                for(let i=1;i<=32;i++)disk(...xy(i/32*duration),2.5,'#6841ed80');
                const u=Math.min(t||0,duration);
                ctx.save();ctx.translate(...xy(u));ctx.rotate(Math.atan2(g*u-v*Math.sin(a*rad),v*Math.cos(a*rad)));
                shape([[-21,-15],[-6,0],[-21,15]],'#f04d53');
                rect(-18,-9,34,18,'white');shape([[9,-9],[25,0],[9,9]],'#ed5363');disk(2,0,5,blue);ctx.restore();
            }
        },
        swing:{
            controls:[['Length',.5,4,.5,1,' m'],['Mass',1,5,1,2,' kg']],
            measure:l=>(tau*Math.sqrt(l/g)).toFixed(2)+' s per swing',
            draw(l,m,t){
                background('#ffe0f3','#fcf5ff');
                rect(110,30,380,16,blue);rect(116,44,12,250,ink);rect(472,44,12,250,ink);rect(84,288,432,17,blue);
                const angle=.24*Math.cos((t||0)*Math.sqrt(g/l));
                const len=l*52;
                const x=300+len*Math.sin(angle), y=46+len*Math.cos(angle);
                line(300,46,x,y,ink,3);disk(300,46,7,ink);
                ball(x,y,10+3*m,'#fff6a4',gold);
            }
        }
    };
    const model=models[stage.dataset.model];
    const controls=document.querySelector('#knobs');
    const result=document.querySelector('#result'),trials=document.querySelector('#trials');
    const fields=model.controls.map(([title,min,max,step,initial,unit])=>{
        const label=document.createElement('label');
        label.textContent=title;
        const select=Array.isArray(min);
        const input=document.createElement(select?'select':'input');
        const readout=document.createElement('span');
        if(select) min.forEach((text,i)=>input.add(new Option(text,i)));
        else Object.assign(input,{type:'range',min,max,step,value:initial});
        label.append(readout,input);controls.append(label);
        input.addEventListener('input',update);
        return {input,initial:initial??0,readout,title,format:()=>select?min[input.value]:input.value+unit};
    });
    let raf=0, seq=0;
    function update(){
        cancelAnimationFrame(raf);
        for(const f of fields) f.readout.textContent=f.input.type==='range'?f.format():'';
        const values=fields.map(f=>Number(f.input.value));
        model.draw(...values,null);
        result.textContent=model.measure(...values);
        return values;
    }
    document.querySelector('#run').addEventListener('click',()=>{
        const values=update();
        const now=performance.now();
        function tick(time){
            const elapsed=(time-now)/1000;
            model.draw(...values,reduce.matches?1:elapsed);
            if(!reduce.matches && elapsed<10) raf=requestAnimationFrame(tick);
        }
        tick(now);
        if(!seq) trials.replaceChildren();
        const record=document.createElement('p');
        record.textContent=fields.map(f=>f.title+' '+f.format()).join(' · ');
        const heading=document.createElement('strong');
        heading.textContent='Trial '+(++seq)+' · '+result.textContent;
        record.prepend(heading);trials.prepend(record);
        if(trials.children.length>3) trials.lastChild.remove();
    });
    document.querySelector('#reset').addEventListener('click',()=>{
        for(const f of fields) f.input.value=f.initial;
        update();seq=0;trials.innerHTML='<p>Ready for a new trial.</p>';
    });
    update();
})();
