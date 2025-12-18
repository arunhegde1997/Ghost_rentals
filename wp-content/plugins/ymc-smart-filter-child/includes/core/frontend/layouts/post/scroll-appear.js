document.addEventListener("DOMContentLoaded", function() {
  const posts = document.querySelectorAll('.scroll-animate');

  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('show');
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.2 });

  posts.forEach(post => observer.observe(post));
  initScrollAnimation();

  // 🔁 Run again after YMC Smart Filter reloads posts (AJAX)
  document.addEventListener('ymc-filter-after', function() {
    initScrollAnimation();
  });
});