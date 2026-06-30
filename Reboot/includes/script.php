        <script>
        document.querySelectorAll('a.nav-link').forEach(function(link) {
        link.addEventListener('click', function(e) {
        // Only apply for external links (not anchors)
        if (this.getAttribute('href') && !this.getAttribute('href').startsWith('#')) {
        e.preventDefault();
        document.body.style.transition = "opacity 0.5s";
        document.body.style.opacity = 0;
        setTimeout(() => {
                window.location.href = this.getAttribute('href');
        }, 500);
        }
        });
        });
        </script>
        
        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
        <!-- * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *-->
        <!-- * *                               SB Forms JS                               * *-->
        <!-- * * Activate your form at https://startbootstrap.com/solution/contact-forms * *-->
        <!-- * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *-->
        <script src="https://cdn.startbootstrap.com/sb-forms-latest.js"></script>