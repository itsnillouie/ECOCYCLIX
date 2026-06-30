
  
  <!-- NAVIGATION SCRIPT -->
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const pages = document.querySelectorAll('[data-page]');
      const links = document.querySelectorAll('[data-role="link"]');

      links.forEach(link => {
        link.addEventListener("click", function (ev) {
          ev.preventDefault();
          const targetId = this.getAttribute("href").replace("#", "");
          pages.forEach(page => {
            page.classList.toggle('active', page.id === targetId);
          });
        });
      });
    });

    async function handleLogin(event) {
      event.preventDefault();
      const email = document.getElementById("email").value;
      const password = document.getElementById("password").value;
      // login logic here...
    }

    function register(event) {
      event.preventDefault();
      console.log("User registered!");
      // registration logic goes here
    } 

  </script>

<!-- CS and JS -->  
<script
  src="https://code.jquery.com/jquery-3.3.1.min.js"
  crossorigin="anonymous"
></script>

<!-- Bootstrap 5 Bundle JS (includes Popper) -->
<script
  src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
  crossorigin="anonymous"
></script>

<script src="js/script.js"></script>

</body>
</html>