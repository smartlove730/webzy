// Run with a locally installed Playwright, or set PLAYWRIGHT_MODULE to its absolute module path.
const { chromium } = await import(process.env.PLAYWRIGHT_MODULE || 'playwright');
import { fileURLToPath } from 'node:url';
import fs from 'node:fs/promises';
const browser=await chromium.launch({...(process.env.CHROME_EXECUTABLE ? { executablePath: process.env.CHROME_EXECUTABLE } : {}),headless:true,args:['--no-sandbox']});
const results={viewports:[],errors:[],warnings:[],links:[]};
const context=await browser.newContext();
const page=await context.newPage();
page.on('pageerror',e=>results.errors.push(e.message));
page.on('console',msg=>{if(msg.type()==='warning'||msg.type()==='error')results.warnings.push(msg.text());});
await page.addInitScript(()=>{
 window.__layoutShifts=[];window.__longTasks=[];window.__lcp=[];
 new PerformanceObserver(list=>{for(const e of list.getEntries())if(!e.hadRecentInput)window.__layoutShifts.push(e.value)}).observe({type:'layout-shift',buffered:true});
 new PerformanceObserver(list=>{for(const e of list.getEntries())window.__longTasks.push(e.duration)}).observe({type:'longtask',buffered:true});
 new PerformanceObserver(list=>{for(const e of list.getEntries())window.__lcp.push(e.startTime)}).observe({type:'largest-contentful-paint',buffered:true});
});
const state=()=>page.evaluate(()=>{
 const selectors=['.digital-assembly','.ui-intro','.plane-interface','.plane-logic','.plane-foundation','.eco-node','.stage-scale','.responsive-device'];
 return Object.fromEntries(selectors.map(sel=>{const s=getComputedStyle(document.querySelector(sel));return[sel,[s.transform,s.opacity]]}));
});
const captureDir = fileURLToPath(new URL('.', import.meta.url));
const homepage = process.env.HOMEPAGE_URL || 'https://webzy.co.in';
for(const [width,height] of [[1440,1000],[1920,1080],[1024,768],[768,1024],[390,844],[320,740],[844,390]]){
 await page.setViewportSize({width,height});
 await page.goto(homepage,{waitUntil:'networkidle'});
 await page.waitForTimeout(300);
 const r={width,height,samples:[],reverseStable:true,overflow:false,blankStage:false};
 const chapters=await page.locator('[data-scene]').evaluateAll(els=>els.map(el=>({id:el.id,top:el.offsetTop,height:el.offsetHeight})));
 for(const c of chapters){
  const target=c.top+(c.id==='beginning'?0:Math.min(100,height*.1));
  await page.evaluate(y=>scrollTo(0,y),target);await page.waitForTimeout(80);
  const forward=await state();
  await page.evaluate(y=>scrollTo(0,y),target+height*.35);await page.waitForTimeout(60);
  await page.evaluate(y=>scrollTo(0,y),target);await page.waitForTimeout(80);
  const reverse=await state();
  if(JSON.stringify(forward)!==JSON.stringify(reverse))r.reverseStable=false;
  const detail=await page.evaluate(id=>{
   const el=document.getElementById(id),h=el.querySelector('h1,h2');const hr=h.getBoundingClientRect();const sr=document.querySelector('.digital-stage').getBoundingClientRect();
   return{id,scrollY,overflow:document.documentElement.scrollWidth>innerWidth,headingWidth:hr.width,headingRight:hr.right,stageTop:sr.top,stageHeight:sr.height,state:document.querySelector('.stage-state').textContent};
  },c.id);
  r.overflow ||=detail.overflow;r.blankStage ||=detail.stageHeight===0;r.samples.push(detail);
  if([1440,390,320].includes(width))await page.screenshot({path:`${captureDir}/${width}-${c.id}.png`});
 }
 await page.evaluate(()=>scrollTo(0,0));await page.waitForTimeout(150);
 if(width<992){
  await page.locator('#header-mobile-toggle').click();
  r.menuOpen=await page.locator('#header-mobile-nav').evaluate(el=>el.classList.contains('open')&&!el.inert);
  await page.keyboard.press('Escape');
  r.menuClosed=await page.locator('#header-mobile-nav').evaluate(el=>!el.classList.contains('open')&&el.inert);
 }
 r.metrics=await page.evaluate(()=>({cls:window.__layoutShifts.reduce((a,b)=>a+b,0),lcp:window.__lcp.at(-1),longTasks:window.__longTasks.length,resources:performance.getEntriesByType('resource').map(e=>({name:e.name,bytes:e.transferSize}))}));
 results.viewports.push(r);
}
// Resize repeatedly at an intermediate story position, including crossing the breakpoint.
await page.setViewportSize({width:1440,height:1000});await page.goto(homepage,{waitUntil:'networkidle'});
for(const width of [390,1024,320,1440,768,1440]){
 await page.setViewportSize({width,height:900});await page.waitForTimeout(450);
 await page.locator('#development').evaluate(el=>scrollTo(0,el.offsetTop));await page.waitForTimeout(100);
}
results.resized=await page.evaluate(()=>({overflow:document.documentElement.scrollWidth>innerWidth,spacers:document.querySelectorAll('.pin-spacer').length,bodyOverflow:document.body.style.overflow}));
const moduleUrl=await page.evaluate(()=>performance.getEntriesByType('resource').find(e=>e.name.includes('/ScrollTrigger-')).name);
results.triggerCount=await page.evaluate(async url=>{const mod=await import(url);return Object.values(mod).find(v=>v?.getAll)?.getAll().length},moduleUrl);
// All internal homepage links must resolve; only read requests, no form submissions.
const links=await page.locator('main a[href]').evaluateAll(els=>[...new Set(els.map(e=>e.href))].filter(h=>h.startsWith(location.origin)&&!h.includes('#')));
for(const link of links){try{const res=await context.request.get(link,{timeout:20000});results.links.push({url:link,status:res.status()});}catch(e){results.links.push({url:link,error:e.message.split('\n')[0]});}}
// Reduced-motion and no-JavaScript remain complete, indexable documents.
await page.emulateMedia({reducedMotion:'reduce'});await page.goto(homepage,{waitUntil:'networkidle'});
results.reduced=await page.evaluate(()=>({headings:document.querySelectorAll('main h2').length,transforms:document.querySelector('.digital-assembly').style.transform,overflow:document.documentElement.scrollWidth>innerWidth}));
await page.screenshot({path:`${captureDir}/reduced-motion.png`,fullPage:true});
const nojs=await browser.newPage({javaScriptEnabled:false,viewport:{width:390,height:844}});await nojs.goto(homepage,{waitUntil:'networkidle'});
results.nojs=await nojs.evaluate(()=>({h1:document.querySelector('h1').innerText,chapters:document.querySelectorAll('[data-scene]').length,links:document.querySelectorAll('main a[href]').length,overflow:document.documentElement.scrollWidth>innerWidth}));
await fs.writeFile(`${captureDir}/browser-audit.json`,JSON.stringify(results,null,2));
console.log(JSON.stringify({viewports:results.viewports.map(({width,height,reverseStable,overflow,blankStage,menuOpen,menuClosed,metrics})=>({width,height,reverseStable,overflow,blankStage,menuOpen,menuClosed,cls:metrics.cls,lcp:metrics.lcp,bytes:metrics.resources.reduce((a,b)=>a+b.bytes,0)})),errors:results.errors,warnings:results.warnings,resized:results.resized,triggerCount:results.triggerCount,links:results.links,reduced:results.reduced,nojs:results.nojs}));
await browser.close();
const failed = results.errors.length || results.warnings.length || results.viewports.some(v => v.overflow || v.blankStage || !v.reverseStable || v.menuOpen === false || v.menuClosed === false) || results.links.some(l => l.status !== 200) || results.nojs.overflow || results.reduced.overflow || results.triggerCount !== 13;
if (failed) process.exitCode = 1;
