
  <!-- Bootstrap Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Sidebar click handling
    document.querySelectorAll('.sidebar a').forEach(link => {
      link.addEventListener('click', function(e){
        e.preventDefault();
        document.querySelectorAll('.content-section').forEach(sec => sec.classList.remove('active'));
        const target = this.getAttribute('href').substring(1);
        document.getElementById(target).classList.add('active');
      });
    });


    // Sidebar click handling
document.querySelectorAll('.sidebar a').forEach(link => {
  link.addEventListener('click', function(e){
    e.preventDefault();

    // sabhi ko inactive karo
    document.querySelectorAll('.content-section').forEach(sec => sec.classList.remove('active'));

    // target section lao
    const target = this.getAttribute('href').substring(1);
    document.getElementById(target).classList.add('active');
  });
});

  </script>
</body>
</html>
