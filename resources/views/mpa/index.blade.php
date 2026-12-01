<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Sistema de Seguimiento MPA</title>
<style>
:root{--bg:#f3f5fa;--panel:#fff;--ink:#172033;--muted:#69758b;--line:#e4e9f2;--blue:#3559d8;--nav:#111a33;--green:#16845b;--amber:#c58a16;--red:#c34242}
*{box-sizing:border-box}body{margin:0;background:var(--bg);font-family:Inter,Segoe UI,Arial,sans-serif;color:var(--ink)}header{background:linear-gradient(110deg,#111a33,#253e86);color:#fff;padding:24px max(22px,calc((100% - 1250px)/2));display:flex;justify-content:space-between;align-items:center;gap:14px;flex-wrap:wrap}header h1{margin:0;font-size:25px}header p{margin:7px 0 0;color:#c8d3f4;font-size:13px}.btn-tablero{background:rgba(255,255,255,.14);color:#fff;text-decoration:none;padding:10px 14px;border-radius:9px;font-size:13px;font-weight:650;border:1px solid rgba(255,255,255,.22)}.btn-tablero:hover{background:rgba(255,255,255,.22)}.wrap{max-width:1250px;margin:22px auto;padding:0 18px}.top,.toolbar,.actions,.tabs,.subtabs{display:flex;gap:9px;flex-wrap:wrap;align-items:center}.top{justify-content:space-between;margin-bottom:16px}.tabs,.subtabs{margin:16px 0}.subtabs{margin-top:0}.tabs button,.subtabs button{background:#e8ecf5;color:#46516a}.tabs button.active,.subtabs button.active{background:var(--nav);color:white}button{border:0;border-radius:9px;padding:10px 14px;cursor:pointer;font-weight:650}.primary{background:var(--blue);color:#fff}.secondary{background:#edf1ff;color:#2948b5}.danger{background:#fff0f0;color:var(--red)}.cards{display:grid;grid-template-columns:repeat(4,1fr);gap:13px}.card,.panel{background:var(--panel);border:1px solid var(--line);border-radius:14px;padding:17px;box-shadow:0 3px 12px #192b5010}.metric small{color:var(--muted)}.metric strong{display:block;font-size:28px;margin-top:8px}.panel{margin-top:15px}.panel h2{font-size:17px;margin:0 0 14px}.panel h3{font-size:14px;margin:16px 0 10px}.grid2{display:grid;grid-template-columns:1fr 1fr;gap:14px}.grid3{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}.field{display:flex;flex-direction:column;gap:6px;margin-bottom:12px}.field label{font-size:12px;color:var(--muted);font-weight:700}.field input,.field select,.field textarea,.toolbar input,.toolbar select,.top select{border:1px solid var(--line);border-radius:8px;padding:10px;background:#fff;color:var(--ink);width:100%}.field textarea{min-height:72px;resize:vertical}.toolbar{margin-bottom:12px}.toolbar input,.toolbar select{max-width:260px}.toolbar .wide{max-width:340px}.muted{color:var(--muted);font-size:12px}.small{font-size:11px;color:var(--muted)}table{width:100%;border-collapse:collapse;font-size:13px}th,td{text-align:left;padding:10px 9px;border-bottom:1px solid var(--line);vertical-align:top}th{color:var(--muted);font-size:11px;text-transform:uppercase;letter-spacing:.35px}.table-scroll{overflow:auto}.pill{display:inline-block;padding:4px 8px;border-radius:99px;background:#eef1f7;color:#46516a;font-size:11px;font-weight:700}.pill.done{background:#e5f6ee;color:#13724c}.pill.progress{background:#fff4dc;color:#94640c}.pill.bad{background:#fff0f0;color:#b33a3a}.bar{height:8px;background:#edf0f6;border-radius:99px;overflow:hidden;min-width:75px}.bar span{height:100%;display:block;background:#4264dc}.empty{padding:24px;text-align:center;color:var(--muted)}.hidden{display:none!important}.inline{display:flex;gap:8px;align-items:center;flex-wrap:wrap}.inline input,.inline select{padding:9px;border:1px solid var(--line);border-radius:8px}.statline{display:flex;justify-content:space-between;gap:10px;font-size:13px;margin-bottom:5px}.check{display:flex;gap:8px;align-items:center;font-size:13px}.check input{width:auto}.notice{padding:11px 13px;background:#f0f4ff;border-radius:9px;color:#344b91;font-size:12px;margin:10px 0}.right{margin-left:auto}
@media(max-width:800px){.cards{grid-template-columns:repeat(2,1fr)}.grid2,.grid3{grid-template-columns:1fr}.wrap{padding:0 12px}header{padding:20px 16px}table{min-width:680px}.top{align-items:flex-start}}
</style></head>
<body>
<header>
    <div>
        <h1>SISTEMA DE SEGUIMIENTO MPA</h1>
        <p>Mantenimiento Preventivo Académico · Seguimiento por fase, espacios, software y responsables</p>
    </div>
    <a href="{{ route('tablero.escribir') }}" class="btn-tablero">Ir al Tablero Informativo →</a>
</header>
<main class="wrap">
<div class="top"><div><strong>Semestre de trabajo</strong> <select id="semester" style="width:auto;min-width:120px"></select> <button class="secondary" id="newSemester">+ Nuevo semestre</button></div><div class="actions"><button class="secondary" id="backupBtn">Descargar respaldo</button><button class="secondary" id="restoreBtn">Restaurar respaldo</button><input type="file" id="restoreFile" accept=".json" class="hidden"></div></div>
<nav class="tabs"><button class="tab active" data-page="dashboard">Panel principal</button><button class="tab" data-page="tracking">Seguimiento por fase</button><button class="tab" data-page="spaces">Espacios</button><button class="tab" data-page="people">Responsables</button><button class="tab" data-page="history">Historial y exportación</button><button class="tab" data-page="analytics">Indicadores</button></nav>
<section id="dashboard"><div class="cards"><div class="card metric"><small>Espacios del semestre</small><strong id="mSpaces">0</strong></div><div class="card metric"><small>Pruebas software asignadas</small><strong id="mTests">0</strong></div><div class="card metric"><small>Pruebas aprobadas</small><strong id="mApproved">0</strong></div><div class="card metric"><small>Responsables activos</small><strong id="mPeople">0</strong></div></div><div class="panel"><h2>Avance actual por fase</h2><div id="dashPhases"></div></div><div class="panel"><h2>Últimos movimientos</h2><div id="recent"></div></div></section>
<section id="tracking" class="hidden"><div class="subtabs"><button class="subtab active" data-phase="imagen">Realización de imagen</button><button class="subtab" data-phase="software">Pruebas de software</button><button class="subtab" data-phase="clonacion">Clonación</button><button class="subtab" data-phase="documentacion">Documentación</button></div>
<div id="phase-imagen" class="phasebox"><div class="panel"><h2>Seguimiento de realización de imagen por espacio</h2><div class="grid2"><div class="field"><label>ESPACIO</label><select id="imgSpace"></select></div><div class="field"><label>AUXILIAR RESPONSABLE (ASIGNACIÓN DEL SEMESTRE)</label><input id="imgAux" readonly></div><div class="field"><label>AVANCE ACTUAL (%)</label><input id="imgProgress" type="number" min="0" max="100" step="5" value="0"></div><div class="field"><label>ESTADO</label><select id="imgStatus"><option>Pendiente</option><option>En proceso</option><option>Terminado</option><option>Bloqueado</option></select></div><div class="field"><label>FECHA</label><input id="imgDate" type="date"></div><div class="field"><label>OBSERVACIONES</label><textarea id="imgNotes"></textarea></div></div><button class="primary" id="saveImage">Actualizar avance</button><p class="muted">Al actualizar, el porcentaje actual se reemplaza y el cambio queda guardado en el historial.</p></div><div class="panel"><h2>Estado de espacios</h2><div id="imageTable"></div></div></div>
<div id="phase-software" class="phasebox hidden"><div class="panel"><h2>Catálogo de software</h2><div class="toolbar"><input id="softwareName" class="wide" placeholder="Nombre del software"><button class="primary" id="addSoftware">Agregar software</button></div><div id="softwareCatalog"></div></div><div class="panel"><h2>Asignar software a docente y registrar resultado</h2><div class="grid2"><div class="field"><label>SOFTWARE</label><select id="testSoftware"></select></div><div class="field"><label>DOCENTE</label><input id="testTeacher" placeholder="Nombre del docente"></div><div class="field"><label>AUXILIAR RESPONSABLE DE LA PRUEBA</label><select id="testAux"></select></div><div class="field"><label>FECHA DE PRUEBA</label><input id="testDate" type="date"></div><div class="field"><label>ESTADO DE LA PRUEBA</label><select id="testStatus"><option>Pendiente</option><option>Prueba realizada</option><option>Docente no asistió</option></select></div><div class="field"><label>APROBACIÓN DEL DOCENTE</label><select id="testApproval"><option>Pendiente</option><option>Aprobado</option><option>No aprobado</option></select></div><div class="field"><label>¿SE ENVIÓ EL FLUJO INSTITUCIONAL?</label><select id="testWorkflow"><option>No</option><option>Sí</option></select></div><div class="field"><label>OBSERVACIONES</label><textarea id="testNotes"></textarea></div></div><button class="primary" id="saveTest">Guardar / actualizar prueba</button><p class="muted">Un docente puede tener varios software asignados. Cada combinación docente + software se controla por separado y una aprobación es suficiente. No se requiere versión ni espacio.</p></div><div class="panel"><h2>Seguimiento de pruebas del semestre</h2><div class="toolbar"><input id="testSearch" placeholder="Buscar software o docente"><select id="testFilter"><option value="">Todos los estados</option><option>Pendiente</option><option>Prueba realizada</option><option>Docente no asistió</option></select></div><div id="testsTable"></div></div></div>
<div id="phase-clonacion" class="phasebox hidden"><div class="panel"><h2>Seguimiento de clonación por espacio</h2><div class="grid2"><div class="field"><label>ESPACIO</label><select id="cloneSpace"></select></div><div class="field"><label>AUXILIAR RESPONSABLE</label><input id="cloneAux" readonly></div><div class="field"><label>AVANCE ACTUAL (%)</label><input id="cloneProgress" type="number" min="0" max="100" step="5" value="0"></div><div class="field"><label>ESTADO</label><select id="cloneStatus"><option>Pendiente</option><option>En proceso</option><option>Terminado</option><option>Bloqueado</option></select></div><div class="field"><label>FECHA</label><input id="cloneDate" type="date"></div><div class="field"><label>OBSERVACIONES</label><textarea id="cloneNotes"></textarea></div></div><button class="primary" id="saveClone">Actualizar avance</button><p class="muted">El porcentaje actual se actualiza sin duplicar el estado vigente; cada cambio queda en el historial.</p></div><div class="panel"><h2>Estado de clonación por espacio</h2><div id="cloneTable"></div></div></div>
<div id="phase-documentacion" class="phasebox hidden"><div class="panel"><h2>Documentación por auxiliar y aprendiz</h2><div class="notice">Los responsables se administran por semestre. Los registros de semestres anteriores conservan el nombre y las entregas que tenían en ese momento.</div><div class="grid2"><div class="field"><label>RESPONSABLE</label><select id="docPerson"></select></div><div class="field"><label>TIPO DE DOCUMENTO</label><select id="docType"><option>Lecciones aprendidas</option><option>Listas de chequeo final</option><option>Actas de mejora</option></select></div><div class="field"><label>ESTADO DE ENTREGA</label><select id="docStatus"><option>Pendiente</option><option>Entregado</option></select></div><div class="field"><label>FECHA DE ENTREGA</label><input id="docDate" type="date"></div><div class="field" style="grid-column:1/-1"><label>OBSERVACIONES</label><textarea id="docNotes"></textarea></div></div><button class="primary" id="saveDoc">Guardar entrega documental</button></div><div class="panel"><h2>Cumplimiento documental</h2><div id="docSummary"></div><div id="docsTable"></div></div></div>
</section>
<section id="spaces" class="hidden"><div class="panel"><h2>Espacios y asignaciones del semestre</h2><div class="grid3"><div class="field"><label>ESPACIO</label><input id="spaceName" placeholder="Ej. 201C"></div><div class="field"><label>CANTIDAD DE EQUIPOS</label><input id="spaceQty" type="number" min="0" value="0"></div><div class="field"><label>AUXILIAR RESPONSABLE</label><input id="spaceAux" placeholder="Nombre del auxiliar"></div><div class="field"><label>PERIODICIDAD</label><select id="spacePeriod"><option>Semestral</option><option>Anualizado</option><option>Por demanda</option></select></div></div><button class="primary" id="addSpace">Agregar espacio</button><hr style="border:0;border-top:1px solid var(--line);margin:18px 0"><div class="toolbar"><input id="searchSpace" placeholder="Buscar espacio o auxiliar"><button class="secondary" id="csvTemplate">Descargar plantilla CSV</button><label class="secondary" style="padding:10px 14px;border-radius:9px;cursor:pointer">Importar CSV<input type="file" id="csvFile" accept=".csv" class="hidden"></label><button class="danger right" id="deleteAllSpaces">Eliminar todos los espacios</button></div><p class="muted">Plantilla CSV: Espacio, Cantidad de equipos, Auxiliar responsable, Periodicidad. La importación permite cargar y actualizar asignaciones del semestre.</p><div class="table-scroll" id="spacesTable"></div></div></section>
<section id="people" class="hidden"><div class="panel"><h2>Responsables del semestre</h2><div class="grid2"><div class="field"><label>NOMBRE COMPLETO</label><input id="personName" placeholder="Nombre del auxiliar o aprendiz"></div><div class="field"><label>TIPO DE RESPONSABLE</label><select id="personType"><option>Auxiliar</option><option>Aprendiz</option></select></div></div><button class="primary" id="addPerson">Agregar responsable</button><p class="muted">Puedes agregar, retirar o cambiar responsables cada semestre. Retirar una persona no elimina sus registros históricos.</p><div id="peopleTable"></div></div></section>
<section id="history" class="hidden"><div class="panel"><h2>Historial del semestre</h2><div class="toolbar"><select id="historyPhase"><option value="">Todas las fases</option><option>Realización de imagen</option><option>Pruebas de software</option><option>Clonación</option><option>Documentación</option></select><input id="historySearch" class="wide" placeholder="Buscar por espacio, software, docente o responsable"><button class="secondary" id="exportHistory">Exportar historial filtrado CSV</button></div><p class="muted">Selecciona una fase para exportar únicamente sus movimientos. Sin selección, se exporta todo el historial del semestre.</p><div id="historyTable"></div></div></section>
<section id="analytics" class="hidden"><div class="panel"><h2>Indicadores y avance promedio por fase</h2><div id="analyticsPhases"></div></div><div class="panel"><h2>Pruebas de software</h2><div id="analyticsTests"></div></div><div class="panel"><h2>Documentación por responsable</h2><div id="analyticsDocs"></div></div></section>
</main>
<script>
const CSRF = document.querySelector('meta[name="csrf-token"]').content;
let data = { semesters: ['2026-2'], spaces: [], people: [], software: [], tests: [], docs: [], progress: {}, logs: [] };

async function api(url, method = 'GET', body = null) {
    const opts = {
        method,
        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF }
    };
    if (body) {
        opts.headers['Content-Type'] = 'application/json';
        opts.body = JSON.stringify(body);
    }
    const res = await fetch(url, opts);
    const json = await res.json().catch(() => ({}));
    if (!res.ok) throw new Error(json.message || 'Error en el servidor');
    return json;
}

async function sync() {
    const currentSem = $('semester').value;
    data = await api(`{{ route('mpa.estado') }}`);
    if (currentSem && data.semesters.includes(currentSem)) {
        $('semester').innerHTML = data.semesters.map(s => `<option>${esc(s)}</option>`).join('');
        $('semester').value = currentSem;
    }
    render();
}

const $=id=>document.getElementById(id), sem=()=>$('semester').value, today=()=>new Date().toISOString().slice(0,10);
function esc(v){return String(v??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]))}
function cur(a){return (data[a]||[]).filter(x=>x.semester===sem())}
function activePeople(type){return cur('people').filter(p=>p.active!==false&&(!type||p.type===type))}
function phaseName(k){return ({imagen:'Realización de imagen',software:'Pruebas de software',clonacion:'Clonación',documentacion:'Documentación'})[k]}
function pill(s){let c=['Terminado','Entregado','Aprobado'].includes(s)?'done':['En proceso','Pendiente','Prueba realizada'].includes(s)?'progress':['Bloqueado','No aprobado','Docente no asistió'].includes(s)?'bad':'';return `<span class="pill ${c}">${esc(s)}</span>`}
function table(rows,heads){return rows.length?`<table><thead><tr>${heads.map(h=>`<th>${h}</th>`).join('')}</tr></thead><tbody>${rows.join('')}</tbody></table>`:'<div class="empty">Todavía no hay información para mostrar.</div>'}
function bar(label,pct,extra=''){return `<div style="margin:12px 0"><div class="statline"><b>${esc(label)}</b><span>${pct}% ${extra}</span></div><div class="bar"><span style="width:${Math.max(0,Math.min(100,pct))}%"></span></div></div>`}
function fillSelect(id,items,placeholder='Selecciona...'){let el=$(id),prev=el.value;el.innerHTML=items.length?items.map(x=>`<option value="${esc(x.value)}">${esc(x.label)}</option>`).join(''):`<option value="">${placeholder}</option>`;if(items.some(x=>String(x.value)===prev))el.value=prev}
function currentProgress(phase,space){return data.progress[`${sem()}|${phase}|${space}`]||{progress:0,status:'Pendiente',date:'',notes:'',aux:''}}

