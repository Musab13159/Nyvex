document.addEventListener('DOMContentLoaded',()=>{
  const header=document.querySelector('.site-header');
  const onScroll=()=>header?.classList.toggle('scrolled',window.scrollY>18);
  onScroll();window.addEventListener('scroll',onScroll,{passive:true});
  const heroVideo=document.querySelector('.hero-background-video');
  if(heroVideo&&!matchMedia('(prefers-reduced-motion: reduce)').matches){heroVideo.play().catch(()=>{})}
  const toggle=document.querySelector('.menu-toggle');const nav=document.querySelector('.primary-nav');
  toggle?.addEventListener('click',()=>{const open=toggle.getAttribute('aria-expanded')!=='true';toggle.setAttribute('aria-expanded',String(open));toggle.setAttribute('aria-label',open?'Menu sluiten':'Menu openen');nav?.classList.toggle('open',open)});
  nav?.querySelectorAll('a').forEach(a=>a.addEventListener('click',()=>{toggle?.setAttribute('aria-expanded','false');toggle?.setAttribute('aria-label','Menu openen');nav.classList.remove('open')}));
  const closeNav=()=>{toggle?.setAttribute('aria-expanded','false');toggle?.setAttribute('aria-label','Menu openen');nav?.classList.remove('open')};
  document.addEventListener('click',event=>{if(nav?.classList.contains('open')&&!event.target.closest('.nav-wrap'))closeNav()});
  document.addEventListener('keydown',event=>{if(event.key==='Escape'&&nav?.classList.contains('open')){closeNav();toggle?.focus()}});
  const languageButton=document.querySelector('.language-current');const languageMenu=document.querySelector('.language-menu');
  const activeLanguage=localStorage.getItem('nyvex-language')==='en'?'EN':'NL';
  document.documentElement.lang=activeLanguage==='EN'?'en':'nl';
  if(languageButton)languageButton.innerHTML=`${activeLanguage} <span aria-hidden="true">⌄</span>`;
  if(activeLanguage==='EN')window.nyvexApplyEnglish?.();
  const consentKey='nyvex-cookie-consent-v2';
  const cookieCopy=activeLanguage==='EN'?{
    title:'Your cookie choice',text:'We use browser storage for your language and cookie preferences. This site currently does not use analytics or advertising cookies. Your choice is saved in this browser.',accept:'Accept',reject:'Refuse',settings:'Cookie settings',policy:'Cookie policy'
  }:{
    title:'Jouw cookiekeuze',text:'We gebruiken browseropslag voor je taal- en cookievoorkeur. Deze website gebruikt op dit moment geen analytics- of advertentiecookies. Je keuze wordt in deze browser bewaard.',accept:'Accepteren',reject:'Weigeren',settings:'Cookie-instellingen',policy:'Cookiebeleid'
  };
  const cookieBanner=document.createElement('section');
  cookieBanner.className='cookie-consent';cookieBanner.setAttribute('aria-label',cookieCopy.title);cookieBanner.setAttribute('aria-live','polite');
  cookieBanner.innerHTML=`<div class="cookie-consent-copy"><strong>${cookieCopy.title}</strong><p>${cookieCopy.text} <a href="${location.pathname.includes('/projects/')?'../':''}cookies.html">${cookieCopy.policy}</a></p></div><div class="cookie-consent-actions"><button type="button" class="cookie-reject">${cookieCopy.reject}</button><button type="button" class="cookie-accept">${cookieCopy.accept}</button></div>`;
  const cookieSettings=document.createElement('button');cookieSettings.type='button';cookieSettings.className='cookie-settings';cookieSettings.textContent=cookieCopy.settings;
  document.body.append(cookieBanner,cookieSettings);
  const showCookieBanner=()=>{cookieBanner.hidden=false;cookieSettings.hidden=true};
  const saveCookieChoice=choice=>{try{localStorage.setItem(consentKey,JSON.stringify({choice,updatedAt:new Date().toISOString()}))}catch{}cookieBanner.hidden=true;cookieSettings.hidden=false};
  try{const saved=JSON.parse(localStorage.getItem(consentKey)||'null');if(saved?.choice==='accepted'||saved?.choice==='rejected'){cookieBanner.hidden=true;cookieSettings.hidden=false}else{cookieBanner.hidden=false;cookieSettings.hidden=true}}catch{cookieBanner.hidden=false;cookieSettings.hidden=true}
  cookieBanner.querySelector('.cookie-accept').addEventListener('click',()=>saveCookieChoice('accepted'));
  cookieBanner.querySelector('.cookie-reject').addEventListener('click',()=>saveCookieChoice('rejected'));
  cookieSettings.addEventListener('click',showCookieBanner);
  languageButton?.addEventListener('click',()=>{const open=languageButton.getAttribute('aria-expanded')!=='true';languageButton.setAttribute('aria-expanded',String(open));if(languageMenu)languageMenu.hidden=!open});
  const setLanguage=code=>{localStorage.setItem('nyvex-language',code);location.reload()};
  languageMenu?.querySelectorAll('[data-language]').forEach(option=>option.addEventListener('click',()=>setLanguage(option.dataset.language)));
  document.addEventListener('click',event=>{if(languageMenu&&!event.target.closest('.language-switch')){languageMenu.hidden=true;languageButton?.setAttribute('aria-expanded','false')}});
  languageButton?.addEventListener('keydown',event=>{if(event.key==='Escape'){languageMenu.hidden=true;languageButton.setAttribute('aria-expanded','false')}});
  document.querySelectorAll('.faq-question').forEach(button=>button.addEventListener('click',()=>{const expanded=button.getAttribute('aria-expanded')==='true';button.setAttribute('aria-expanded',String(!expanded))}));
  const reveals=document.querySelectorAll('main section:not(.hero),.service-item,.why-grid article,.steps article,.work-card,.service-costs article');
  const revealGroups=new Map();
  reveals.forEach(el=>{el.setAttribute('data-reveal','');const group=el.parentElement;const index=revealGroups.get(group)||0;el.style.setProperty('--reveal-delay',`${index*85}ms`);revealGroups.set(group,index+1)});
  if('IntersectionObserver'in window&&!matchMedia('(prefers-reduced-motion: reduce)').matches){const observer=new IntersectionObserver(entries=>entries.forEach(entry=>{if(entry.isIntersecting){entry.target.classList.add('is-visible');observer.unobserve(entry.target)}}),{threshold:.12});reveals.forEach(el=>observer.observe(el))}else reveals.forEach(el=>el.classList.add('is-visible'));
  const form=document.querySelector('.contact-form');
  if(form){const status=form.querySelector('.form-status');const token=form.querySelector('[data-csrf]');fetch('backend/csrf.php',{credentials:'same-origin',headers:{Accept:'application/json'}}).then(r=>r.ok?r.json():Promise.reject()).then(d=>token.value=d.token).catch(()=>{if(status){status.textContent='Het formulier kan nu niet worden voorbereid. Probeer het later opnieuw.';status.className='form-status error'}});
    form.addEventListener('submit',async e=>{e.preventDefault();if(!form.reportValidity())return;if(!token.value){status.textContent='Het beveiligde formulier wordt nog geladen. Probeer het zo opnieuw.';status.className='form-status error';return}const submit=form.querySelector('[type=submit]');submit.disabled=true;submit.style.opacity='.65';status.textContent='Aanvraag wordt verstuurd…';status.className='form-status';try{const response=await fetch(form.action,{method:'POST',body:new FormData(form),credentials:'same-origin',headers:{Accept:'application/json'}});const data=await response.json();if(!response.ok)throw new Error(data.message||'Versturen is niet gelukt.');status.textContent=document.documentElement.lang==='en'?window.nyvexTranslateText(data.message):data.message;status.className='form-status success';form.reset();token.value='';fetch('backend/csrf.php',{credentials:'same-origin',headers:{Accept:'application/json'}}).then(r=>r.json()).then(d=>token.value=d.token).catch(()=>{})}catch(err){status.textContent=err.message||'Er ging iets mis. Probeer het later opnieuw.';status.className='form-status error'}finally{submit.disabled=false;submit.style.opacity=''}})
  }
});
