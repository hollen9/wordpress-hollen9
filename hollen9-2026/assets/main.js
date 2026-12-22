(function () {
  "use strict";

  /* light / dark toggle (initial value set inline in <head>) */
  var toggle = document.getElementById("theme-toggle");

  if (toggle) {
    toggle.addEventListener("click", function () {
      var next = document.documentElement.dataset.theme === "dark" ? "light" : "dark";
      if (next !== "dark" || window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
        document.documentElement.dataset.theme = next;
        try { localStorage.setItem("h9-theme", next); } catch (e) {}
        return;
      }
      if (document.querySelector(".h9-stage")) return;
      var o = document.createElement("div");
      o.className = "h9-stage";
      o.setAttribute("aria-hidden", "true");
      var welcome = location.pathname.indexOf("/en/") === 0
        ? "Welcome to the world of<br><img class='h9-inline-logo' src='/wp-content/themes/hollen9-2026/assets/ave-mujica-logo.svg' alt='Ave Mujica'>"
        : location.pathname.indexOf("/ja/") === 0
          ? "\u3088\u3046\u3053\u305d <img class='h9-inline-logo' src='/wp-content/themes/hollen9-2026/assets/ave-mujica-logo.svg' alt='Ave Mujica'> \u306e\u4e16\u754c\u3078"
          : "\u6b61\u8fce\u4f86\u5230 <img class='h9-inline-logo' src='/wp-content/themes/hollen9-2026/assets/ave-mujica-logo.svg' alt='Ave Mujica'> \u7684\u4e16\u754c";
      o.innerHTML =
        '<div class="h9-curtain l"></div><div class="h9-curtain r"></div>' +
        '<div class="h9-balance"></div><div class="h9-spotlight"></div>' +
        '<div class="h9-welcome"><img src="/wp-content/themes/hollen9-2026/assets/moon.svg?v=2" alt="">' +
        '<div>' + welcome + '</div>' +
        '</div>';
      document.body.appendChild(o);
      /* Curtain closes 0-1.4s over the light page; switch behind it once closed,
         hold closed for 1s, then open 2.4-4.0s revealing welcome + dark page. */
      setTimeout(function () {
        document.documentElement.dataset.theme = "dark";
        try { localStorage.setItem("h9-theme", "dark"); } catch (e) {}
      }, 0);
      setTimeout(function () { o.remove(); }, window.innerWidth <= 920 ? 2300 : 4100);
    });
  }

  /* mobile nav */
  var navToggle = document.getElementById("nav-toggle");
  var nav = document.getElementById("main-nav");
  if (navToggle && nav) {
    navToggle.addEventListener("click", function () {
      var open = nav.classList.toggle("open");
      navToggle.setAttribute("aria-expanded", open ? "true" : "false");
    });
  }

  /* scroll reveal with a gentle stagger */
  var items = document.querySelectorAll(".reveal");
  if ("IntersectionObserver" in window && items.length) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry, i) {
        if (entry.isIntersecting) {
          entry.target.style.transitionDelay = Math.min(i * 70, 350) + "ms";
          entry.target.classList.add("in");
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.08, rootMargin: "0px 0px -30px 0px" });
    items.forEach(function (el) { io.observe(el); });
  } else {
    items.forEach(function (el) { el.classList.add("in"); });
  }

  /* reading progress + back to top */
  var bar = document.getElementById("h9-progress");
  var top = document.getElementById("back-top");
  function onScroll() {
    var h = document.documentElement;
    var max = h.scrollHeight - h.clientHeight;
    if (bar) bar.style.width = (max > 0 ? (h.scrollTop / max) * 100 : 0) + "%";
    if (top) top.classList.toggle("show", h.scrollTop > 600);
  }
  document.addEventListener("scroll", onScroll, { passive: true });
  onScroll();
  if (top) top.addEventListener("click", function () {
    window.scrollTo({ top: 0, behavior: "smooth" });
  });

  /* logo morph: when the big header logo scrolls away, the nav logo takes over */
  var header = document.querySelector(".site-header");
  function logoMorph() {
    var threshold = header ? header.offsetHeight - 40 : 160;
    document.body.classList.toggle("nav-stuck", window.scrollY > threshold);
  }
  document.addEventListener("scroll", logoMorph, { passive: true });
  window.addEventListener("resize", logoMorph);
  logoMorph();

  /* language globe: tap to toggle (hover works on desktop) */
  var globe = document.querySelector(".lang-globe");
  if (globe) {
    globe.addEventListener("click", function (e) {
      e.stopPropagation();
      globe.parentElement.classList.toggle("open");
    });
    document.addEventListener("click", function () {
      globe.parentElement.classList.remove("open");
    });
  }

  /* mobile submenu: first tap opens, second tap follows the link */
  document.querySelectorAll(".main-nav > ul > .menu-item-has-children > a").forEach(function (a) {
    a.addEventListener("click", function (e) {
      if (window.innerWidth <= 920 && !a.parentElement.classList.contains("open")) {
        e.preventDefault();
        document.querySelectorAll(".main-nav li.open").forEach(function (li) { li.classList.remove("open"); });
        a.parentElement.classList.add("open");var bd=document.querySelector(".h9-backdrop");if(!bd){bd=document.createElement("div");bd.className="h9-backdrop";document.body.appendChild(bd);bd.onclick=function(){document.querySelectorAll(".main-nav li.open").forEach(function(li){li.classList.remove("open")});document.querySelectorAll(".h9-scroll-hint").forEach(function(h){h.style.display="none"});bd.style.display="none";};}bd.style.display="block";window._h9sy=window.scrollY;
        var bar = document.getElementById("nav-bar");
        var sub = a.parentElement.querySelector(".sub-menu");
        if (bar && sub){var b=bar.getBoundingClientRect().bottom;sub.style.top=(b+6)+"px";sub.style.maxHeight=(window.innerHeight-b-18)+"px";var h=sub.querySelector(".h9-scroll-hint");if(!h){h=document.createElement("div");h.className="h9-scroll-hint";h.textContent="⌄ "+(location.pathname.indexOf("/en/")===0?"Scroll down":location.pathname.indexOf("/ja/")===0?"下にスクロール":"往下捲動");document.body.appendChild(h);}var upd=function(){var r=sub.getBoundingClientRect();h.style.left=r.left+"px";h.style.width=r.width+"px";h.style.top=(r.bottom-36)+"px";h.style.display=(sub.scrollHeight-sub.scrollTop-sub.clientHeight>8&&a.parentElement.classList.contains("open"))?"block":"none";};sub.onscroll=upd;setTimeout(upd,50);}
      }
    });
  });


  window.addEventListener("scroll",function(){if(window._h9sy!==undefined&&Math.abs(window.scrollY-window._h9sy)>30){document.querySelectorAll(".main-nav li.open").forEach(function(li){li.classList.remove("open")});var bd=document.querySelector(".h9-backdrop");if(bd)bd.style.display="none";document.querySelectorAll(".h9-scroll-hint").forEach(function(h){h.style.display="none"});window._h9sy=undefined;}},{passive:true});
  /* search widget: one pill, FontAwesome magnifier, no repeated labels */
  document.querySelectorAll(".wp-block-search, .search-form").forEach(function (form) {
    form.classList.add("h9-search");
    var input = form.querySelector("input[type=search], input[type=text]");
    if (input) {
      var ph = input.placeholder.replace(/\.\.\.$|…$/, "");
      input.placeholder = /[\u4e00-\u9fff]/.test(ph) ? ph + "文章…" : ph + " posts…";
    }
    var btn = form.querySelector("button, input[type=submit]");
    if (btn && btn.tagName === "INPUT") {
      var nb = document.createElement("button");
      nb.type = "submit"; nb.className = btn.className;
      btn.replaceWith(nb); btn = nb;
    }
    if (btn) {
      btn.setAttribute("aria-label", "搜尋");
      btn.innerHTML = '<svg viewBox="0 0 512 512" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208zM208 352a144 144 0 1 0 0-288 144 144 0 1 0 0 288z"/></svg>';
    }
    var widget = form.closest(".widget");
    if (widget) {
      var title = widget.querySelector(".widget-title, h2, h3");
      if (title && /搜尋|Search|検索/.test(title.textContent)) title.style.display = "none";
    }
  });

  /* page-size selector on the home template */
  var select = document.querySelector(".page-size select");
  if (select) {
    select.addEventListener("change", function () {
      var url = new URL(window.location.href);
      url.searchParams.set("page_size", this.value);
      url.searchParams.delete("paged");
      window.location.href = url.toString();
    });
  }
})();