function render(){
    let semesters=data.semesters||['2026-2'];
    let prevSem = sem();
    $('semester').innerHTML=semesters.map(s=>`<option>${esc(s)}</option>`).join('');
    if(prevSem && semesters.includes(prevSem)) $('semester').value = prevSem;

    let sp=cur('spaces'),people=activePeople(),tests=cur('tests'),approved=tests.filter(t=>t.approval==='Aprobado').length;
    $('mSpaces').textContent=sp.length;$('mTests').textContent=tests.length;$('mApproved').textContent=approved;$('mPeople').textContent=people.length;

    let phaseData=[
        ['imagen',sp.length?Math.round(sp.reduce((a,s)=>a+currentProgress('imagen',s.id).progress,0)/sp.length):0,sp.length+' espacios'],
        ['software',tests.length?Math.round(approved/tests.length*100):0,approved+'/'+tests.length+' aprobados'],
        ['clonacion',sp.length?Math.round(sp.reduce((a,s)=>a+currentProgress('clonacion',s.id).progress,0)/sp.length):0,sp.length+' espacios'],
        ['documentacion',docPercent(),cur('docs').length+' entregas registradas']
    ];
    $('dashPhases').innerHTML=phaseData.map(x=>bar(phaseName(x[0]),x[1],x[2])).join('');

    let logs=cur('logs').slice(0,8);
    $('recent').innerHTML=table(logs.map(l=>`<tr><td>${esc(l.date)}</td><td>${esc(l.phase)}</td><td>${esc(l.subject)}</td><td>${esc(l.person)}</td><td>${pill(l.status)}</td><td>${esc(l.detail)}</td></tr>`),['Fecha','Fase','Elemento','Responsable','Estado','Detalle']);

    let spaceOpts=sp.map(s=>({value:s.id,label:s.name}));
    fillSelect('imgSpace',spaceOpts,'Primero agrega espacios');
    fillSelect('cloneSpace',spaceOpts,'Primero agrega espacios');
    fillSelect('testSoftware',cur('software').map(s=>({value:s.id,label:s.name})),'Agrega software al catálogo');
    let auxOpts=activePeople('Auxiliar').map(p=>({value:p.name,label:p.name}));
    fillSelect('testAux',auxOpts,'Agrega auxiliares');
    let docOpts=people.map(p=>({value:p.id,label:p.name+' · '+p.type}));
    fillSelect('docPerson',docOpts,'Agrega responsables');

    updateSpaceAux('img');updateSpaceAux('clone');
    renderImageTable();renderCloneTable();renderSoftware();renderTests();renderDocs();renderSpaces();renderPeople();renderHistory();renderAnalytics();
}

