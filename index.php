<!doctype html><html lang=en><head><meta charset=utf-8><meta name=viewport content="width=device-width,initial-scale=1">
<title>KathaFrame</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel=stylesheet>
<link href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" rel=stylesheet>
</head><body class=bg-light><div class=container-fluid>
<h3 class=my-3>🎬 KathaFrame <small class="text-muted fs-6">Plan every scene. Prepare every shot. Organize every production.</small></h3>
<ul class="nav nav-tabs" id=tabs></ul><div id=pane class="p-3 bg-white border border-top-0"></div></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3"></script>
<script src="https://unpkg.com/wavesurfer.js@7"></script>
<script>
const A=(t,m='GET',d,id)=>fetch(`api.php?t=${t}${id?'&id='+id:''}`,{method:m,body:d?JSON.stringify(d):null}).then(r=>r.json());
const esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
// [column, label, type]  type: text|number|date|[enum options]|'ref:table[:labelCol]'
const E={
 locations:[['name','Name'],['lat','Lat','number'],['lng','Lng','number']],
 scenes:[['title','Scene'],['location_id','Location','ref:locations'],['sched_date','Date','date'],['status','Status',['planned','ready','shot']]],
 shots:[['scene_id','Scene','ref:scenes:title'],['shot_type','Type',['WS','MS','CU','ECU','OTS']],['angle','Angle'],['movement','Movement'],['lens','Lens'],['aperture','Aperture'],['lighting','Lighting'],['duration','Sec','number'],['notes','Notes']],
 equipment:[['name','Item'],['category','Category',['Camera','Lens','Light','Accessory','Prop','Costume']],['reserved_for','Reserved for scene','ref:scenes:title'],['available','Available',['1','0']]],
 crew:[['name','Name'],['role','Role'],['kind','Kind',['Talent','Crew']],['ready','Ready',['0','1']]],
 cues:[['label','Cue / Beat'],['at_sec','Time (s)','number']]
};
// generic CRUD table + add form; enum columns are editable inline
async function crud(t,el){
  const F=E[t],R={};
  for(const f of F) if(typeof f[2]==='string'&&f[2].startsWith('ref')) R[f[0]]=await A(f[2].split(':')[1]);
  const rows=await A(t), lc=f=>f[2].split(':')[2]||'name';
  const inp=f=>{const[n,l,ty]=f;
    if(Array.isArray(ty)) return `<select name=${n} class=form-select>${ty.map(o=>`<option>${o}</option>`).join('')}</select>`;
    if(R[n]) return `<select name=${n} class=form-select><option value="">${l}…</option>${R[n].map(o=>`<option value=${o.id}>${esc(o[lc(f)])}</option>`).join('')}</select>`;
    return `<input name=${n} type=${ty||'text'} step=any placeholder="${l}" class=form-control>`};
  const cell=(f,r)=>{const v=r[f[0]];
    if(Array.isArray(f[2])) return `<select class="form-select form-select-sm" data-u=${r.id} data-f=${f[0]}>${f[2].map(o=>`<option ${o==v?'selected':''}>${o}</option>`).join('')}</select>`;
    if(R[f[0]]) return esc((R[f[0]].find(o=>o.id==v)||{})[lc(f)]);
    return esc(v)};
  el.innerHTML=`<form class="row g-2 mb-3">${F.map(f=>`<div class=col-md>${inp(f)}</div>`).join('')}<div class=col-auto><button class="btn btn-primary">Add</button></div></form>
  <div class=table-responsive><table class="table table-sm align-middle"><thead><tr>${F.map(f=>`<th>${f[1]}</th>`).join('')}<th></th></tr></thead><tbody>
  ${rows.map(r=>`<tr>${F.map(f=>`<td>${cell(f,r)}</td>`).join('')}<td><button class="btn btn-sm btn-outline-danger" data-id=${r.id}>×</button></td></tr>`).join('')}</tbody></table></div>`;
  el.querySelector('form').onsubmit=async e=>{e.preventDefault();await A(t,'POST',Object.fromEntries(new FormData(e.target)));crud(t,el)};
  el.querySelectorAll('[data-id]').forEach(b=>b.onclick=async()=>{await A(t,'DELETE',null,b.dataset.id);crud(t,el)});
  el.querySelectorAll('[data-u]').forEach(s=>s.onchange=()=>A(t,'PUT',{[s.dataset.f]:s.value},s.dataset.u));
}
const div=(p,h='')=>{const d=document.createElement('div');d.innerHTML=h;p.appendChild(d);return d};
const bad=x=>x.pop>=.5||/Rain|Thunder|Snow|Drizzle/.test(x.weather[0].main);
const T={
 async Storyboard(p){p.innerHTML='<h5>Scenes</h5><div id=a></div><h5 class=mt-4>Shot Planner</h5><div id=b></div>';await crud('scenes',p.querySelector('#a'));await crud('shots',p.querySelector('#b'))},
 async 'Location & Weather'(p){
  p.innerHTML='<div class=row><div class=col-lg-6><div id=map style="height:320px" class=mb-2></div><small class=text-muted>Click map to fill lat/lng, then add location.</small><div id=loc></div></div><div class=col-lg-6><h5>Forecast per scheduled scene</h5><ul class=list-group id=wx><li class=list-group-item>Loading…</li></ul></div></div>';
  const L=await A('locations');const m=window.L.map('map').setView([14.42,121.45],11);
  window.L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'© OpenStreetMap'}).addTo(m);
  L.forEach(l=>l.lat&&window.L.marker([l.lat,l.lng]).addTo(m).bindPopup(esc(l.name)));
  await crud('locations',p.querySelector('#loc'));
  m.on('click',e=>{const f=p.querySelector('#loc form');f.lat.value=e.latlng.lat.toFixed(6);f.lng.value=e.latlng.lng.toFixed(6)});
  const S=await A('scenes'),fm=n=>new Date(n*1000).toLocaleTimeString([],{hour:'2-digit',minute:'2-digit'});let h='';
  for(const s of S){const l=L.find(x=>x.id==s.location_id);if(!l||!s.sched_date)continue;
    const w=await A('weather&lat='+l.lat+'&lng='+l.lng);
    if(!w.list){h+=`<li class=list-group-item><b>${esc(s.title)}</b>: weather unavailable (check API key)</li>`;continue}
    const d=w.list.filter(x=>x.dt_txt.startsWith(s.sched_date)),sr=w.city.sunrise,ss=w.city.sunset,risk=d.some(bad);
    const alt=[...new Set(w.list.map(x=>x.dt_txt.slice(0,10)))].filter(day=>!w.list.some(x=>x.dt_txt.startsWith(day)&&bad(x)));
    h+=`<li class=list-group-item><b>${esc(s.title)}</b> @ ${esc(l.name)} (${s.sched_date})<br>
    ${d.length?d.map(x=>`${x.dt_txt.slice(11,16)} ${x.weather[0].main} ${Math.round(x.main.temp)}°C`).join(' · '):'<i>Outside 5-day forecast window</i>'}<br>
    <small>Golden hour (approx.): ${fm(sr)}–${fm(sr+3600)} &amp; ${fm(ss-3600)}–${fm(ss)}</small>
    ${risk?`<div class="text-danger">⚠ Rain risk. Clearer days: ${alt.join(', ')||'none in forecast'}</div>`:''}</li>`}
  p.querySelector('#wx').innerHTML=h||'<li class=list-group-item>Schedule a scene with a location to see forecasts.</li>'},
 async Equipment(p){await crud('equipment',p)},
 async 'Talent & Crew'(p){await crud('crew',p)},
 async 'Audio Timeline'(p){
  p.innerHTML='<input type=file accept="audio/*" id=f class="form-control mb-2"><div id=w class=mb-2></div><div class=mb-2><button class="btn btn-sm btn-success" id=pl>Play/Pause</button> <button class="btn btn-sm btn-warning" id=mk>Mark cue at playhead</button> <span id=sy class=ms-2></span></div><div id=c></div>';
  let ws;const shots=await A('shots'),tot=shots.reduce((a,s)=>a+(+s.duration||0),0);
  p.querySelector('#f').onchange=e=>{ws?.destroy();ws=WaveSurfer.create({container:'#w',waveColor:'#999',progressColor:'#0d6efd',height:90});
    ws.load(URL.createObjectURL(e.target.files[0]));
    ws.on('ready',d=>p.querySelector('#sy').textContent=`Audio ${d.toFixed(1)}s · planned shots ${tot}s · ${tot>d?'over by '+(tot-d).toFixed(1):'under by '+(d-tot).toFixed(1)}s`)};
  p.querySelector('#pl').onclick=()=>ws?.playPause();
  p.querySelector('#mk').onclick=async()=>{if(!ws)return;const l=prompt('Cue label (beat / transition):');if(l){await A('cues','POST',{label:l,at_sec:ws.getCurrentTime().toFixed(2)});crud('cues',p.querySelector('#c'))}};
  crud('cues',p.querySelector('#c'))},
 async Dashboard(p){
  const[S,H,Q,C]=await Promise.all([A('scenes'),A('shots'),A('equipment'),A('crew')]),n=(a,f)=>a.filter(f).length;
  const issues=[...S.filter(s=>!s.location_id||!s.sched_date).map(s=>`Scene "${s.title}" missing location/date`),
    ...S.filter(s=>!H.some(h=>h.scene_id==s.id)).map(s=>`Scene "${s.title}" has no shots`),
    ...H.filter(h=>!h.lens||!h.duration).map(h=>`Shot #${h.id} missing lens/duration`),
    ...Q.filter(q=>q.available==0).map(q=>`Equipment "${q.name}" unavailable`),
    ...C.filter(c=>c.ready==0).map(c=>`${c.kind} "${c.name}" not ready`)];
  const pct=(a,b)=>b?Math.round(a/b*100):0;
  p.innerHTML=`<div class=row><div class="col-md-4"><canvas id=ch></canvas></div><div class=col-md-8>
   <div class="row text-center mb-3">${[['Scenes ready/shot',pct(n(S,s=>s.status!='planned'),S.length)],['Equipment available',pct(n(Q,q=>q.available==1),Q.length)],['Crew/talent ready',pct(n(C,c=>c.ready==1),C.length)]].map(([l,v])=>`<div class=col><div class="display-6">${v}%</div><small>${l}</small></div>`).join('')}</div>
   <h6>Incomplete requirements (${issues.length})</h6><ul>${issues.map(i=>`<li>${esc(i)}</li>`).join('')||'<li>All clear ✔</li>'}</ul>
   <p>Total planned runtime: ${H.reduce((a,s)=>a+(+s.duration||0),0)}s · Shots: ${H.length}</p><button class="btn btn-outline-secondary" onclick=print()>Print summary report</button>
   <a class="btn btn-outline-primary" href=call.php target=_blank>Open shareable call sheet</a></div></div>`;
  new Chart(p.querySelector('#ch'),{type:'doughnut',data:{labels:['planned','ready','shot'],datasets:[{data:['planned','ready','shot'].map(k=>n(S,s=>s.status==k))}]}})}
};
const nav=document.getElementById('tabs'),pane=document.getElementById('pane');
Object.keys(T).forEach((k,i)=>{const li=document.createElement('li');li.className='nav-item';li.innerHTML=`<a class=nav-link href=#>${k}</a>`;
  li.firstChild.onclick=async e=>{e.preventDefault();nav.querySelectorAll('a').forEach(a=>a.classList.remove('active'));e.target.classList.add('active');pane.innerHTML='';await T[k](pane)};
  nav.appendChild(li);if(!i)li.firstChild.click()});
</script></body></html>
