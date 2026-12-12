const $=s=>document.querySelector(s),$$=s=>document.querySelectorAll(s),base=document.body.dataset.base;
$('.burger').onclick=e=>e.currentTarget.setAttribute('aria-expanded',$('.menu').classList.toggle('abierto'));
const h=$('header');addEventListener('scroll',()=>h.classList.toggle('scroll',scrollY>20),{passive:true});
if('IntersectionObserver'in window){const o=new IntersectionObserver(l=>l.forEach(x=>{if(x.isIntersecting){x.target.classList.add('ver');o.unobserve(x.target)}}),{threshold:.15});$$('.rev').forEach(c=>o.observe(c))}else $$('.rev').forEach(c=>c.classList.add('ver'));
$$('.like').forEach(b=>b.onclick=()=>{const s=b.querySelector('span'),on=b.classList.toggle('on');s.textContent=+s.textContent+(on?1:-1);b.querySelector('i').className='bi bi-heart'+(on?'-fill':'')});
$('#filtro')?.addEventListener('input',e=>{const n=t=>t.normalize('NFD').replace(/\p{M}/gu,'').toLowerCase();$$('.lug a').forEach(c=>c.hidden=!n(c.textContent).includes(n(e.target.value)))});
$$('.tabs button').forEach(b=>b.onclick=()=>{$$('.tabs button').forEach(x=>x.classList.toggle('on',x===b));$$('.cristal form').forEach(f=>f.hidden=f.id!==b.dataset.f)});
fetch(base+'sesion.php').then(r=>r.json()).then(d=>{if(!d.usuario)return;const a=$('#cuenta');a.textContent='Salir ('+d.usuario+')';a.href=base+'salir.php'}).catch(()=>{});
const ida=$('[name=ida]'),reg=$('[name=regreso]');if(ida&&reg){ida.min=new Date().toLocaleDateString('en-CA');ida.onchange=()=>reg.min=ida.value||ida.min}
const f=$('#reserva');if(f){const t=()=>{const p=+f.destino.selectedOptions[0].dataset.precio||0;$('#total').textContent='$'+(p*f.clase.selectedOptions[0].dataset.x*(+f.personas.value||0)*(f.regreso.value?2:1)).toFixed(2)};f.oninput=t;t()}
