// Run from this folder with marked and playwright on NODE_PATH and Chrome installed.
const fs=require('node:fs'),path=require('node:path'),{pathToFileURL}=require('node:url');
const {chromium}=require('playwright');
async function build(audience){
const name='PSCORE-EDU-2026-'+audience+'-Guidebook';
const label=audience==='IT'?'IT Interns · Development and Maintenance':'EDU Interns · Tutoring and Matching';
 const {marked}=await import(pathToFileURL(require.resolve('marked')));
 const browser=await chromium.launch({channel:'chrome'});
 try{
 const page=await browser.newPage();
 const md=fs.readFileSync(name+'.md','utf8');
 const base=pathToFileURL(process.cwd()+'/').href;
 await page.goto(base+'guide-print.css');
 await page.setContent('<!doctype html><html lang="en"><head><meta charset="utf-8"><title>PSCORE EDU 2026 | '+label+'</title><base href="'+base+'"><style>'+fs.readFileSync('guide-print.css','utf8')+'</style></head><body>'+marked(md)+'</body></html>');
 await page.emulateMedia({media:'print'});
 const stats=await page.evaluate(async label=>{
 const nodes=[...document.body.children],pages=[],links=[];
 let main,title=label;
 for(let node of nodes){
   if(node.tagName==='HR'){node.remove();continue}
   let text=node.textContent.trim();
   let chapter=node.tagName==='H2' && /^(?:\d+\.|Appendix)/.test(text);
   if(chapter && !/^Appendix [AC]/.test(text))title=text;
   const start=chapter && !/^Appendix [AC]/.test(text);
   if(!main || start || (node.tagName==='H3' && /^(Old and new homepage|Responsive behavior|Footer$|Creating or editing|Important KBoard|Editing the form|Help a new teacher|Registration and sign-in|Account approval and profile|11\.3|11\.4)/.test(text)) || node.querySelector('img[src*="06-gutenberg"]')){
     const section=document.createElement('section');
     document.body.append(section);
     section.innerHTML='<header><b>PSCORE EDU</b><span></span></header><main></main><footer><span>'+label+'  /  2026</span><b></b></footer>';
     section.querySelector('header span').textContent=title;
     main=section.querySelector('main');
     pages.push(section);
   }
   if(chapter){
     node.id='topic'+links.length;
     links.push([node.id,text,pages.length]);
   }
   if(node.firstElementChild?.tagName==='IMG'){
     const img=node.firstElementChild;
     const figure=document.createElement('figure');
     const caption=document.createElement('figcaption');caption.textContent=img.alt;
     figure.append(img,caption);node.remove();node=figure;
   }
   main.append(node);
 }
 const cover=pages[0];cover.className='cover';
 cover.querySelector('header span').textContent='29 December 2026   /   Edition 2.4';
 cover.querySelector('main').insertAdjacentHTML('beforeend','<h3>Contents</h3><nav></nav>');
 for(const [id,text,n] of links){
   const a=document.createElement('a');a.href='#'+id;a.textContent=text;
   const b=document.createElement('b');b.textContent=n;a.append(b);
   cover.querySelector('nav').append(a);
 }
 if(document.querySelector('img[src*="01-old"]')){
 const old=document.querySelector('img[src*="01-old"]').closest('figure');
 const compare=document.createElement('div');compare.className='compare';old.before(compare);
 compare.append(...old.parentElement.querySelectorAll('figure'));
 const desktop=document.querySelector('img[src*="04-home-1440"]').closest('figure');
 desktop.className='desktop';
 const phones=document.createElement('div');
 phones.className='phones';
 const notes=document.createElement('aside');
 const [wide,narrow]=[...desktop.parentElement.querySelectorAll('figure:not(.desktop)')];
 notes.append(narrow.nextElementSibling,narrow.nextElementSibling.nextElementSibling);
 phones.append(wide,narrow,notes);
 desktop.after(phones);
 } else document.body.classList.add("edu");
 for(const list of document.querySelectorAll('main>ul,main>ol')){
    if(list.children.length>=7 && list.closest('main').querySelector('figure'))list.className='columns';
 }
 await Promise.all([...document.images].map(i=>i.decode()));
 await document.fonts.ready;
 return pages.map((p,i)=>{
   p.querySelector('footer b').textContent=(i+1)+'   /   '+pages.length;
   const m=p.querySelector('main');
   const height=()=>m.getBoundingClientRect().height;
   const max=257*96/25.4;
   const edu=document.body.classList.contains('edu');
   let size=edu?12.2:11.1,limit=130;
   if(edu && m.querySelector('img[src*="19-manual-match"]')) limit=108;
   const fit=()=>{m.style.fontSize=size+'pt';m.style.setProperty('--limit',limit+'mm')};
   fit();
   while (height()>max && size>9.55){size-=.1;fit()}
   while (height()>max && limit>60){limit-=2;fit()}
   while (height()>max && size>8.6){size-=.1;fit()}
   if(height()>max || m.scrollWidth>m.clientWidth+1)throw Error('Overflow page '+(i+1)+' '+height());
   return [i+1,Math.round(height()/max*100),size.toFixed(1),limit,m.textContent.trim().slice(0,18)].join(' ');
 });
 },label);
 console.log(stats.join('\n'));
 await page.pdf({path:name+'.pdf',preferCSSPageSize:true,printBackground:true,outline:true});
 } finally {await browser.close()}
}
const only=process.argv[2];
const run=only?build(only):build('IT').then(()=>build('Matching'));
run.catch(e=>{console.error(e);process.exitCode=1});
