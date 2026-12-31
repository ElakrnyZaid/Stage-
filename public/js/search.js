import {charts} from './charts.js';
const box=document.querySelector('#global'),results=document.querySelector('#results');
let timer,seq=0,controller;
box.oninput=()=>{
 clearTimeout(timer);
 const current=++seq;
 results.hidden=true;
 if(!box.value.trim())return;
 timer=setTimeout(async()=>{
 try{
 const res=await fetch('/recherche?q='+encodeURIComponent(box.value));
 const rows=await res.json();
 if(current!==seq)return;
 results.replaceChildren();
 for(const row of rows){
 const a=document.createElement('a');a.href=row.url;a.textContent=row.label;results.append(a)
 }
 if(!rows.length)results.textContent='Aucun résultat';
 results.hidden=false
 }catch{results.hidden=true}
 },230)
};
document.addEventListener('click',e=>{if(!e.target.closest('.search'))results.hidden=true});
async function update(form){
 controller?.abort();controller=new AbortController();
 const url=form.action+'?'+new URLSearchParams(new FormData(form));
 try{
 const res=await fetch(url,{signal:controller.signal});
 if(!res.ok)throw Error();
 const doc=new DOMParser().parseFromString(await res.text(),'text/html');
 const key=document.activeElement.name;
 const pos=document.activeElement.selectionStart;
 document.querySelectorAll('canvas').forEach(c=>Chart.getChart(c)?.destroy());
 document.querySelector('main').replaceWith(doc.querySelector('main'));
 history.replaceState(null,'',url);
 window.lucide?.createIcons();charts();
 const input=document.querySelector('.filters')?.elements.namedItem(key);
 input?.focus({preventScroll:true});if(pos!=null)input?.setSelectionRange(pos,pos)
 }catch(e){if(e.name!=='AbortError')location.assign(url)}
}
let delay;
document.addEventListener('input',e=>{
 const form=e.target.closest('form.filters[method=get]');
 if(form){clearTimeout(delay);delay=setTimeout(()=>update(form),350)}
});