function updateSpaceAux(which){
    let id=$(which==='img'?'imgSpace':'cloneSpace').value,s=cur('spaces').find(x=>String(x.id)===String(id));
    $(which==='img'?'imgAux':'cloneAux').value=s?.aux||'Sin asignar';
    let p=currentProgress(which==='img'?'imagen':'clonacion',id);
    $(which==='img'?'imgProgress':'cloneProgress').value=p.progress||0;
    $(which==='img'?'imgStatus':'cloneStatus').value=p.status||'Pendiente';
}

async function saveSpaceProgress(phase){
    let isImg=phase==='imagen',id=$(isImg?'imgSpace':'cloneSpace').value,s=cur('spaces').find(x=>String(x.id)===String(id));
    if(!s)return alert('Primero agrega o importa espacios.');
    let progress=Number($(isImg?'imgProgress':'cloneProgress').value);
    if(progress<0||progress>100)return alert('El avance debe estar entre 0 y 100.');
    try {
        await api(`{{ route('mpa.avance.store') }}`, 'POST', {
            semester: sem(),
            phase,
            space_id: s.id,
            progress,
            status: $(isImg?'imgStatus':'cloneStatus').value,
            date: $(isImg?'imgDate':'cloneDate').value,
            notes: $(isImg?'imgNotes':'cloneNotes').value.trim()
        });
        await sync();
        alert('Avance actualizado. El cambio quedó en el historial.');
    } catch (e) { alert(e.message); }
}

