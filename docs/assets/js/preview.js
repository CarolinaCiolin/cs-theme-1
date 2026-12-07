var $=function(s,c){return[].slice.call((c||document).querySelectorAll(s))};
addEventListener('scroll',function(){var h=document.documentElement;document.getElementById('pg').style.width=(h.scrollTop/(h.scrollHeight-h.clientHeight)*100)+'%'},{passive:true});
var io=typeof IntersectionObserver==='function'?new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){e.target.classList.add('on');if(e.target.id=='fg')e.target.classList.add('go');io.unobserve(e.target)}})},{threshold:.15}):null;
if(io){$('.rv,#fg').forEach(function(e){io.observe(e)})}else{$('.rv,#fg').forEach(function(e){e.classList.add('on')})}
var reduceMotion=matchMedia('(prefers-reduced-motion: reduce)').matches,countEls=$('[data-n]');
function statValue(el){return el.querySelector('.stat-value')||el}
function showCountFinal(el){statValue(el).textContent=el.dataset.n;el.setAttribute('aria-label',el.dataset.n+(el.dataset.suffix||''));el.dataset.counted='true'}
function animateCount(el){var n=Number(el.dataset.n),value=statValue(el),start=performance.now(),duration=1500;if(!Number.isFinite(n)){showCountFinal(el);return}value.textContent='0';function tick(now){var progress=Math.min((now-start)/duration,1),ease=1-Math.pow(1-progress,3);value.textContent=Math.round(n*ease);if(progress<1){requestAnimationFrame(tick)}else{value.textContent=n;el.setAttribute('aria-label',n+(el.dataset.suffix||''));el.dataset.counted='true'}}requestAnimationFrame(tick)}
var co=null;
if(reduceMotion){countEls.forEach(showCountFinal)}else if(typeof IntersectionObserver==='function'){try{co=new IntersectionObserver(function(es){es.forEach(function(e){if(!e.isIntersecting||e.target.dataset.counted==='true')return;var el=e.target;co.unobserve(el);animateCount(el)})},{threshold:.35});countEls.forEach(function(el){statValue(el).textContent='0'});requestAnimationFrame(function(){countEls.forEach(function(el){if(el.dataset.counted==='true')return;co.observe(el);if(el.getBoundingClientRect().top<innerHeight&&el.getBoundingClientRect().bottom>0)setTimeout(function(){if(el.dataset.counted!=='true')showCountFinal(el)},2200)})})}catch(e){countEls.forEach(showCountFinal)}}else{countEls.forEach(showCountFinal)}
$('.tb').forEach(function(b){b.onclick=function(){$('.tb').forEach(function(x){x.setAttribute('aria-selected',x==b)});$('.tp').forEach(function(p){p.classList.toggle('on',p.id==b.getAttribute('aria-controls'))})};b.onkeydown=function(e){if(e.key!=='ArrowRight'&&e.key!=='ArrowDown'&&e.key!=='ArrowLeft'&&e.key!=='ArrowUp')return;e.preventDefault();var i=$('.tb').indexOf(b),next=(i+(e.key==='ArrowRight'||e.key==='ArrowDown'?1:-1)+$('.tb').length)%$('.tb').length;$('.tb')[next].focus();$('.tb')[next].click()}});
var tr=document.getElementById('tr'),sl=tr?$('blockquote',tr):[],dt=document.getElementById('dt');
if(tr&&sl.length&&dt){sl.forEach(function(){dt.appendChild(document.createElement('i'))});
function cur(){var w=sl[0].offsetWidth+18;return Math.min(sl.length-1,Math.round(tr.scrollLeft/w))}
function upd(){var c=cur();$('i',dt).forEach(function(d,i){d.classList.toggle('on',i==c)})}
function go(d){var w=sl[0].offsetWidth+18,n=cur()+d;if(n<0)n=sl.length-1;if(n>=sl.length)n=0;tr.scrollTo({left:n*w,behavior:'smooth'})}
tr.addEventListener('scroll',upd,{passive:true});upd();
document.getElementById('pv').onclick=function(){go(-1)};document.getElementById('nx').onclick=function(){go(1)};}
$('.chip').forEach(function(c){c.onclick=function(){$('.chip').forEach(function(x){x.setAttribute('aria-pressed',x==c)});$('.plan').forEach(function(p){p.hidden=c.dataset.f!='all'&&p.dataset.c!=c.dataset.f})}});
$('details').forEach(function(d){d.addEventListener('toggle',function(){if(!d.open)return;$('details').forEach(function(other){if(other!==d)other.open=false})})});
$('form.f').forEach(function(f){f.addEventListener('submit',function(ev){ev.preventDefault();var d=new FormData(f);location.href='mailto:biomechanik.wimmersberger@gmail.com?subject='+encodeURIComponent('Gratis-Coaching Anfrage')+'&body='+encodeURIComponent(d.get('m')+'\n\n'+d.get('n')+' ('+d.get('e')+')')})});
var menuToggle=document.querySelector('.menu-toggle'),mobileMenu=document.getElementById('mobile-menu');
function replaceContactIcons(){/* Contact icons use the exact published SVG assets via CSS masks. */}
replaceContactIcons();
function closeMobileMenu(){if(!menuToggle||!mobileMenu)return;mobileMenu.classList.remove('is-open');menuToggle.setAttribute('aria-expanded','false');menuToggle.setAttribute('aria-label','Menü öffnen')}
if(menuToggle&&mobileMenu){menuToggle.addEventListener('click',function(){var open=mobileMenu.classList.toggle('is-open');menuToggle.setAttribute('aria-expanded',open?'true':'false');menuToggle.setAttribute('aria-label',open?'Menü schließen':'Menü öffnen')});mobileMenu.querySelectorAll('a').forEach(function(a){a.addEventListener('click',closeMobileMenu)});addEventListener('keydown',function(e){if(e.key==='Escape')closeMobileMenu()})}

