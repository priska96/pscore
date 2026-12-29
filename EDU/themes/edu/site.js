document.addEventListener('DOMContentLoaded',()=>{
 const localizedHome=document.querySelector('.edu-header .bar .wp-block-image a[href="/"]');
 if(localizedHome && document.documentElement.lang.toLowerCase().startsWith('en'))localizedHome.href='/en/';
 const toggle=document.querySelector('.hamburger'),menu=document.querySelector('.primary');
 toggle?.addEventListener('click',()=>toggle.setAttribute('aria-expanded',menu.classList.toggle('expanded')));
 document.querySelectorAll('.primary .menu-item-has-children').forEach(item=>{
  const button=document.createElement('button');
  button.textContent='⌄';
  button.setAttribute('aria-label',item.firstElementChild.textContent);
  button.setAttribute('aria-expanded','false');
  button.onclick=()=>button.setAttribute('aria-expanded',item.classList.toggle('opened'));
  item.firstElementChild.after(button);
 });
 document.querySelectorAll('a[href="#edu-map"],a[href="#edu-login"]').forEach(link=>{
  const dialog=document.querySelector(link.hash);
  if(dialog){
   link.onclick=e=>{e.preventDefault();dialog.showModal()};
   dialog.addEventListener('click',e=>{
    if(e.target===dialog)dialog.close();
   });
  }
 });
 const login=document.querySelector('#edu-login');
 const error=login?.querySelector('.loginfailed');
 if(error && !document.querySelector('.loginfailed:not(#edu-login *)')){
  error.setAttribute('role','alert');
  error.tabIndex=-1;
  login.showModal();
  error.focus({preventScroll:true});
  login.scrollTop=0;
  login.querySelector('.edu-dialog-body').scrollTop=0;
 }
 document.querySelectorAll('.edu-tabs').forEach(tabs=>{
  const nav=document.createElement('div');
  nav.className='choices';
  const panels=[...tabs.querySelectorAll('.edu-panel')];
  panels.forEach((panel,i)=>{
   const button=document.createElement('button'), heading=panel.querySelector('h3');
   button.textContent=heading.textContent;
   heading.hidden=true;
   button.onclick=()=>panels.forEach((p,j)=>{
    p.hidden=i!==j;
    nav.children[j].setAttribute('aria-pressed',i===j);
   });
   nav.append(button);
   const form=panel.querySelector('form.whole-search');
   if(form){
    // KBoard's legacy tab handler rewrites every page_id to 129.
    // Use the translated permalink so it cannot override the selected tab.
    form.action=window.eduSearchPages[i];
    form.querySelector('[name=page_id]')?.remove();
   }
  });
  tabs.prepend(nav);
  nav.firstChild?.click();
 });
});