function renderImageTable(){let rows=cur('spaces').map(s=>{let p=currentProgress('imagen',s.id);return `<tr><td>${esc(s.name)}</td><td>${esc(s.aux||'Sin asignar')}</td><td>${s.qty||0}</td><td>${p.progress}%</td><td>${pill(p.status)}</td><td>${esc(p.date||'')}</td></tr>`});$('imageTable').innerHTML=table(rows,['Espacio','Auxiliar','Equipos','Avance actual','Estado','Fecha'])}
function renderCloneTable(){let rows=cur('spaces').map(s=>{let p=currentProgress('clonacion',s.id);return `<tr><td>${esc(s.name)}</td><td>${esc(s.aux||'Sin asignar')}</td><td>${p.progress}%</td><td>${pill(p.status)}</td><td>${esc(p.date||'')}</td></tr>`});$('cloneTable').innerHTML=table(rows,['Espacio','Auxiliar','Avance actual','Estado','Fecha'])}
function renderSoftware(){let rows=cur('software').map(s=>`<tr><td>${esc(s.name)}</td><td>${cur('tests').filter(t=>String(t.softwareId)===String(s.id)).length}</td><td><button class="danger" onclick="removeSoftware('${s.id}')">Retirar</button></td></tr>`);$('softwareCatalog').innerHTML=table(rows,['Software','Pruebas asignadas','Acción'])}
window.removeSoftware=async id=>{if(confirm('¿Retirar este software del catálogo?')){try{await api(`{{ url('/mpa/software') }}/${id}`,'DELETE');await sync();}catch(e){alert(e.message)}}};

