<script>
let selectedSlotId = null;

document.querySelectorAll('.buy-load-form').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();

        // Prepare form data
        const formData = new FormData(form);

        // Send AJAX request to the same page (consumer.php)
        fetch('consumer.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(html => {
            // Check if the response contains a success or insufficient message
            if (html.includes('Load purchased successfully')) {
                // Show success modal
                var modal = new bootstrap.Modal(document.getElementById('purchaseSuccessModal'));
                modal.show();
            } else if (html.includes('Insufficient balance')) {
                // Show insufficient balance modal
                var modal = new bootstrap.Modal(document.getElementById('purchaseInsufficientModal'));
                modal.show();
            } else {
                // Optionally handle other responses
                alert('Unexpected response');
            }
        })
        .catch(error => {
            alert('Error processing request');
        });
    });
});

// When user confirms reservation
fetch('logic/reserve.php', {
  method: 'POST',
  headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
  body: 'slot_id=1'
})
.then(response => response.json())
.then(data => console.log(data));
</script>

<!-- Load jQuery first (remove integrity attribute during development) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Bootstrap core JS-->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Core theme JS-->
<script src="js/scripts.js"></script>
<!-- * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *-->
<!-- * *                               SB Forms JS                               * *-->
<!-- * * Activate your form at https://startbootstrap.com/solution/contact-forms * *-->
<!-- * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *-->
<script src="https://cdn.startbootstrap.com/sb-forms-latest.js"></script>