window.addEventListener("scroll",function(){if(Math.abs(window.scrollY-(window._h9sy||0))>30)document.querySelectorAll(".main-nav li.open").forEach(function(li){li.classList.remove("open")});document.querySelectorAll(".h9-scroll-hint").forEach(function(h){h.style.display="none"});},{passive:true});
window.addEventListener("touchmove",function(e){if(e.target.closest&&e.target.closest(".sub-menu"))return;if(document.querySelector(".main-nav li.open")&&Math.abs(window.scrollY-(window._h9sy||0))>30)document.querySelectorAll(".main-nav li.open").forEach(function(li){li.classList.remove("open")});document.querySelectorAll(".h9-scroll-hint").forEach(function(h){h.style.display="none"});},{passive:true});
if(location.pathname.indexOf("/ja/")===0){var m={"主旨":"件名","Name":"名前","Comment or Message":"メッセージ","Submit":"送信","技術詢問":"技術的な質問","Youtube頻道相關":"YouTubeチャンネルについて","外包請求":"外注の依頼","產品詢價":"製品の見積もり","面試邀約":"面接のご案内","法律事務":"法務関連","寄送":"送信"};document.querySelectorAll(".wpforms-field-label,.wpforms-submit,.wpforms-field select option,.wpforms-field-description").forEach(function(e){for(var k in m)if(e.textContent.trim().indexOf(k)===0)e.textContent=m[k];});}
if(location.pathname.indexOf("/ja/")===0)document.querySelectorAll(".wpforms-field-description").forEach(function(e){if(e.textContent.indexOf("請從中選擇")>=0)e.textContent="メッセージに最も合う件名を選んでください。該当する選択肢がない場合は、SNSアカウントからご連絡ください。";});
document.querySelectorAll(".h9-bgm-grid").forEach(function(g){var items=[].slice.call(g.children);if(items.length<=4)return;var page=0,per=function(){var cols=Math.max(1,Math.floor((g.clientWidth+14)/124));return cols*2;},pages=Math.ceil(items.length/per()),lang=location.pathname.indexOf("/en/")===0?1:location.pathname.indexOf("/ja/")===0?2:0,T=[["展開全部","收起","上一頁","下一頁"],["Show all","Show less","Prev","Next"],["すべて表示","閉じる","前へ","次へ"]][lang];var bar=document.createElement("div");bar.className="h9-pager";var prev=document.createElement("button"),next=document.createElement("button"),exp=document.createElement("button"),info=document.createElement("span");prev.textContent=T[2];next.textContent=T[3];exp.textContent=T[0];bar.append(prev,info,next,exp);g.after(bar);function show(){g.style.opacity=0;g.style.transform="translateX(12px)";setTimeout(function(){g.style.transition="opacity .25s,transform .25s";g.style.opacity=1;g.style.transform="none";},30);var all=g.classList.contains("expanded");var p=per();pages=Math.ceil(items.length/p);if(page>=pages)page=pages-1;items.forEach(function(it,i){it.style.display=(all||(i>=page*p&&i<page*p+p))?"":"none";});if(!g.dataset.h&&!all)g.dataset.h=g.offsetHeight;g.style.minHeight=all?"":g.dataset.h+"px";info.textContent=(page+1)+" / "+pages;prev.disabled=page===0;next.disabled=page>=pages-1;prev.style.display=next.style.display=info.style.display=all?"none":"";exp.textContent=all?T[1]:T[0];}prev.onclick=function(){page--;show();};next.onclick=function(){page++;show();};exp.onclick=function(){g.classList.toggle("expanded");show();};show();});
document.querySelectorAll(".h9-tweet-player").forEach(function(p){var bar=document.createElement("div");bar.className="h9-tweet-controls";bar.innerHTML="<button class=h9-pager-btn>←</button><span class=h9-tweet-badge></span><button class=h9-pager-btn>→</button><button class=h9-pager-btn>▶</button>";p.after(bar);var b=bar.querySelectorAll("button");b[0].onclick=function(){p.scrollBy({left:-p.clientWidth,behavior:"smooth"})};[b[0],b[1]].forEach(function(btn,i){var t;btn.addEventListener("pointerdown",function(){t=setInterval(function(){p.scrollBy({left:(i?1:-1)*20})},16)});["pointerup","pointerleave"].forEach(function(ev){btn.addEventListener(ev,function(){clearInterval(t)})})});b[1].onclick=function(){p.scrollBy({left:p.clientWidth,behavior:"smooth"})};var badge=bar.querySelector(".h9-tweet-badge"),timer=null;function upd(){badge.textContent=(Math.round(p.scrollLeft/p.clientWidth)+1)+"/"+p.children.length}upd();p.addEventListener("scroll",upd);b[2].onclick=function(){if(timer){clearInterval(timer);timer=null;b[2].textContent="▶"}else{b[2].textContent="⏸";timer=setInterval(function(){p.scrollBy({left:p.clientWidth,behavior:"smooth"})},2000)}};p.addEventListener("wheel",function(e){if(Math.abs(e.deltaY)>Math.abs(e.deltaX)){e.preventDefault();p.scrollBy({left:e.deltaY})}});});