function renderTests(){let q=$('testSearch').value.toLowerCase(),f=$('testFilter').value,rows=cur('tests').filter(t=>(!f||t.status===f)&&(`${t.software} ${t.teacher} ${t.aux}`).toLowerCase().includes(q)).map(t=>`<tr><td>${esc(t.software)}</td><td>${esc(t.teacher)}</td><td>${esc(t.aux)}</td><td>${esc(t.date||'')}</td><td>${pill(t.status)}</td><td>${pill(t.approval)}</td><td>${t.workflow==='Sí'?'Sí':'No'}</td><td>${esc(t.notes)}</td><td><button class="secondary" onclick="editTest('${t.id}')">Editar</button> <button class="danger" onclick="deleteTest('${t.id}')">Eliminar</button></td></tr>`);$('testsTable').innerHTML=table(rows,['Software','Docente','Auxiliar','Fecha','Prueba','Aprobación','Flujo enviado','Observaciones','Acciones'])}
window.editTest=id=>{let t=cur('tests').find(x=>String(x.id)===String(id));if(!t)return;$('testSoftware').value=t.softwareId;$('testTeacher').value=t.teacher;$('testAux').value=t.aux;$('testDate').value=t.date||'';$('testStatus').value=t.status;$('testApproval').value=t.approval;$('testWorkflow').value=t.workflow;$('testNotes').value=t.notes||'';$('saveTest').dataset.edit=id;window.scrollTo({top:0,behavior:'smooth'})};
window.deleteTest=async id=>{if(confirm('¿Eliminar este registro de prueba? El movimiento quedará registrado en el historial.')){try{await api(`{{ url('/mpa/pruebas') }}/${id}`,'DELETE');await sync();}catch(e){alert(e.message)}}};

