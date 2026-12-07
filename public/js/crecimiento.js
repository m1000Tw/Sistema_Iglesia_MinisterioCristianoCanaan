(() => {
  if(document.querySelector('.cg-blank')) return;
  const tables = [...document.querySelectorAll('.cg-table[data-section]')];
  const read = cell => {
    const input = cell?.querySelector('input');
    const value = input ? input.value : cell?.querySelector('.cg-value')?.textContent.trim();
    return value === '' || value == null || !Number.isFinite(Number(value)) ? null : Number(value);
  };
  const sum = values => values.some(v => v !== null) ? values.reduce((n,v) => n+(v??0),0) : null;
  const fmt = (v,money) => v===null?'—':money?'$ '+(v/100).toFixed(2):String(v);
  function calculate(table) {
    const money = table.dataset.money==='1';
    const values = {};
    for (const row of table.tBodies[0].rows) {
      const nums = [...row.querySelectorAll('[data-field]')].map(cell => {
        let n=read(cell); if (money && n!==null) n=Math.round(n*100);
        (values[cell.dataset.field]??=[]).push(n); return n;
      });
      row.querySelector('[data-row-total]').textContent=fmt(sum(nums),money);
    }
    for(const cell of table.querySelectorAll('[data-col-total]')) cell.textContent=fmt(sum(values[cell.dataset.colTotal]),money);
    const grand=table.querySelector('[data-grand-total]');
    if(grand) grand.textContent=fmt(sum(Object.values(values).flat()),money);
    if(money) document.querySelector('#cg-ofrenda-total').textContent=grand.textContent;
  }
  function chart() {
    const attendance=document.querySelector('[data-section="asistencia"]');
    const bars=document.querySelector('#cg-bars'),axis=document.querySelector('#cg-axis');
    if(!attendance||!bars||!axis) return;
    const values=[...attendance.tBodies[0].rows].map(row=>[sum(['adultos','jovenes'].map(k=>read(row.querySelector(`[data-field="${k}"]`)))),read(row.querySelector('[data-field="ninos"]'))]);
    const max=Math.max(20,Math.ceil(Math.max(...values.flat().map(v=>v??0))/5)*5);
    axis.replaceChildren(); bars.replaceChildren();
    for(let i=4;i>=0;i--){const tick=document.createElement('span');tick.textContent=Math.round(max*i/4);axis.append(tick);}
    const target=document.createElement('div');target.className='cg-target';target.style.bottom=(13/max*100)+'%';target.title='Visión celular: 13';bars.append(target);
    values.forEach((pair,i)=>{
      const group=document.createElement('div');group.className='cg-bar-group';
      pair.forEach((v,j)=>{const bar=document.createElement('div');bar.className='cg-bar cg-bar-'+j;bar.style.height=(Math.max(0,v??0)/max*100)+'%';bar.title=`Semana ${i+1}: ${j?'Niños':'Adultos / jóvenes'} ${v??'sin registro'}`;const label=document.createElement('span');label.textContent=v??'—';bar.append(label);group.append(bar);});
      const week=document.createElement('span');week.className='cg-week';week.textContent='Sem. '+(i+1);group.append(week);bars.append(group);
    });
  }
  function update(){tables.forEach(calculate);chart();}
  document.querySelector('#cg-form')?.addEventListener('input',update);
  document.querySelector('#cg-form')?.addEventListener('submit',event=>{
    const dates=[...event.currentTarget.querySelectorAll('input[name$="[fecha]"]')].filter(x=>x.value);
    const seen=new Set();for(const date of dates){if(seen.has(date.value)){event.preventDefault();alert('No repitas fechas de reunión dentro del mismo mes.');date.focus();return;}seen.add(date.value);}
  });
  update();
})();