/* BanG Dream! band logo click effect: icon (default, pure symbol solid color) / logo (full) */
(function(){
  if(window.matchMedia("(prefers-reduced-motion: reduce)").matches)return;
  var tb=window.h9Toybox||{enabled:1,scope:"bangdream",style:"icon",particles:1};
  var allowed=!!tb.enabled&&(tb.scope==="all"||(tb.scope==="custom"?(tb.custom||"").split(",").some(function(k){return k.trim()&&location.pathname.indexOf(k.trim())>-1;}):location.pathname.indexOf("bangdream")>-1));
  if(!allowed){var b0=document.getElementById("h9-click-style-toggle");if(b0)b0.parentElement.style.display="none";return;}
  var bands=(tb.bands&&tb.bands.length?tb.bands:["poppin-party","afterglow","pastel-palettes","roselia","hello-happy-world","morfonica","raise-a-suilen","mygo","ave-mujica","mugendai-mewtype","millsage","ikka-dumb-rock"]);
  var svgBands={"poppin-party":1,"afterglow":1,"pastel-palettes":1,"roselia":1,"hello-happy-world":1,"morfonica":1,"raise-a-suilen":1};
  function src(b,style){
    if(style==="logo")return "/wp-content/uploads/2026/12/band-"+b+".png";
    return svgBands[b]?"/wp-content/themes/hollen9-2026/assets/band-icons/"+b+".svg":"/wp-content/uploads/2026/12/band-icon-"+b+".png";
  }
  function style(){if(tb.style==="both")return Math.random()<.5?"icon":"logo";try{return localStorage.getItem("h9-click-style")||tb.style||"icon";}catch(e){return tb.style||"icon";}}
  bands.forEach(function(b){["icon","logo"].forEach(function(st){var i=new Image();i.src=src(b,st);});});
  var last=-1;
  var down=null;
  document.addEventListener("pointerdown",function(e){down={x:e.clientX,y:e.clientY,t:Date.now()};},{passive:true});
  document.addEventListener("pointercancel",function(){down=null;},{passive:true});
  document.addEventListener("pointerup",function(e){
    if(!down)return;
    var moved=Math.hypot(e.clientX-down.x,e.clientY-down.y),held=Date.now()-down.t;down=null;
    if(moved>10||held>400)return;
    if(e.target.closest&&e.target.closest("#h9-click-style-toggle"))return;
    var n;do{n=Math.floor(Math.random()*bands.length);}while(n===last);last=n;
    var st=style();
    var img=document.createElement("img");
    img.src=src(bands[n],st);img.alt="";img.className="h9-click-logo"+(st==="icon"?" icon":"");img.setAttribute("aria-hidden","true");
    img.style.left=e.clientX+"px";img.style.top=e.clientY+"px";
    img.style.setProperty("--rot",(Math.random()*16-8).toFixed(1)+"deg");
    document.body.appendChild(img);
    setTimeout(function(){img.remove();},320);
    var colors={"poppin-party":"#ff3c6e","afterglow":"#e1323c","pastel-palettes":"#50c8a0","roselia":"#4650b4","hello-happy-world":"#ffbe00","morfonica":"#3caadc","raise-a-suilen":"#00b4aa","mygo":"#328cdc","ave-mujica":"#a01e32","mugendai-mewtype":"#f078b4","millsage":"#78aa5a","ikka-dumb-rock":"#f08228"};
    for(var i=0;i<(tb.particles?10:0);i++){
      var star=document.createElement("span");
      star.className="h9-click-star";star.setAttribute("aria-hidden","true");
      var ang=(Math.PI*2*i/10)+(Math.random()*.5-.25),dist=26+Math.random()*38;
      star.style.left=e.clientX+"px";star.style.top=e.clientY+"px";
      var pastel=["#ffb7d5","#fff3a6","#a8d8ff","#ffc9a3","#d5b8ff"];star.style.background=pastel[i%pastel.length];
      star.style.setProperty("--dx",(Math.cos(ang)*dist).toFixed(0)+"px");
      star.style.setProperty("--dy",(Math.sin(ang)*dist).toFixed(0)+"px");
      star.style.setProperty("--sz",(13+Math.random()*10).toFixed(0)+"px");
      document.body.appendChild(star);
      (function(el){setTimeout(function(){el.remove();},550);})(star);
    }
  },{passive:true});
  var btn=document.getElementById("h9-click-style-toggle");
  if(btn){
    var lang=location.pathname.indexOf("/en/")===0?1:location.pathname.indexOf("/ja/")===0?2:0;
    var T=[["點擊特效：純圖案","點擊特效：完整 Logo"],["Click effect: icon","Click effect: full logo"],["クリック演出：アイコン","クリック演出：ロゴ"]][lang];
    var label=function(){btn.textContent=style()==="logo"?T[1]:T[0];};
    label();
    btn.addEventListener("click",function(){
      try{localStorage.setItem("h9-click-style",style()==="logo"?"icon":"logo");}catch(e){}
      label();
    });
  }
})();