function docPercent(){let ds=cur('docs');return ds.length?Math.round(ds.filter(d=>d.status==='Entregado').length/ds.length*100):0}
function renderDocs(){let ds=cur('docs'),rows=ds.map(d=>`<tr><td>${esc(d.person)}</td><td>${esc(d.type)}</td><td>${pill(d.status)}</td><td>${esc(d.date||'')}</td><td>${esc(d.notes)}</td><td><button class="secondary" onclick="editDoc('${d.id}')">Editar</button></td></tr>`);$('docSummary').innerHTML=`<div class="cards"><div class="card metric"><small>Entregas registradas</small><strong>${ds.length}</strong></div><div class="card metric"><small>Entregados</small><strong>${ds.filter(d=>d.status==='Entregado').length}</strong></div><div class="card metric"><small>Pendientes</small><strong>${ds.filter(d=>d.status==='Pendiente').length}</strong></div><div class="card metric"><small>Cumplimiento</small><strong>${docPercent()}%</strong></div></div>`;$('docsTable').innerHTML=table(rows,['Responsable','Documento','Estado','Fecha','Observaciones','Acción']);}
window.editDoc=id=>{let d=cur('docs').find(x=>String(x.id)===String(id));if(!d)return;$('docPerson').value=d.personId;$('docType').value=d.type;$('docStatus').value=d.status;$('docDate').value=d.date||'';$('docNotes').value=d.notes||'';$('saveDoc').dataset.edit=id};

function renderSpaces(){let q=$('searchSpace').value.toLowerCase(),rows=cur('spaces').filter(s=>(s.name+' '+s.aux).toLowerCase().includes(q)).map(s=>`<tr><td>${esc(s.name)}</td><td>${s.qty||0}</td><td>${esc(s.aux||'Sin asignar')}</td><td>${esc(s.period||'')}</td><td><button class="secondary" onclick="editSpace('${s.id}')">Editar</button> <button class="danger" onclick="removeSpace('${s.id}')">Eliminar</button></td></tr>`);$('spacesTable').innerHTML=table(rows,['Espacio','Cantidad de equipos','Auxiliar','Periodicidad','Acciones'])}
window.editSpace=id=>{let s=cur('spaces').find(x=>String(x.id)===String(id));if(!s)return;$('spaceName').value=s.name;$('spaceQty').value=s.qty||0;$('spaceAux').value=s.aux||'';$('spacePeriod').value=s.period||'Semestral';$('addSpace').dataset.edit=id};
window.removeSpace=async id=>{if(confirm('¿Retirar este espacio del semestre? Los historiales se conservarán.')){try{await api(`{{ url('/mpa/espacios') }}/${id}`,'DELETE');await sync();}catch(e){alert(e.message)}}};

function renderPeople(){let rows=cur('people').map(p=>`<tr><td>${esc(p.name)}</td><td>${esc(p.type)}</td><td>${p.active===false?'Retirado':'Activo'}</td><td><button class="secondary" onclick="togglePerson('${p.id}')">${p.active===false?'Reactivar':'Retirar'}</button></td></tr>`);$('peopleTable').innerHTML=table(rows,['Nombre','Tipo','Estado','Acción'])}
window.togglePerson=async id=>{try{await api(`{{ url('/mpa/responsables') }}/${id}/toggle`,'PATCH');await sync();}catch(e){alert(e.message)}};

function renderHistory(){let q=$('historySearch').value.toLowerCase(),phase=$('historyPhase').value,rows=cur('logs').filter(l=>(!phase||l.phase===phase)&&(`${l.subject} ${l.person} ${l.phase} ${l.detail} ${l.notes}`).toLowerCase().includes(q)).map(l=>`<tr><td>${esc(l.date)}</td><td>${esc(l.phase)}</td><td>${esc(l.subject)}</td><td>${esc(l.person)}</td><td>${esc(l.detail)}</td><td>${pill(l.status)}</td><td>${l.progress}%</td><td>${esc(l.notes)}</td></tr>`);$('historyTable').innerHTML=table(rows,['Fecha','Fase','Elemento','Responsable','Movimiento','Estado','Avance','Observaciones'])}
function renderAnalytics(){let sp=cur('spaces'),ts=cur('tests'),ds=cur('docs');let img=sp.length?Math.round(sp.reduce((a,s)=>a+currentProgress('imagen',s.id).progress,0)/sp.length):0,cl=sp.length?Math.round(sp.reduce((a,s)=>a+currentProgress('clonacion',s.id).progress,0)/sp.length):0;$('analyticsPhases').innerHTML=[bar('Realización de imagen',img),bar('Clonación',cl),bar('Pruebas de software',ts.length?Math.round(ts.filter(t=>t.approval==='Aprobado').length/ts.length*100):0),bar('Documentación',docPercent())].join('');$('analyticsTests').innerHTML=`<p>Software-docente asignados: <b>${ts.length}</b> · Pruebas realizadas: <b>${ts.filter(t=>t.status==='Prueba realizada').length}</b> · Aprobados: <b>${ts.filter(t=>t.approval==='Aprobado').length}</b> · Pendientes: <b>${ts.filter(t=>t.approval==='Pendiente').length}</b> · No aprobados: <b>${ts.filter(t=>t.approval==='No aprobado').length}</b> · Docente no asistió: <b>${ts.filter(t=>t.status==='Docente no asistió').length}</b> · Flujos enviados: <b>${ts.filter(t=>t.workflow==='Sí').length}</b></p>`;let ppl=activePeople(),rows=ppl.map(p=>{let own=ds.filter(d=>String(d.personId)===String(p.id));return `<tr><td>${esc(p.name)}</td><td>${esc(p.type)}</td><td>${own.filter(d=>d.status==='Entregado').length}/${own.length}</td><td>${own.length?Math.round(own.filter(d=>d.status==='Entregado').length/own.length*100):0}%</td></tr>`});$('analyticsDocs').innerHTML=table(rows,['Responsable','Tipo','Documentos entregados','Cumplimiento'])}

