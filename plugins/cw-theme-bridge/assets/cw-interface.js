/* Local UI from cs-theme-1-christoph 91d1482, isolated from external media. */
(function(){
var $=function(s,c){return[].slice.call((c||document).querySelectorAll(s))};
addEventListener('scroll',function(){var h=document.documentElement;var pg=document.getElementById('pg');if(!pg)return;pg.style.width=(h.scrollTop/(h.scrollHeight-h.clientHeight)*100)+'%'},{passive:true});
var io=typeof IntersectionObserver==='function'?new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){e.target.classList.add('on');if(e.target.id=='fg')e.target.classList.add('go');io.unobserve(e.target)}})},{threshold:.15}):null;
if(io){$('.rv,#fg').forEach(function(e){io.observe(e)})}else{$('.rv,#fg').forEach(function(e){e.classList.add('on')})}
var reduceMotion=matchMedia('(prefers-reduced-motion: reduce)').matches,countEls=$('[data-n]');
function statValue(el){return el.querySelector('.stat-value')||el}
function showCountFinal(el){statValue(el).textContent=el.dataset.n;el.setAttribute('aria-label',el.dataset.n+(el.dataset.suffix||''));el.dataset.counted='true'}
function animateCount(el){var n=Number(el.dataset.n),value=statValue(el),start=performance.now(),duration=1500;if(!Number.isFinite(n)){showCountFinal(el);return}value.textContent='0';function tick(now){var progress=Math.min((now-start)/duration,1),ease=1-Math.pow(1-progress,3);value.textContent=Math.round(n*ease);if(progress<1){requestAnimationFrame(tick)}else{value.textContent=n;el.setAttribute('aria-label',n+(el.dataset.suffix||''));el.dataset.counted='true'}}requestAnimationFrame(tick)}
var co=null;
if(reduceMotion){countEls.forEach(showCountFinal)}else if(typeof IntersectionObserver==='function'){try{co=new IntersectionObserver(function(es){es.forEach(function(e){if(!e.isIntersecting||e.target.dataset.counted==='true')return;var el=e.target;co.unobserve(el);animateCount(el)})},{threshold:.35});countEls.forEach(function(el){statValue(el).textContent='0'});requestAnimationFrame(function(){countEls.forEach(function(el){if(el.dataset.counted==='true')return;co.observe(el);if(el.getBoundingClientRect().top<innerHeight&&el.getBoundingClientRect().bottom>0)setTimeout(function(){if(el.dataset.counted!=='true')showCountFinal(el)},2200)})})}catch(e){countEls.forEach(showCountFinal)}}else{countEls.forEach(showCountFinal)}
$('.tb').forEach(function(b){b.onclick=function(){$('.tb').forEach(function(x){x.setAttribute('aria-selected',x==b);x.tabIndex=x===b?0:-1});$('.tp').forEach(function(p){p.classList.toggle('on',p.id==b.getAttribute('aria-controls'))})};b.onkeydown=function(e){if(e.key!=='ArrowRight'&&e.key!=='ArrowDown'&&e.key!=='ArrowLeft'&&e.key!=='ArrowUp')return;e.preventDefault();var i=$('.tb').indexOf(b),next=(i+(e.key==='ArrowRight'||e.key==='ArrowDown'?1:-1)+$('.tb').length)%$('.tb').length;$('.tb')[next].focus();$('.tb')[next].click()}});
$('.slider').forEach(function(slider){var tr=slider.querySelector('.track'),slides=tr?$('blockquote',tr):[],prev=slider.querySelector('.ctl .ar:first-child'),next=slider.querySelector('.ctl .ar:nth-child(2)'),dt=slider.querySelector('.dots');if(!tr||!slides.length||!prev||!next||!dt)return;dt.replaceChildren();slides.forEach(function(){dt.appendChild(document.createElement('i'))});var dots=$('i',dt),current=0,timer=null,hovered=false,focused=false;function position(i){return Math.max(0,slides[i].offsetLeft-tr.offsetLeft)}function update(){dots.forEach(function(dot,i){dot.classList.toggle('on',i===current)})}function nearest(){var left=tr.scrollLeft;return slides.reduce(function(best,slide,i){return Math.abs(position(i)-left)<Math.abs(position(best)-left)?i:best},0)}function stop(){if(timer){clearTimeout(timer);timer=null}}function schedule(){stop();if(reduceMotion||slides.length<2||document.hidden||hovered||focused)return;timer=setTimeout(function(){go(current+1)},6000)}function go(index){current=(index+slides.length)%slides.length;tr.scrollTo({left:position(current),behavior:'smooth'});update();schedule()}function sync(){current=nearest();update()}tr.addEventListener('scroll',sync,{passive:true});slider.addEventListener('mouseenter',function(){hovered=true;stop()});slider.addEventListener('mouseleave',function(){hovered=false;schedule()});slider.addEventListener('focusin',function(){focused=true;stop()});slider.addEventListener('focusout',function(e){if(!slider.contains(e.relatedTarget)){focused=false;schedule()}});prev.addEventListener('click',function(){go(current-1)});next.addEventListener('click',function(){go(current+1)});document.addEventListener('visibilitychange',function(){if(document.hidden)stop();else schedule()});update();schedule()});
// Some Gutenberg imports lose the category on the card, but retain the filter.
$('.chips').forEach(function(group) {
  const section = group.closest('section');
  if (!section) return;
  const cards = $('.plans .plan',section);
  const buttons = $('.chip[data-f]',group);
  function category(card) {
    if (card.dataset.c) return card.dataset.c;
    const heading = card.querySelector('h3')?.textContent.trim() || '';
    if (/^Gruppencoaching/i.test(heading)) return 'g';
    if (/Release/i.test(heading)) return 'r';
    if (/^(Einzel|Biomechanische Analyse)/i.test(heading)) return 'e';
    return '';
  }
  buttons.forEach(function(button) {
    button.addEventListener('click',function() {
      const filter = button.dataset.f;
      const matches = cards.filter(card => category(card) === filter);
      const all = filter === 'all' || !matches.length;
      buttons.forEach(item => item.setAttribute('aria-pressed',String(all ? item.dataset.f === 'all' : item === button)));
      cards.forEach(card => { card.hidden = !all && !matches.includes(card); });
    });
  });
});
$('details').forEach(function(d){d.addEventListener('toggle',function(){if(!d.open)return;$('details').forEach(function(other){if(other!==d)other.open=false})})});
$('form.f').forEach(function(f){f.addEventListener('submit',function(ev){ev.preventDefault();var d=new FormData(f);location.href='mailto:biomechanik.wimmersberger@gmail.com?subject='+encodeURIComponent('Gratis-Coaching Anfrage')+'&body='+encodeURIComponent(d.get('m')+'\n\n'+d.get('n')+' ('+d.get('e')+')')})});
var menuToggle=document.querySelector('.menu-toggle'),mobileMenu=document.getElementById('mobile-menu');
function replaceContactIcons(){/* Contact icons use the exact published SVG assets via CSS masks. */}
replaceContactIcons();
function closeMobileMenu(){if(!menuToggle||!mobileMenu)return;mobileMenu.classList.remove('is-open');menuToggle.setAttribute('aria-expanded','false');menuToggle.setAttribute('aria-label','Menü öffnen')}
if(menuToggle&&mobileMenu){
  menuToggle.addEventListener('click',function(){
    var open=mobileMenu.classList.toggle('is-open');
    menuToggle.setAttribute('aria-expanded',open?'true':'false');
    menuToggle.setAttribute('aria-label',open?'Menü schließen':'Menü öffnen');
  });
  matchMedia('(max-width:1249px)').addEventListener('change',closeMobileMenu);
  mobileMenu.querySelectorAll('a').forEach(function(a){a.addEventListener('click',closeMobileMenu)});
  addEventListener('keydown',function(e){
    if(e.key==='Escape' && mobileMenu.classList.contains('is-open')){
      closeMobileMenu();
      menuToggle.focus();
    }
  });
}

