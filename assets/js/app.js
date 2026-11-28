document.addEventListener('DOMContentLoaded',()=>{
  document.querySelectorAll('[data-confirm]').forEach(x=>x.addEventListener('click',e=>{if(!confirm(x.dataset.confirm))e.preventDefault()}));
  // Identify the factory-owner area for its slightly deeper command-centre styling.
  if(location.pathname.includes('/admin/')) document.body.classList.add('admin-view');
  // Stagger the cards so the dashboard arrives with a soft depth effect.
  document.querySelectorAll('.hero,.grid,.card,.pointsbox').forEach((el,i)=>{el.style.animationDelay=Math.min(i*65,420)+'ms'});
  // Gentle 3D tilt on pointer devices only; touch users keep a clean static layout.
  const finePointer=window.matchMedia('(hover:hover) and (pointer:fine)').matches;
  if(finePointer){
    document.querySelectorAll('.grid .card,.grid .pointsbox').forEach(card=>{
      card.addEventListener('pointermove',e=>{
        const r=card.getBoundingClientRect(),x=(e.clientX-r.left)/r.width,y=(e.clientY-r.top)/r.height;
        card.style.transform=`translateY(-7px) rotateX(${(0.5-y)*5}deg) rotateY(${(x-0.5)*6}deg)`;
      });
      card.addEventListener('pointerleave',()=>{card.style.transform=''});
    });
  }
});