function parseCSV(text){let first=(text.split(/\r?\n/)[0]||''),delim=first.includes(';')?';':',';let out=[],row=[],cell='',quoted=false;for(let i=0;i<text.length;i++){let c=text[i];if(c==='"'){if(quoted&&text[i+1]==='"'){cell+='"';i++}else quoted=!quoted}else if(c===delim&&!quoted){row.push(cell.trim());cell=''}else if((c==='\n'||c==='\r')&&!quoted){if(c==='\r'&&text[i+1]==='\n')i++;row.push(cell.trim());if(row.some(v=>v!==''))out.push(row);row=[];cell=''}else cell+=c}row.push(cell.trim());if(row.some(v=>v!==''))out.push(row);return out}
function download(name,content,type='text/csv;charset=utf-8'){let a=document.createElement('a'),u=URL.createObjectURL(new Blob([content],{type}));a.href=u;a.download=name;a.click();setTimeout(()=>URL.revokeObjectURL(u),1000)}

document.querySelectorAll('.tab').forEach(b=>b.addEventListener('click',()=>{document.querySelectorAll('.tab').forEach(x=>x.classList.toggle('active',x===b));['dashboard','tracking','spaces','people','history','analytics'].forEach(p=>$(p).classList.toggle('hidden',p!==b.dataset.page));render()}));
document.querySelectorAll('.subtab').forEach(b=>b.addEventListener('click',()=>{document.querySelectorAll('.subtab').forEach(x=>x.classList.toggle('active',x===b));['imagen','software','clonacion','documentacion'].forEach(p=>$('phase-'+p).classList.toggle('hidden',p!==b.dataset.phase))}));
$('semester').addEventListener('change',render);

$('newSemester').onclick=async()=>{let s=prompt('Escribe el semestre nuevo (ejemplo: 2027-1):');if(!s)return;s=s.trim();if(!/^\d{4}-[12]$/.test(s))return alert('Usa el formato AAAA-1 o AAAA-2.');try{await api(`{{ route('mpa.semestres.store') }}`,'POST',{code:s});await sync();$('semester').value=s;render();}catch(e){alert(e.message)}};
$('imgSpace').onchange=()=>updateSpaceAux('img');$('cloneSpace').onchange=()=>updateSpaceAux('clone');
$('saveImage').onclick=()=>saveSpaceProgress('imagen');$('saveClone').onclick=()=>saveSpaceProgress('clonacion');

$('addSoftware').onclick=async()=>{let name=$('softwareName').value.trim();if(!name)return alert('Escribe el nombre del software.');try{await api(`{{ route('mpa.software.store') }}`,'POST',{semester:sem(),name});$('softwareName').value='';await sync();}catch(e){alert(e.message)}};

$('saveTest').onclick=async()=>{
    let sid=$('testSoftware').value,teacher=$('testTeacher').value.trim();
    if(!sid||!teacher)return alert('Selecciona el software y escribe el nombre del docente.');
    try{
        await api(`{{ route('mpa.pruebas.store') }}`,'POST',{
            id: $('saveTest').dataset.edit || null,
            semester: sem(),
            software_id: sid,
            teacher,
            aux: $('testAux').value,
            date: $('testDate').value,
            status: $('testStatus').value,
            approval: $('testApproval').value,
            workflow: $('testWorkflow').value,
            notes: $('testNotes').value.trim()
        });
        delete $('saveTest').dataset.edit;$('testTeacher').value='';$('testNotes').value='';
        await sync();
        alert('Prueba guardada. Cada docente y software tiene un único registro vigente.');
    }catch(e){alert(e.message)}
};
$('testSearch').oninput=renderTests;$('testFilter').onchange=renderTests;

$('saveDoc').onclick=async()=>{
    let personId=$('docPerson').value;
    if(!personId)return alert('Primero agrega auxiliares o aprendices en Responsables.');
    try{
        await api(`{{ route('mpa.docs.store') }}`,'POST',{
            id: $('saveDoc').dataset.edit || null,
            semester: sem(),
            person_id: personId,
            type: $('docType').value,
            status: $('docStatus').value,
            date: $('docDate').value,
            notes: $('docNotes').value.trim()
        });
        delete $('saveDoc').dataset.edit;$('docNotes').value='';
        await sync();
        alert('Seguimiento documental guardado.');
    }catch(e){alert(e.message)}
};

