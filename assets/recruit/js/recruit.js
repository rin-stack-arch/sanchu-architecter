/* =====================================================================
   山忠建設 採用サイト  -  recruit.js
   ハンバーガー / ドロワー / 募集要項タブ / スムーススクロール / スクロール表示
   依存ライブラリなし（Vanilla JS）
   ===================================================================== */
(function () {
  'use strict';

  var root = document.querySelector('.ymc-recruit-page');
  if (!root) { return; }

  /* --------------------------------------------------------------- *
   * ドロワーナビ（ハンバーガー）
   * --------------------------------------------------------------- */
  var burger = document.querySelector('.ymc-hamburger');
  var drawer = document.getElementById('ymc-drawer');

  function setNav(open) {
    document.body.classList.toggle('ymc-nav-open', open);
    if (burger) { burger.setAttribute('aria-expanded', open ? 'true' : 'false'); }
    if (burger) { burger.setAttribute('aria-label', open ? 'メニューを閉じる' : 'メニューを開く'); }
  }
  if (burger) {
    burger.addEventListener('click', function () {
      setNav(!document.body.classList.contains('ymc-nav-open'));
    });
  }
  if (drawer) {
    drawer.addEventListener('click', function (e) {
      if (e.target.closest('a')) { setNav(false); }
    });
  }
  document.addEventListener('keyup', function (e) {
    if (e.key === 'Escape') { setNav(false); }
  });

  /* --------------------------------------------------------------- *
   * スムーススクロール（固定ヘッダー分オフセット）
   * --------------------------------------------------------------- */
  var headerH = 80;
  function scrollToHash(hash) {
    var target = document.getElementById(hash.replace('#', ''));
    if (!target) { return false; }
    var y = target.getBoundingClientRect().top + window.pageYOffset - headerH + 1;
    window.scrollTo({ top: y, behavior: 'smooth' });
    return true;
  }
  document.addEventListener('click', function (e) {
    var a = e.target.closest('a[href^="#"]');
    if (!a) { return; }
    var hash = a.getAttribute('href');
    if (hash.length < 2) { return; }
    if (scrollToHash(hash)) {
      e.preventDefault();
      history.replaceState(null, '', hash);
    }
  });

  /* --------------------------------------------------------------- *
   * 募集要項タブ
   * --------------------------------------------------------------- */
  var tabs = Array.prototype.slice.call(document.querySelectorAll('.ymc-rec__tab'));
  function selectTab(tab) {
    tabs.forEach(function (t) {
      var selected = (t === tab);
      t.setAttribute('aria-selected', selected ? 'true' : 'false');
      var panel = document.getElementById(t.getAttribute('aria-controls'));
      if (panel) { panel.hidden = !selected; }
    });
  }
  tabs.forEach(function (tab, i) {
    tab.addEventListener('click', function () { selectTab(tab); });
    tab.addEventListener('keydown', function (e) {
      if (e.key !== 'ArrowRight' && e.key !== 'ArrowLeft') { return; }
      e.preventDefault();
      var dir = e.key === 'ArrowRight' ? 1 : -1;
      var next = tabs[(i + dir + tabs.length) % tabs.length];
      next.focus();
      selectTab(next);
    });
  });

  /* --------------------------------------------------------------- *
   * スクロール表示アニメーション
   * --------------------------------------------------------------- */
  var reveals = Array.prototype.slice.call(document.querySelectorAll('.ymc-reveal'));
  if ('IntersectionObserver' in window && reveals.length) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          io.unobserve(entry.target);
        }
      });
    }, { rootMargin: '0px 0px -10% 0px', threshold: 0.08 });
    reveals.forEach(function (el) { io.observe(el); });
  } else {
    reveals.forEach(function (el) { el.classList.add('is-visible'); });
  }
})();