/* Comment draft autosave: localStorage per page, save every minute while focused + on blur, restore on revisit, clear on submit. */
(function(){
  var ta=document.querySelector('#commentform textarea, form.comment-form textarea, textarea#comment');
  if(!ta)return;
  var key='h9-comment-draft:'+(window.h9PostKey||location.pathname);
  try{var saved=localStorage.getItem(key);if(saved&&!ta.value)ta.value=saved;}catch(e){}
  var timer=null;
  function save(){try{if(ta.value)localStorage.setItem(key,ta.value);else localStorage.removeItem(key);}catch(e){}}
  ta.addEventListener('focus',function(){clearInterval(timer);timer=setInterval(save,60000);});
  ta.addEventListener('blur',function(){clearInterval(timer);save();});
  var form=ta.closest('form');
  if(form)form.addEventListener('submit',function(){try{localStorage.removeItem(key);}catch(e){}});
})();

/* Sidebar: recent comments before recent posts. */
document.addEventListener('DOMContentLoaded',function(){
  var heads=[].slice.call(document.querySelectorAll('.widget h2')).filter(function(h){return h.closest('aside,.sidebar,section');});
  function find(words){return heads.find(function(h){return words.some(function(w){return h.textContent.indexOf(w)>-1;});});}
  var c=find(['近期留言','Recent comments','最近のコメント']),p=find(['近期文章','Recent Posts','最近の記事']);
  if(c&&p&&c.parentElement===p.parentElement){
    var nodes=[c];var n=c.nextElementSibling;
    while(n&&n!==p&&n.tagName!=='H2'){nodes.push(n);n=n.nextElementSibling;}
    nodes.forEach(function(x){p.parentElement.insertBefore(x,p);});
  }
});
/* Sidebar islands: wrap each h2 section. */
document.addEventListener('DOMContentLoaded',function(){
  document.querySelectorAll('aside .widget').forEach(function(w){
    var heads=[].slice.call(w.querySelectorAll(':scope h2'));
    if(heads.length<2)return;
    heads.forEach(function(h){
      var island=document.createElement('div');island.className='h9-island';
      h.parentNode.insertBefore(island,h);
      var n=h;
      while(n&&!(n!==h&&n.tagName==='H2')){var next=n.nextSibling;island.appendChild(n);n=next;}
    });
  });
});
document.addEventListener('DOMContentLoaded',function(){
  var io=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){e.target.classList.add('h9-in');io.unobserve(e.target);}});},{threshold:.08});
  document.querySelectorAll('.h9-island').forEach(function(el){io.observe(el);});
});