(function(){
  var blogHref=new URL('blog/',document.querySelector('.site-footer-logo')?.href || location.origin).pathname;
  if(mobileMenu&&!Array.prototype.some.call(mobileMenu.querySelectorAll('a'),function(a){return a.textContent.trim()==='Blog'})){var li=document.createElement('li');li.innerHTML='<a href="'+blogHref+'">Blog</a>';mobileMenu.querySelector('ul').appendChild(li)}
  var footer=document.querySelector('.site-footer');
  if(footer){
    var menu=footer.querySelector('.site-footer-links');
    if(menu&&!Array.prototype.some.call(menu.querySelectorAll('a'),function(a){return a.textContent.trim()==='Blog'})){var item=document.createElement('li');item.innerHTML='<a href="'+blogHref+'">Blog</a>';menu.appendChild(item)}
    var legal=footer.querySelector('.site-footer-legal'),social=footer.querySelector('.site-footer-social');
    if(legal&&social&&social.parentNode&&legal.parentNode!==social.parentNode) social.parentNode.appendChild(legal);
    footer.querySelectorAll('.site-footer-contact a[href^="https://wa.me/"] span:last-child').forEach(function(span){span.textContent=span.textContent.replace(/^WhatsApp:\s*/,'').replace(/^0043\s/,'+43 ')})
  }
})();


