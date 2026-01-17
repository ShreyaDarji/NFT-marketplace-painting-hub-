<?php
// footer.php (simple)
?>
</main>
<footer>
    <div class="container">
        <p>&copy; <?php echo date('Y'); ?> ArtGallery — Made with❤️</p>
        <h3><u>Artists</u></h3>
        <p>Shreya Darji</p>
        <p>Aarchi Patwa</p>
    </div>
</footer>
</body>
<!-- === 3D EFFECT: VanillaTilt (init for .card and .thumb) === -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-tilt/1.7.2/vanilla-tilt.min.js"></script>
<script>
  // init tilt on card elements and thumb images
  (function(){
    if (typeof VanillaTilt === 'undefined') return;

    VanillaTilt.init(document.querySelectorAll(".card"), {
      max: 15,            // tilt max degrees
      speed: 450,         // transition speed
      glare: true,        // enable glare
      "max-glare": 0.25,  // glare intensity
      perspective: 1200,
      scale: 1.02
    });

    // also give slightly different settings to thumbnail (if used)
    VanillaTilt.init(document.querySelectorAll(".card .thumb, .full-img"), {
      max: 10,
      speed: 500,
      glare: false,
      perspective: 1000,
      scale: 1.01
    });
  })();
</script>
</html>