document.addEventListener('DOMContentLoaded',function(){
 document.querySelectorAll('.pagination .dots').forEach(function(d){
  d.style.cursor='pointer';d.title='跳轉頁面';
  d.addEventListener('click',function(){
   var links=document.querySelectorAll('.pagination a.page-numbers');
   var max=1,base=null;
   links.forEach(function(a){var m=a.href.match(/\/page\/(\d+)/);if(m){max=Math.max(max,+m[1]);base=a.href.replace(/\/page\/\d+\/?/,'/page/%d/');}});
   var ov=document.createElement('div');ov.style.cssText='position:fixed;inset:0;background:rgba(0,0,0,.45);backdrop-filter:blur(2px);display:flex;align-items:center;justify-content:center;z-index:9999';
   ov.innerHTML='<div style="background:var(--paper);color:var(--ink);border-radius:8px;padding:22px;width:min(300px,86vw);box-shadow:0 18px 50px rgba(0,0,0,.35);text-align:center"><div style="font-weight:700;margin-bottom:12px">跳轉頁面</div><input type="number" min="1" max="'+max+'" placeholder="1-'+max+'" style="width:100%;box-sizing:border-box;padding:10px;border-radius:6px;border:1px solid var(--line);background:var(--field,var(--paper));color:var(--ink);text-align:center;font-size:16px"><div style="display:flex;gap:10px;margin-top:14px"><button data-a="cancel" style="flex:1;padding:9px;border-radius:6px;border:1px solid var(--line);background:transparent;color:var(--ink);cursor:pointer">取消</button><button data-a="go" style="flex:1;padding:9px;border-radius:6px;border:0;background:var(--green,#98CE92);color:#1c2b1a;font-weight:700;cursor:pointer">跳轉</button></div></div>';
   document.body.appendChild(ov);
   var inp=ov.querySelector('input');inp.focus();
   function close(){ov.remove();}
   function go(){var n=+inp.value;if(n>=1&&n<=max&&base)location.href=base.replace('%d',n);else close();}
   ov.querySelector('[data-a=go]').onclick=go;
   ov.querySelector('[data-a=cancel]').onclick=close;
   ov.addEventListener('click',function(e){if(e.target===ov)close();});
   inp.addEventListener('keydown',function(e){if(e.key==='Enter')go();if(e.key==='Escape')close();});
  });
 });
});

