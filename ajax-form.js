
document.addEventListener('DOMContentLoaded', ()=>{
 const form=document.querySelector('form');
 if(!form) return;

 form.addEventListener('submit', async (e)=>{
   e.preventDefault();

   const data=Object.fromEntries(new FormData(form).entries());

   const r=await fetch('api.php',{
      method:'POST',
      headers:{'Content-Type':'application/json'},
      body:JSON.stringify(data)
   });

   const result=await r.json();
   alert(JSON.stringify(result));
 });
});
