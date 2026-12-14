(function () {
  "use strict";

  /* light / dark toggle (initial value set inline in <head>) */
  var toggle = document.getElementById("theme-toggle");

  if (toggle) {
    toggle.addEventListener("click", function () {
      var next = document.documentElement.dataset.theme === "dark" ? "light" : "dark";
      document.documentElement.dataset.theme = next;
      try { localStorage.setItem("h9-theme", next); } catch (e) {}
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
  document.querySelectorAll(".main-nav .menu-item-has-children > a").forEach(function (a) {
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
