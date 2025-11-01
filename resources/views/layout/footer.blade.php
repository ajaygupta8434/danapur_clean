 <footer id="about">
        <div class="container">
            <div class="sec about">
                <h2>About us</h2>
<p>We offer professional and affordable cleaning services for your water tank, bathroom, toilet, and kitchen. Book online in minutes and enjoy hygienic, fast, and hassle-free service at your doorstep, delivered by trusted professionals.</p>

                <ul class="socila-icon">
                    <li><a href="#"><i class='bx bxl-facebook'></i></a></li>
                    <li><a href="#"><i class='bx bxl-linkedin'></i></a></li>
                    <li><a href="#"><i class='bx bxl-twitter'></i></a></li>
                    <li><a href="#"><i class='bx bxl-youtube'></i></a></li>
                </ul>
            </div>
            <div class="sec usefullinks">
                <h2>Quick Links</h2>
                <ul>
                    <li><a href="#">Home</a></li>
                    <li><a href="#">About Us</a></li>
                    <li><a href="{{url('/term_con')}}">Privecy & Policy</a></li>
                    <li><a href="{{url('/term_con')}}">Tearm & Condition</a></li>
                    <li><a href="{{route('adminlogIn')}}">Admin Pannel</a></li>
                </ul>
            </div>
            
            <div class="sec contact">
                <h2>Contact Us </h2>
                <h6>+91 8434674111</h6>
            </div>
        </div>
    </footer>
    <div class="copyright" style="background-color: #00695c ">
        <p>Copyright© 2025 Cleanning  | All Rights Reserved</p>
    </div>
    <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

    <!-- Option 2: Separate Popper and Bootstrap JS -->
    <!--
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    -->
  
    <!-- Script for hero banar-->



   

    <!-- ✅ Swiper JS (agar use kar rahe ho to) -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

  
  

<script>
  const video = document.getElementById("myVideo");

  video.addEventListener('ended', function () {
    video.currentTime = 0; // Video ka time 0 pe le jao
    video.play();          // Dubara se play karo
  });
</script>

<!-- log in checked -->
@guest
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Agar session me "showLogin" hai to modal khol do
    @if(session('showLogin'))
        var myModal = new bootstrap.Modal(document.getElementById('loginModal'));
        myModal.show();
    @endif

    function hideOverlay() {
        document.getElementById('loginAlertOverlay').style.display = 'none';
        document.body.style.overflow = 'auto';
    }
    window.hideOverlay = hideOverlay;

    // Sirf guest (not logged in) ke liye overlay show hoga
    setTimeout(function() {
        let overlay = document.getElementById('loginAlertOverlay');
        if (overlay) {
            overlay.style.display = 'block';
            document.body.style.overflow = 'hidden';
        }
    }, 10000); // 30 sec ke baad popup
});
</script>

@endguest
<script>
function showOverlay() {
    const overlay = document.getElementById("loginAlertOverlay");
    overlay.classList.add("show");
}

function hideOverlay() {
    const overlay = document.getElementById("loginAlertOverlay");
    overlay.classList.remove("show");
}
</script>

@auth
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Agar user login hai, ensure overlay hidden rahe
    let overlay = document.getElementById('loginAlertOverlay');
    if (overlay) {
        overlay.style.display = 'none';
    }
});
</script>
@endauth




<script>
  var swiper = new Swiper(".mySwiper", {
    slidesPerView: 3,       // laptop/desktop pe 3 card
    spaceBetween: 20,       // card ke beech gap

    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },

    // ✅ Responsive fix
    breakpoints: {
      1024: {   // Laptop aur bade screen
        slidesPerView: 3
      },
      768: {    // Tablet
        slidesPerView: 2
      },
      0: {      // Mobile
        slidesPerView: 1
      }
    }
  });
</script>

 <!-- Sxript for downlocad pdf generate in term condition-->
 <script>
    document.addEventListener('click', function(e){
      const btn = e.target.closest('button');
      if(!btn) return;
      if(btn.textContent.includes('Download PDF')){
        const printMode = confirm('Do you want to print/save this section as PDF?');
        if(printMode){ window.print(); }
      }
    });
  </script>

<!-- script for dark mode to light mode-->
<script>
// On page load, set theme
if (localStorage.getItem("theme") === "dark") {
    document.body.classList.add("dark-mode");
    document.getElementById("modeToggle").textContent = "☀️ Light Mode";
}

// Toggle button
document.getElementById("modeToggle").addEventListener("click", function() {
    document.body.classList.toggle("dark-mode");

    if (document.body.classList.contains("dark-mode")) {
        this.textContent = "☀️ Light Mode";
        localStorage.setItem("theme", "dark");
    } else {
        this.textContent = "🌙 Dark Mode";
        localStorage.setItem("theme", "light");
    }
});
</script>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  

  </body>
</html>