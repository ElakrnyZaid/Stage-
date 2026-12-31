document.addEventListener('submit',e=>{
 const f=e.target;
 if(f.hasAttribute('data-confirm')&&!confirm('Confirmer la suppression ?')){e.preventDefault();return}
 if(f.method==='post') f.querySelectorAll('button').forEach(b=>b.disabled=true)
});