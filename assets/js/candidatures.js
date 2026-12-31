document.addEventListener('change',async e=>{
 const el=e.target;if(!el.matches('select[data-url]'))return;
 el.disabled=true;
 const toast=document.querySelector('#toast');
 try{
 const res=await fetch(el.dataset.url,{method:'POST',body:new URLSearchParams({_token:el.dataset.token,statut:el.value})});
 const response=await res.json();
 if(!res.ok)throw Error();
 el.dataset.status=el.value;toast.textContent=response.message;
 if(location.pathname.includes('candidatures')&&document.querySelector('.filters'))setTimeout(()=>location.reload(),700);
 }catch{el.value=el.dataset.status;toast.textContent='Une erreur est survenue.'}
 finally{el.disabled=false;toast.hidden=false;setTimeout(()=>toast.hidden=true,2600)}
});