</div><!-- /page-inner -->
</div><!-- /page-shell -->

<footer class="mn-footer">
  <span>&copy; <?php echo date('Y'); ?> <strong>Pelelangan Daring</strong> &mdash; Platform Pelelangan Online</span>
  <span>Created By &middot; XI PPLG 2</span>
</footer>
</div><!-- /page-wrapper -->

<script src="../assets/plugins/jquery/jquery.min.js"></script>
<script src="../assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script>
  // Mobile nav toggle
  const toggler = document.getElementById('mn-toggler');
  const links = document.getElementById('mn-links');
  if (toggler && links) {
    toggler.addEventListener('click', () => {
      links.classList.toggle('open');
    });
    document.addEventListener('click', (e) => {
      if (!toggler.contains(e.target) && !links.contains(e.target)) {
        links.classList.remove('open');
      }
    });
  }

  // Alert auto-dismiss
  document.querySelectorAll('.alert-close').forEach(btn => {
    btn.addEventListener('click', () => btn.closest('.alert-m').remove());
  });

  // Intersection observer for animations
  const fadeEls = document.querySelectorAll('.fade-up');
  if (fadeEls.length) {
    const obs = new IntersectionObserver((entries) => {
      entries.forEach((e, i) => {
        if (e.isIntersecting) {
          setTimeout(() => e.target.style.animationPlayState = 'running', i * 60);
          obs.unobserve(e.target);
        }
      });
    }, { threshold: 0.1 });
    fadeEls.forEach(el => { el.style.animationPlayState = 'paused'; obs.observe(el); });
  }
</script>
</body>
</html>
