(() => {
 const app = document.getElementById('app');
 const pages = ['home','about','exhibitions','plan','tickets','contact','faq'];
 const render = () => {
   SQ.landing.unmount(); SQ.applyDir();
   const hash = location.hash.slice(1);
   const page = pages.includes(hash) ? hash : 'home';
   const view = page === 'home' ? {html: SQ.landing.render(), mount: SQ.landing.mount} : SQ.views[page]();
   app.innerHTML = SQ.ui.navbar(page) + '<main id="main" tabindex="-1">' + view.html + '</main>' + SQ.ui.footer();
   app.querySelectorAll('a[href^="#"]').forEach(a=>{const key=a.getAttribute('href').slice(1); if(key==='login') a.href=app.dataset.login; else if(key==='book'||key==='staff-register'){a.href='#'; a.addEventListener('click',e=>{e.preventDefault(); SQ.ui.toast(SQ.lang==='ar'?'هذه الخدمة غير متاحة بعد':'This service is not available yet');});}});
   window.scrollTo(0,0); if(view.mount) view.mount();
 };
 app.addEventListener('click',e=>{const lang=e.target.closest('[data-lang]'); if(lang){SQ.lang=lang.dataset.lang; try{localStorage.setItem('sq_lang',SQ.lang);}catch(e){} render();} const menu=e.target.closest('#menu-btn'); if(menu){menu.setAttribute('aria-expanded',document.getElementById('nav-links').classList.toggle('open'));}});
 window.addEventListener('hashchange',render);
 render(); const boot=document.getElementById('boot'); if(boot){boot.classList.add('done');setTimeout(()=>boot.remove(),700);}
})();