$('addSpace').onclick=async()=>{
    let name=$('spaceName').value.trim();
    if(!name)return alert('Escribe el nombre del espacio.');
    try{
        await api(`{{ route('mpa.espacios.store') }}`,'POST',{
            id: $('addSpace').dataset.edit || null,
            semester: sem(),
            name,
            qty: Number($('spaceQty').value)||0,
            aux: $('spaceAux').value.trim(),
            period: $('spacePeriod').value
        });
        delete $('addSpace').dataset.edit;$('spaceName').value='';$('spaceQty').value=0;$('spaceAux').value='';
        await sync();
    }catch(e){alert(e.message)}
};
$('searchSpace').oninput=renderSpaces;
$('deleteAllSpaces').onclick=async()=>{if(confirm(`¿Eliminar los ${cur('spaces').length} espacios del semestre ${sem()}? Los registros históricos se conservarán.`)){try{await api(`{{ url('/mpa/espacios-semestre') }}/${sem()}`,'DELETE');await sync();}catch(e){alert(e.message)}}};

$('csvTemplate').onclick=()=>download('plantilla_espacios_mpa.csv','\uFEFFEspacio;Cantidad de equipos;Auxiliar responsable;Periodicidad\r\n201C;30;Kevin Sánchez;Semestral\r\n','text/csv;charset=utf-8');
$('csvFile').onchange=async e=>{
    let f=e.target.files[0];if(!f)return;
    try{
        let rows=parseCSV((await f.text()).replace(/^\uFEFF/,''));
        let heads=rows.shift().map(x=>x.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,''));
        let ix=heads.findIndex(x=>x==='espacio'),iq=heads.findIndex(x=>x.includes('cantidad')),ia=heads.findIndex(x=>x.includes('auxiliar')),ip=heads.findIndex(x=>x.includes('periodicidad'));
        if(ix<0)throw Error('No se encontró la columna Espacio.');
        let parsed = rows.map(a=>({
            name: (a[ix]||'').trim(),
            qty: Number((a[iq]||'0').replace(',','.'))||0,
            aux: ia>=0?(a[ia]||'').trim():'',
            period: ip>=0?(a[ip]||'').trim():'Semestral'
        })).filter(r=>r.name!=='');
        let res = await api(`{{ route('mpa.espacios.import') }}`,'POST',{semester:sem(),rows:parsed});
        await sync();
        alert(`Se importaron o actualizaron ${res.count} espacios.`);
    }catch(err){alert('No se pudo importar el archivo: '+err.message)}
    e.target.value='';
};

$('addPerson').onclick=async()=>{
    let name=$('personName').value.trim(),type=$('personType').value;
    if(!name)return alert('Escribe el nombre.');
    try{
        await api(`{{ route('mpa.people.store') }}`,'POST',{semester:sem(),name,type});
        $('personName').value='';
        await sync();
    }catch(e){alert(e.message)}
};

$('historySearch').oninput=renderHistory;$('historyPhase').onchange=renderHistory;
$('exportHistory').onclick=()=>{let q=$('historySearch').value.toLowerCase(),phase=$('historyPhase').value,rows=cur('logs').filter(l=>(!phase||l.phase===phase)&&(`${l.subject} ${l.person} ${l.phase} ${l.detail} ${l.notes}`).toLowerCase().includes(q));let cols=[['Fecha','date'],['Fase','phase'],['Elemento','subject'],['Responsable','person'],['Movimiento','detail'],['Estado','status'],['Avance (%)','progress'],['Observaciones','notes']];let csv=[cols.map(c=>c[0]).join(';'),...rows.map(r=>cols.map(c=>'"'+String(r[c[1]]??'').replace(/"/g,'""')+'"').join(';'))].join('\r\n');download(`historial_mpa_${sem()}${phase?'_'+phase.replaceAll(' ','_'):''}.csv`,'\uFEFF'+csv)};
$('backupBtn').onclick=()=>download(`respaldo_mpa_${sem()}.json`,JSON.stringify(data,null,2),'application/json');
$('restoreBtn').onclick=()=>$('restoreFile').click();
$('restoreFile').onchange=async e=>{
    let f=e.target.files[0];if(!f)return;
    try{
        let d=JSON.parse(await f.text());
        if(!Array.isArray(d.spaces)||!Array.isArray(d.semesters)||!Array.isArray(d.logs))throw Error('Estructura de respaldo no válida');
        if(!confirm('Restaurar reemplazará los datos en la base de datos. ¿Deseas continuar?'))return;
        await api(`{{ route('mpa.restore') }}`,'POST',d);
        await sync();
        alert('Respaldo restaurado correctamente en MySQL.');
    }catch(err){alert('No se pudo restaurar: '+err.message)}
    e.target.value='';
};

['imgDate','cloneDate','testDate','docDate'].forEach(id=>$(id).value=today());
sync();
</script></body></html>