/* CW 1.5: Consent-neutral video carousel. Never set/remove iframe src. */
(function () {
  'use strict';
  var root = document.getElementById('praxis');
  if (!root) return;
  var track = root.querySelector('.praxis-track');
  if (!track) return;
  var slides = Array.from(track.children).filter(function (x) { return x.matches('article.card, article'); });
  if (!slides.length) return;
  var prev = root.querySelector('.ctl .ar:first-child');
  var next = root.querySelector('.ctl .ar:nth-child(2)');
  var dots = Array.from(root.querySelectorAll('.dots button'));
  var active = 0;
  function update() {
    var columns = window.matchMedia('(min-width:1200px)').matches ? 2 : 1;
    slides.forEach(function (slide, i) {
      var position = (i - active + slides.length) % slides.length;
      slide.hidden = position >= columns;
      slide.inert = position >= columns;
      slide.style.order = position;
      // Do not touch iframes or cookie-consent state here.
    });
    dots.forEach(function (dot, i) {
      if (i === active) dot.setAttribute('aria-current', 'true');
      else dot.removeAttribute('aria-current');
    });
  }
  function show(index) { active = (index + slides.length) % slides.length; update(); }
  if (prev) prev.addEventListener('click', function () { show(active - 1); });
  if (next) next.addEventListener('click', function () { show(active + 1); });
  dots.forEach(function (dot, i) { dot.addEventListener('click', function () { show(i); }); });
  root.addEventListener('keydown', function (e) {
    if (e.key === 'ArrowLeft' || e.key === 'ArrowRight') {
      e.preventDefault(); show(active + (e.key === 'ArrowRight' ? 1 : -1));
    }
  });
  var touchX = null, touchY = null;
  track.addEventListener('touchstart', function(e) {
    if (e.touches.length === 1) { touchX = e.touches[0].clientX; touchY = e.touches[0].clientY; }
  }, {passive:true});
  track.addEventListener('touchend', function(e) {
    if (touchX === null) return;
    var dx = e.changedTouches[0].clientX-touchX;
    var dy = e.changedTouches[0].clientY-touchY;
    touchX = null; touchY = null;
    if (Math.abs(dx) >= 50 && Math.abs(dx) > Math.abs(dy)) show(active + (dx < 0 ? 1 : -1));
  }, {passive:true});
  window.addEventListener('resize', update, {passive:true});
  update();
})();

})();
