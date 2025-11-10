/* Minimal AOS-like implementation for offline animations.
   Elements with data-aos will receive class 'aos-init' and then 'aos-animate' when visible.
   Supports simple 'fade-up', 'fade-left', 'fade-right', 'zoom-in'. */
(function(window){
  function init(opts){
    opts = opts || {};
    var duration = opts.duration || 700;
    var offset = opts.offset || 120;
    var once = !!opts.once;
    var elements = Array.prototype.slice.call(document.querySelectorAll('[data-aos]'));
    elements.forEach(function(el){
      el.classList.add('aos-init');
      el.style.transition = 'opacity '+duration+'ms ease, transform '+duration+'ms ease';
      el.style.opacity = 0;
      var name = el.getAttribute('data-aos');
      if(name === 'fade-up') el.style.transform = 'translateY(20px)';
      if(name === 'fade-left') el.style.transform = 'translateX(20px)';
      if(name === 'fade-right') el.style.transform = 'translateX(-20px)';
      if(name === 'zoom-in') el.style.transform = 'scale(0.96)';
    });

    if('IntersectionObserver' in window){
      var io = new IntersectionObserver(function(entries){
        entries.forEach(function(entry){
          if(entry.isIntersecting){
            var el = entry.target;
            el.classList.add('aos-animate');
            el.style.opacity = 1;
            el.style.transform = 'none';
            if(once) io.unobserve(el);
          } else {
            if(!once){
              var name = el.getAttribute('data-aos');
              entry.target.classList.remove('aos-animate');
              entry.target.style.opacity = 0;
            }
          }
        });
      }, { rootMargin: '0px 0px -'+offset+'px 0px', threshold: 0.12 });
      elements.forEach(function(el){ io.observe(el); });
    } else {
      // fallback: reveal all
      elements.forEach(function(el){ el.classList.add('aos-animate'); el.style.opacity=1; el.style.transform='none'; });
    }
  }

  window.AOS = { init: init };
})(window);
