<?php
    // Include the header and navbar files for consistent layout
    include('includesss/cDatabase.php'); // This sets $user and handles session
    include("includesss/headerrr.php");
    include("includesss/navbarrr.php");
    include("includesss/loadpurchase.php");
?>

<!-- Purchase Success Modal -->
<div class="modal fade" id="purchaseSuccessModal" tabindex="-1" aria-labelledby="purchaseSuccessModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="purchaseSuccessModalLabel">Success</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        Load purchased successfully!
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-success" data-bs-dismiss="modal">OK</button>
      </div>
    </div>
  </div>
</div>

<!-- Insufficient Balance Modal -->
<div class="modal fade" id="purchaseInsufficientModal" tabindex="-1" aria-labelledby="purchaseInsufficientModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-warning">
        <h5 class="modal-title" id="purchaseInsufficientModalLabel">Notice</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        Insufficient balance!
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-warning" data-bs-dismiss="modal">OK</button>
      </div>
    </div>
  </div>
</div>
<!-- Masthead -->
        <header class="masthead bg-primary text-white text-center">
            <div class="container d-flex align-items-center flex-column">
                <!-- Masthead Avatar Image-->
                <img class="masthead-avatar mb-5" src="assets/img/avataaars.svg" alt="..." />
                <!-- Masthead Heading-->
                <h1 class="masthead-heading text-uppercase mb-0">
                   Hello, <?php echo isset($user['fullname']) ? htmlspecialchars($user['fullname']) : 'User'; ?>
                </h1>
                <!-- Icon Divider-->
                <div class="divider-custom divider-light">
                    <div class="divider-custom-line"></div>
                    <div class="divider-custom-icon"><i class="fas fa-star">    </i></div>
                    <div class="divider-custom-line"></div>
                </div>
                <!-- Masthead Subheading-->
                <p class="masthead-subheading font-weight-light mb-0">Welcome to Ecocyclix!</p>
            </div>
        </header>
        <!-- Load Section-->
        <!-- Promo Section -->  
    <section class="page-section bg-light" id="portfolio">
        <div class="container">
            <div class="text-center">
                <h2 class="section-heading text-uppercase">Loads</h2>
                <h3 class="section-subheading text-muted">Available loads and promos</h3>
            </div>
            <div class="row justify-content-center g-4">
                <!-- Promo Card 1 -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="promo">
                        <img src="assets/img/loads/1.png" alt="ECO LOAD 15" class="img-fluid" />
                        <h4>ECO Points 15</h4>
                        <p>Load 15 eco points to your account and park for 3 hours and can reserve 5 minutes.</p>
                        <form method="post" action="">
                            <input type="hidden" name="buy_load" value="1">
                            <input type="hidden" name="load_amount" value="15">
                            <button type="submit" class="btn btn-success">Buy points</button>
                        </form>
                    </div>
                </div>
                <!-- Promo Card 2 -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="promo">
                        <img src="assets/img/loads/2.png" alt="ECO LOAD 30" class="img-fluid" />
                        <h4>ECO Points 30</h4>
                        <p>Load 30 eco points to your account and park for 5 hours and can reserve 10 minutes.</p>
                        <form method="post" action="">
                            <input type="hidden" name="buy_load" value="1">
                            <input type="hidden" name="load_amount" value="30">
                            <button type="submit" class="btn btn-success">Buy points</button>
                        </form>
                    </div>
                </div>
                <!-- Promo Card 3 -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="promo">
                        <img src="assets/img/loads/3.png" alt="ECO LOAD 50" class="img-fluid" />
                        <h4>ECO Points 50</h4>
                        <p>Load 50 eco points to your account and park for 8 hours and can reserve 15 minutes.</p>
                        <form method="post" action="">
                            <input type="hidden" name="buy_load" value="1">
                            <input type="hidden" name="load_amount" value="50">
                            <button type="submit" class="btn btn-success">Buy points</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Eco Points Display -->
            <div class="text-center mt-4">
                <h4>Your Eco Points: 
                    <span class="badge bg-success" style="font-size:1.2em;">
                        <?php echo isset($wallet['ecopoints']) ? number_format($wallet['ecopoints'], 2) : '0.00'; ?>
                    </span>
                </h4>
                <small class="text-muted">Eco Points are used to park your bike.</small>
            </div>

    <!-- Map Section -->
      <div id="map" class="container my-4">
        <div class="row">
          <div class="col-12">
            <div class="map-frame rounded p-2 bg-white" style="box-shadow:0 2px 8px rgba(0,0,0,0.12);">
              <iframe id="vicinityMap" src="map/map.php" style="width:100%; height: 600px; border:none; border-radius:8px; overflow:hidden;" title="Vicinity Map"></iframe>
            </div>
          </div>
        </div>
      </div>  
        
<?php
    include("includesss/scripttt.php");
    include("includesss/footerr.php");
    include("includesss/usermodal.php"); 
?>

<script>
  // Assuming `selectedSlotId` is defined in your script where the reservation is handled
  fetch('logic/reserve.php', {
    method: 'POST',
    body: new URLSearchParams({ slot_id: selectedSlotId })
  })
    .then(res => res.text())
    .then(txt => {
      try {
        const data = JSON.parse(txt);
        if (data.success) {
          // handle success (update UI)
        } else {
          alert('Server: ' + (data.message || 'unknown error'));
        }
      } catch (err) {
        console.error('reserve.php returned non-JSON response:', txt);
        alert('Server returned invalid JSON. Check console / Network response for details.');
      }
    })
    .catch(err => {
      console.error('Fetch error', err);
      alert('Network error: ' + err.message);
    });
</script>
