<footer class="site-footer">
  <p>© <?php echo date('Y'); ?> - Vinyl Collectie</p>
  <p class="socials">Volg ons op Instagram | Spotify | Discord</p>
</footer>

<?php wp_footer(); ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.filter-toggle').forEach(function(btn){
    btn.addEventListener('click', function(){
      btn.classList.toggle('active');

      var sub = btn.nextElementSibling;
      if (sub && sub.classList.contains('filter-sublist')) {
        sub.classList.toggle('active');
      }
    });
  });
});
</script>

</body>
</html>