/* Shared preview updates: Calendly is injected only where an approved placeholder exists. */
(function(){
  var placeholders=$('.calendly-placeholder');
  if(placeholders.length){
    var widget='<div class="calendly-inline-widget" data-url="https://calendly.com/biomechanik-wimmersberger?hide_landing_page_details=1&amp;hide_gdpr_banner=1" style="min-width:320px;height:700px;"></div>';
    placeholders.forEach(function(el){el.outerHTML=widget});
    if(!document.querySelector('script[data-calendly-widget]')){var script=document.createElement('script');script.type='text/javascript';script.src='https://assets.calendly.com/assets/external/widget.js';script.async=true;script.dataset.calendlyWidget='true';document.body.appendChild(script)}
  }
  var root=document.querySelector('.logo'),blogHref=root&&root.getAttribute('href').indexOf('../')===0?'../blog/':'blog/';
  if(mobileMenu&&!Array.prototype.some.call(mobileMenu.querySelectorAll('a'),function(a){return a.textContent.trim()==='Blog'})){var li=document.createElement('li');li.innerHTML='<a href="'+blogHref+'">Blog</a>';mobileMenu.querySelector('ul').appendChild(li)}
  var footer=document.querySelector('.site-footer');
  if(footer){
    var menu=footer.querySelector('.site-footer-links');
    if(menu&&!Array.prototype.some.call(menu.querySelectorAll('a'),function(a){return a.textContent.trim()==='Blog'})){var item=document.createElement('li');item.innerHTML='<a href="'+blogHref+'">Blog</a>';menu.appendChild(item)}
    var legal=footer.querySelector('.site-footer-legal'),social=footer.querySelector('.site-footer-social');
    if(legal&&social&&social.parentNode) social.parentNode.appendChild(legal);
    footer.querySelectorAll('.site-footer-contact a[href^="https://wa.me/"] span:last-child').forEach(function(span){span.textContent=span.textContent.replace(/^WhatsApp:\s*/,'').replace(/^0043\s/,'+43 ')})
  }
})();
