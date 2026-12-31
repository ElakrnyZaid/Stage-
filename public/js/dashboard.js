export function init(){
 window.lucide?.createIcons();
 document.querySelector('#theme').onclick=()=>{localStorage.theme=document.documentElement.dataset.bsTheme==='dark'?'light':'dark';location.reload()};
 document.querySelector('#menu').onclick=()=>document.body.classList.add('open');
 document.addEventListener('click',e=>{if(!e.target.closest('aside,#menu'))document.body.classList.remove('open')});
}