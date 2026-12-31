export function charts(){
 document.querySelectorAll('canvas[data-series]').forEach(canvas=>{
 const [title,type,data]=JSON.parse(canvas.dataset.series);
 const pie=type==='doughnut', color=getComputedStyle(document.body).color;
 const labels=Object.keys(data), palette=['#655bea','#26bd99','#fa7085','#ffb95e','#46b4ea','#ad81ed','#3997a3','#ef8abd'];
 new Chart(canvas,{type,data:{labels,datasets:[{label:title,data:Object.values(data),backgroundColor:pie?palette:type==='line'?'#625af51a':'#7167eb',borderColor:pie?'transparent':'#635bef',borderRadius:5,borderWidth:pie?2:1.8,fill:true,tension:.32,maxBarThickness:34}]},
 options:{maintainAspectRatio:false,cutout:pie?'68%':undefined,plugins:{legend:{display:pie,position:'right',labels:{color,usePointStyle:true,pointStyle:'circle',padding:15,boxWidth:8,generateLabels(chart){return Chart.overrides.doughnut.plugins.legend.labels.generateLabels(chart).map((l,i)=>({...l,text:l.text+'  '+Object.values(data)[i]}))}}}},
 scales:pie?{}:{x:{grid:{display:false},ticks:{color,maxRotation:30,callback:i=>labels[i].length>13?(labels[i].includes('#')?labels[i].split(' #').pop()+' · ':'')+labels[i].slice(0,9)+'…':labels[i]}},y:{beginAtZero:true,ticks:{color,precision:0},grid:{color:'#8897ac22'}}}}})
 })
}