document.addEventListener('DOMContentLoaded',function(){document.querySelectorAll('.h9-island h2').forEach(function(h){var t=h.textContent;var src=/留言|comment|コメント/i.test(t)?'/wp-content/uploads/2026/12/zundamon-pixel.png':/文章|post|記事/i.test(t)?'/wp-content/uploads/2026/12/kiritan-pixel.png':null;if(!src)return;var img=document.createElement('span');img.className='h9-mascot'+(src.includes('kiritan')?' h9-mascot-kiritan':'');h.prepend(img);});});
(function(){
  var btn=document.getElementById("search-toggle"),panel=document.getElementById("search-panel");
  if(!btn||!panel)return;
  btn.addEventListener("click",function(){
    var open=panel.hidden;
    panel.hidden=!open;
    var bar=document.getElementById("nav-bar");if(bar)bar.classList.toggle("search-open",open);
    if(open&&document.activeElement&&document.activeElement!==btn)document.activeElement.blur();
    btn.setAttribute("aria-expanded",open?"true":"false");
    if(open){var i=panel.querySelector("input[type=search]");if(i)i.focus();}
  });
  document.addEventListener("keydown",function(e){
    if(e.key==="Escape"&&!panel.hidden){panel.hidden=true;var bar=document.getElementById("nav-bar");if(bar)bar.classList.remove("search-open");btn.setAttribute("aria-expanded","false");btn.focus();}
  });
})();
document.addEventListener('DOMContentLoaded',function(){
  if(document.body.classList.contains('home'))return;
  if(!document.body.classList.contains('single')&&!document.body.classList.contains('page'))return;
  var islands=[].slice.call(document.querySelectorAll('.sidebar .h9-island'));
  if(islands.length<2)return;
  var wrap=document.createElement('div');wrap.className='h9-widget-cols';
  var left=document.createElement('div'),right=document.createElement('div');
  wrap.appendChild(left);wrap.appendChild(right);
  islands[0].parentNode.insertBefore(wrap,islands[0]);
  islands.forEach(function(el,i){(i%2?right:left).appendChild(el);});
});
document.addEventListener('DOMContentLoaded',function(){
  var content=document.querySelector('body.single .entry-content,body.page:not(.home) .entry-content');
  if(!content)return;
  var lang=document.documentElement.lang||'zh';
  var L=lang.indexOf('ja')===0?{serif:'明朝',sans:'ゴシック'}:lang.indexOf('en')===0?{serif:'Serif',sans:'Sans'}:{serif:'襯線',sans:'無襯線'};
  var bar=document.createElement('div');bar.className='h9-font-controls';
  bar.innerHTML='<button type="button" data-font="serif">'+L.serif+'</button><button type="button" data-font="sans">'+L.sans+'</button><button type="button" data-size="s">A-</button><button type="button" data-size="m">A</button><button type="button" data-size="l">A+</button>';
  content.parentNode.insertBefore(bar,content);
  function apply(){
    var f=localStorage.getItem('h9-font')||'sans',s=localStorage.getItem('h9-fontsize')||'m';
    document.documentElement.dataset.font=f;document.documentElement.dataset.fontsize=s;
    bar.querySelectorAll('button').forEach(function(b){
      b.setAttribute('aria-pressed',(b.dataset.font===f||b.dataset.size===s)?'true':'false');
    });
  }
  bar.addEventListener('click',function(e){
    var b=e.target.closest('button');if(!b)return;
    if(b.dataset.font)localStorage.setItem('h9-font',b.dataset.font);
    if(b.dataset.size)localStorage.setItem('h9-fontsize',b.dataset.size);
    apply();
  });
  apply();
});
document.addEventListener('DOMContentLoaded',function(){
  if(document.body.classList.contains('home'))return;
  if(!document.body.classList.contains('single')&&!document.body.classList.contains('page'))return;
  var heads=[].slice.call(document.querySelectorAll('.entry-content h2,.entry-content h3'));
  if(heads.length<3)return;
  var lang=document.documentElement.lang||'zh';
  var title=lang.indexOf('ja')===0?'目次':lang.indexOf('en')===0?'Contents':'目錄';
  var nav=document.createElement('nav');nav.className='h9-toc';
  nav.innerHTML='<div class="h9-toc-inner"><div class="h9-toc-title">'+title+'</div></div>';
  var links=[];
  heads.forEach(function(h,i){
    if(!h.id)h.id='h9-sec-'+i;
    var a=document.createElement('a');a.href='#'+h.id;a.textContent=h.textContent;
    if(h.tagName==='H3')a.className='h9-toc-h3';
    nav.firstChild.appendChild(a);links.push(a);
  });
  var main=document.querySelector('.site-main');
  var cmt=document.getElementById('comments');
  if(cmt){
    var ca=document.createElement('a');ca.href='#comments';
    ca.textContent=lang.indexOf('ja')===0?'コメントへ':lang.indexOf('en')===0?'Comments':'跳到留言';
    ca.className='h9-toc-comments';
    nav.firstChild.appendChild(ca);
  }
  document.body.appendChild(nav);
  var io=new IntersectionObserver(function(es){
    es.forEach(function(e){
      if(e.isIntersecting){
        links.forEach(function(a){a.classList.toggle('active',a.getAttribute('href')==='#'+e.target.id);});
      }
    });
  },{rootMargin:'-80px 0px -70% 0px'});
  heads.forEach(function(h){io.observe(h);});
});
document.addEventListener('DOMContentLoaded',function(){
  var toc=document.querySelector('.h9-toc');if(!toc)return;
  var art=document.querySelector('article.article');if(!art)return;
  function upd(){
    var r=art.getBoundingClientRect();
    var show=window.innerWidth>=1280&&r.top<160&&r.bottom>200;
    toc.style.opacity=show?'1':'0';
    toc.style.pointerEvents=show?'auto':'none';
  }
  toc.style.transition='opacity .25s ease';
  window.addEventListener('scroll',upd,{passive:true});upd();
});
document.addEventListener('DOMContentLoaded',function(){
  var toc=document.querySelector('.h9-toc');if(!toc)return;
  var lang=document.documentElement.lang||'zh';
  var label=lang.indexOf('ja')===0?'目次':lang.indexOf('en')===0?'Contents':'目錄';
  var btn=document.createElement('button');btn.className='h9-toc-fab';btn.type='button';
  btn.setAttribute('aria-label',label);btn.setAttribute('aria-expanded','false');
  btn.innerHTML='<svg viewBox="0 0 512 512" width="20" height="20" fill="currentColor" aria-hidden="true"><rect class="h9-bar h9-bar1" x="64" y="96" width="384" height="48" rx="24"/><rect class="h9-bar h9-bar2" x="64" y="232" width="384" height="48" rx="24"/><rect class="h9-bar h9-bar3" x="64" y="368" width="256" height="48" rx="24"/></svg>';
  document.body.appendChild(btn);
  btn.addEventListener('click',function(e){
    e.stopPropagation();
    var open=toc.classList.toggle('h9-toc-open');
    btn.classList.toggle('h9-toc-fab-open',open);
    btn.setAttribute('aria-expanded',open?'true':'false');
  });
  document.addEventListener('click',function(e){
    if(toc.classList.contains('h9-toc-open')&&!toc.contains(e.target)){
      toc.classList.remove('h9-toc-open');btn.classList.remove('h9-toc-fab-open');
      btn.setAttribute('aria-expanded','false');
    }
  });
  toc.addEventListener('click',function(e){
    if(e.target.tagName==='A'){toc.classList.remove('h9-toc-open');btn.classList.remove('h9-toc-fab-open');btn.setAttribute('aria-expanded','false');}
  });
});
document.addEventListener('DOMContentLoaded',function(){
  var btn=document.querySelector('.h9-copy-link');if(!btn)return;
  var lang=document.documentElement.lang||'zh';
  var T=lang.indexOf('ja')===0?{t:'リンクをコピー',o:'元のリンクをコピー',s:'短縮URLを生成してコピー',c:'コピー済',f:'生成に失敗しました',r:'貼り付け準備完了！',x:'閉じる'}:
        lang.indexOf('en')===0?{t:'Copy link',o:'Copy original link',s:'Generate short URL and copy',c:'Copied',f:'Failed to shorten',r:'Ready to paste!',x:'Close'}:
        {t:'複製連結',o:'複製原連結',s:'產生短網址並複製',c:'已複製',f:'短網址產生失敗',r:'已準備好貼上！',x:'關閉'};
  var modal=document.createElement('div');modal.className='h9-copy-modal';modal.hidden=true;
  modal.innerHTML='<div class="h9-copy-box" role="dialog" aria-label="'+T.t+'"><button type="button" class="h9-copy-close" aria-label="'+T.x+'"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" aria-hidden="true"><path d="M5 5l14 14M19 5L5 19"/></svg></button><div class="h9-copy-title">'+T.t+'</div>'+
    '<button type="button" class="h9-copy-opt" data-act="orig">'+T.o+'</button>'+
    '<button type="button" class="h9-copy-opt" data-act="short">'+T.s+'</button>'+
    '<div class="h9-copy-msg"></div></div>';
  document.body.appendChild(modal);
  var msg=modal.querySelector('.h9-copy-msg');var closeBtn=modal.querySelector('.h9-copy-close');closeBtn.addEventListener('click',function(){close();});
  function close(){modal.hidden=true;}
  btn.addEventListener('click',function(){msg.textContent='';msg.classList.remove('h9-ready');closeBtn.classList.remove('h9-ready');modal.hidden=false;});
  modal.addEventListener('click',function(e){if(e.target===modal)close();});
  document.addEventListener('keydown',function(e){if(e.key==='Escape')close();});
  modal.querySelector('[data-act="orig"]').addEventListener('click',function(){
    navigator.clipboard.writeText(location.href);msg.innerHTML='✓ '+location.href+'<br>'+T.r;msg.classList.add('h9-ready');closeBtn.classList.add('h9-ready');
  });
  modal.querySelector('[data-act="short"]').addEventListener('click',function(){
    var b=this;b.disabled=true;b.classList.remove('h9-done');b.classList.add('h9-loading');msg.textContent='…';
    fetch('/wp-json/h9/v1/shorten',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({url:location.href})})
    .then(function(r){return r.json();})
    .then(function(d){
      b.disabled=false;b.classList.remove('h9-loading');
      if(d.short){navigator.clipboard.writeText(d.short);msg.innerHTML='✓ '+d.short+'<br>'+T.r;msg.classList.add('h9-ready');closeBtn.classList.add('h9-ready');}
      else msg.textContent=T.f;
    }).catch(function(){b.disabled=false;b.classList.remove('h9-loading');msg.textContent=T.f;});
  });
});
