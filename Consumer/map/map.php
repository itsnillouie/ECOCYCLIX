<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Eco Cyclix</title>
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
  <link rel="stylesheet" href="../map/VMCSS.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  
  <div class="map-wrapper" style="min-height:100vh; background:#f8f9fa;">
    <div class="container-fluid px-0 py-2">
      <div class="row justify-content-center gx-0">
        <div class="col-12 col-md-11 col-lg-10">
          <div class="map-frame rounded p-1 bg-white shadow" style="height:90vh; min-height:250px;">
            <div id="map" style="width:100%; height:110%; border-radius:10px;"></div>
          </div>
        </div>
      </div>
    </div>
  </div>

 
 <div id="popup" class="custom-popup">
    <h3 id="popup-title">Parking Slot</h3>
    <p id="popup-description">Details will appear here.</p>
  </div>

  <!-- Booking/Reservation Popup -->
  <div id="timeSelectionPopup" class="time-selection-popup">
    <h3 id="slotDetailsTitle">Slot 1</h3>
    <p id="slotDetailsStatus">Status: Available</p>

    <!-- Step 1: Choose action -->
    <div id="slotDetailsStep1">
      <div class="popup-actions">
        <button id="bookNowButton" onclick="startBooking()">Park Now</button>
        <button id="reserveNowButton" onclick="startReservation()">Reserve Now</button>
      </div>
    </div>

    <!-- Step 2: Choose parking duration -->
    <div id="slotDetailsStep2" style="display: none;">
      <p id="durationPrompt">Select Duration:</p>
      <select id="durationDropdown"></select>
      <div class="popup-actions">
        <button id="confirmDurationButton" onclick="confirmDuration()">Confirm</button>
        <button id="cancelDurationButton" onclick="cancelDuration()">Cancel</button>
      </div>
    </div>

    <!-- Step 3: Choose reservation duration -->
    <div id="slotDetailsStep3" style="display: none;">
      <select id="durationDropdownReserve"></select>
      <div class="popup-actions">
        <button id="confirmReservedSlot" onclick="confirmReservedSlot()">Confirm</button>
        <button id="cancelReservedSlot" onclick="cancelReservedSlot()">Cancel</button>
      </div>
    </div>

    <button id="closeSlotDetails" onclick="closeSlotDetailsPopup()">Close</button>
  </div>

  <!-- Cancel Reservation -->
  <div id="cancelReservationPopup" class="time-selection-popup">
    <h3>Cancel Reservation</h3>
    <p>Are you sure you want to cancel your reservation?</p>
    <div class="popup-actions">
      <button id="confirmCancelReservation" onclick="confirmCancelReservation()">Yes</button>
      <button id="closeCancelReservation" onclick="closeCancelReservation()">No</button>
    </div>
  </div>

  <!-- Booking Details -->
  <div id="bookingDetailsPopup" class="time-selection-popup">
    <h3 id="bookingDetailsTitle">Booking Details</h3>
    <p id="bookingSlotInfo">Slot: N/A</p>
    <p id="bookingDurationInfo">Duration: N/A</p>
    <p id="countdownTimer">Time Remaining: N/A</p>
    <button id="closeBookingDetails" onclick="closeBookingDetailsPopup()">Close</button>
    <button id="cancelBookingButton" onclick="cancelBooking()">Cancel Booking</button>
  </div>

  <!-- Reservation Details -->
  <div id="reservationDetailsPopup" class="time-selection-popup">
    <h3>Reservation Details</h3>
    <p id="reservationSlotInfo">Slot: N/A</p>
    <p id="reservationDurationInfo">Duration: N/A minutes</p>
    <p id="reservationCountdown">Time Remaining: N/A</p>
    <div class="popup-actions">
      <button id="cancelReservationButton" onclick="cancelReservation()">Cancel Reservation</button>
      <button id="closeReservationDetails" onclick="closeReservationDetails()">Close</button>
    </div>
  </div>

  <!-- Reservation Confirmation Popup -->
  <div id="reserveConfirmPopup" class="time-selection-popup" style="display:none;">
    <h3>Confirm Reservation</h3>
    <p>Reservation is only 5 minutes. Do you want to continue?</p>
    <div class="popup-actions">
      <button onclick="confirmFiveMinuteReservation()">Confirm</button>
      <button onclick="closeReserveConfirmPopup()">Cancel</button>
    </div>
  </div>

  <!-- Scripts -->
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
  <script src="../map/VMJS.js"></script>

 
  <script>
    function startBooking() {
      document.getElementById("slotDetailsStep1").style.display = "none";
      document.getElementById("slotDetailsStep2").style.display = "block";

      const dropdown = document.getElementById("durationDropdown");
      dropdown.innerHTML = "";

      [1, 2, 3, 6, 8].forEach(hours => {
        const option = document.createElement("option");
        option.value = hours;
        option.textContent = `${hours} hour(s)`;
        dropdown.appendChild(option);
      });
    }

    function confirmDuration() {
  const selected = document.getElementById("durationDropdown").value;
  const hours = parseInt(selected);
  if (!selectedSlotId || !hours) {
    alert("Please select a slot and duration.");
    return;
  }
  fetch('../logic/booking.php', {
    method: 'POST',
    body: new URLSearchParams({ slot_id: selectedSlotId, duration: hours })
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      alert(`✅ Parking confirmed for ${hours} hour(s).`);
      window.parent.postMessage({ type: "UPDATE_POINTS" }, "*");
      closeSlotDetailsPopup();
    } else {
      alert("❌ " + data.message);
    }
  })
  .catch(() => {
    alert("❌ Error booking slot.");
  });
}

    function cancelDuration() {
      document.getElementById("slotDetailsStep2").style.display = "none";
      document.getElementById("slotDetailsStep1").style.display = "block";
    }

    function startReservation() {
  // Show the confirmation popup
  document.getElementById("reserveConfirmPopup").style.display = "block";
  document.getElementById("timeSelectionPopup").style.display = "none";
}

    function confirmFiveMinuteReservation() {
  if (!selectedSlotId) {
    alert("No slot selected!");
    return;
  }
  fetch('../logic/reserve.php', {
    method: 'POST',
    body: new URLSearchParams({ slot_id: selectedSlotId, duration: 5 })
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      alert(`✅ Reserved for 5 minutes.`);
      window.parent.postMessage({ type: "UPDATE_POINTS" }, "*");
      closeReserveConfirmPopup();
      closeSlotDetailsPopup();
    } else {
      alert("❌ " + data.message);
      closeReserveConfirmPopup();
      document.getElementById("timeSelectionPopup").style.display = "block";
    }
  })
  .catch(() => {
    alert("❌ Error reserving slot.");
    closeReserveConfirmPopup();
    document.getElementById("timeSelectionPopup").style.display = "block";
  });
}

   function confirmReservedSlot() {
  const selected = document.getElementById("durationDropdownReserve").value;
  const minutes = parseInt(selected);
  const success = deductPointsForReservation(minutes);

  if (success) {
    alert(`✅ Reserved for ${minutes} minutes.`);

    // ✅ Tell parent page to update points UI
    window.parent.postMessage({ type: "UPDATE_POINTS" }, "*");

    closeSlotDetailsPopup();
  } else {
    alert("❌ Not enough points to reserve.");
  }
}

    function cancelReservedSlot() {
      document.getElementById("slotDetailsStep3").style.display = "none";
      document.getElementById("slotDetailsStep1").style.display = "block";
    }

    function closeSlotDetailsPopup() {
      document.getElementById("slotDetailsStep1").style.display = "block";
      document.getElementById("slotDetailsStep2").style.display = "none";
      document.getElementById("slotDetailsStep3").style.display = "none";
      document.getElementById("timeSelectionPopup").style.display = "none";
    }

    function closeReserveConfirmPopup() {
      document.getElementById("reserveConfirmPopup").style.display = "none";
      document.getElementById("timeSelectionPopup").style.display = "block";
    }

    // Add this function if missing
    function deductPointsForReservation(minutes) {
    // TODO: Implement actual point deduction logic
    // For now, always return true
    return true;
  }
  </script>
</body>
</html>