(function () {
  "use strict";
  const body = document.body;
  const header = document.querySelector('#header');
  const toggleScrolled = () => { if (header) window.scrollY > 100 ? body.classList.add('scrolled') : body.classList.remove('scrolled'); };
  document.addEventListener('scroll', toggleScrolled); window.addEventListener('load', toggleScrolled);

  // Menu mobile
  const mobileToggle = document.querySelector('.mobile-nav-toggle');
  const toggleMobile = () => { body.classList.toggle('mobile-nav-active'); mobileToggle.classList.toggle('bi-list'); mobileToggle.classList.toggle('bi-x'); };
  mobileToggle && mobileToggle.addEventListener('click', toggleMobile);
  document.querySelectorAll('#navmenu a').forEach(a => a.addEventListener('click', () => {
    if (body.classList.contains('mobile-nav-active') && !a.parentNode.classList.contains('dropdown')) toggleMobile();
  }));
  document.querySelectorAll('.navmenu .toggle-dropdown, .navmenu .dropdown > a[href="#"]').forEach(el => el.addEventListener('click', function (e) {
    if (window.innerWidth >= 1200) return;
    e.preventDefault(); e.stopImmediatePropagation();
    const li = this.closest('li'); li.querySelector(':scope > a').classList.toggle('active');
    li.querySelector(':scope > ul').classList.toggle('dropdown-active');
  }));

  // Tombol ke atas
  const st = document.querySelector('.scroll-top');
  const toggleST = () => st && (window.scrollY > 100 ? st.classList.add('active') : st.classList.remove('active'));
  st && st.addEventListener('click', e => { e.preventDefault(); window.scrollTo({ top: 0, behavior: 'smooth' }); });
  window.addEventListener('load', toggleST); document.addEventListener('scroll', toggleST);

  window.addEventListener('load', () => {
    if (window.AOS) AOS.init({ duration: 600, easing: 'ease-in-out', once: true, mirror: false });
    if (window.GLightbox) GLightbox({ selector: '.glightbox' });
  });
})();
