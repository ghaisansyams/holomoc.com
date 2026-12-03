/* Holomoc CMS front-end add-ons: video modal and image lightbox. */
(function () {
  'use strict';
  function modal(cls) {
    var d = document.createElement('dialog');
    d.className = 'cms-modal ' + (cls || '');
    d.innerHTML = '<div class="box"><button class="x" aria-label="Close" type="button">&times;</button><div class="slot"></div></div><div class="cap"></div>';
    document.body.appendChild(d);
    d.addEventListener('click', function (e) { if (e.target === d || e.target.closest('.x')) d.close(); });
    d.addEventListener('close', function () { d.querySelector('.slot').innerHTML = ''; });
    return d;
  }
  var vm, lb, items = [], at = 0;
  document.addEventListener('click', function (e) {
    var v = e.target.closest('[data-video]');
    if (v) {
      vm = vm || modal('vid');
      var src = v.getAttribute('data-video'), slot = vm.querySelector('.slot');
      slot.innerHTML = v.getAttribute('data-kind') === 'file'
        ? '<video controls autoplay playsinline></video>'
        : '<iframe allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen title="Video"></iframe>';
      slot.firstChild.src = src;
      vm.showModal();
      return;
    }
    var a = e.target.closest('[data-lightbox]');
    if (a) {
      e.preventDefault();
      var g = a.getAttribute('data-lightbox');
      items = [].slice.call(document.querySelectorAll('[data-lightbox="' + g + '"]'));
      at = items.indexOf(a);
      lb = lb || modal('lb');
      show();
      lb.showModal();
    }
  });
  function show() {
    var a = items[at];
    lb.querySelector('.slot').innerHTML = '<img alt="">';
    lb.querySelector('.slot img').src = a.href;
    lb.querySelector('.slot img').alt = a.getAttribute('data-cap') || '';
    lb.querySelector('.cap').textContent = a.getAttribute('data-cap') || '';
  }
  document.addEventListener('keydown', function (e) {
    if (!lb || !lb.open || items.length < 2) return;
    if (e.key === 'ArrowRight') { at = (at + 1) % items.length; show(); }
    if (e.key === 'ArrowLeft') { at = (at - 1 + items.length) % items.length; show(); }
  });
})();
