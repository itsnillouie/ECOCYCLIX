const map = L.map('map').setView([14.59007, 121.02556], 20);

    // Create a pane for slot buttons that sits above the default marker pane
    map.createPane('slotPane');
    map.getPane('slotPane').style.zIndex = 650;

    const osm = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    const myIcon = L.icon({
      iconUrl: 'Logo.svg',
      iconSize: [38, 95],
    });

    const popupElement = document.getElementById("popup");
    const popupTitle = document.getElementById("popup-title");
    const popupDescription = document.getElementById("popup-description");

    const reservedSlots = {};
    const slotStatuses = {}; // Tracks the status of each slot
    const activeSlotMarkers = [];

    const timeSelectionPopup = document.getElementById("timeSelectionPopup");
    let currentSlotId = null;
    let currentSlotButton = null;
    let hasActiveReservation = false; // Tracks if the user already has a reservation
    let hasActiveBooking = false; // Tracks if user has an active booking
    let currentBookingSlotId = null; // Track which slot is currently booked

    function reserveSlot(slotId, button) {
      if (hasActiveReservation) {
        alert("You already have an active reservation. Please cancel it before reserving another slot.");
        return;
      }

      currentSlotId = slotId;
      currentSlotButton = button;

      // Reset all steps to initial state
      document.getElementById("slotDetailsStep1").style.display = "block";
      document.getElementById("slotDetailsStep2").style.display = "none";
      document.getElementById("slotDetailsStep3").style.display = "none";

      // Hide ALL slot buttons (existing code)
      activeSlotMarkers.forEach(marker => {
        const markerElement = marker.getElement();
        if (markerElement) {
          const slotBtn = markerElement.querySelector('.slot-button');
          if (slotBtn) {
            slotBtn.classList.remove("show");
            slotBtn.style.opacity = "0";
            slotBtn.style.transform = "scale(0.5)";
          }
        }
      });
// 🔹 Notify parent (index.html) about points or slot changes
function notifyParent(message) {
  window.parent.postMessage(message, "*");
}

// 🔹 Update slot status & refresh UI
function updateSlotStatus(slotId, status, duration, expirationTime) {
  slotStatuses[slotId] = { status, duration, expirationTime };
  refreshAllSlotButtons();

  // ✅ Tell index.html the slot changed
  notifyParent({ type: "UPDATE_SLOT", slotId, status });
}

      // Show the time selection popup
      timeSelectionPopup.style.display = 'block';
      showSlotDetailsPopup(slotId); // This will update the title/status

      // Hide the custom info popup
      const popupElement = document.getElementById("popup");
      if (popupElement) {
        popupElement.style.display = 'none';
      }
    }
 
    function showCancelReservationPopup(slotId, duration) {
      const cancelReservationPopup = document.getElementById("cancelReservationPopup");
    
      // Update the popup content
      cancelReservationPopup.querySelector("h3").textContent = `Cancel Reservation for Slot: ${slotId}`;
      cancelReservationPopup.querySelector("p").textContent = `Reservation Duration: ${duration}`;
    
      // Show the popup
      cancelReservationPopup.style.display = "block";
    
      // Store the slotId for cancellation
      cancelReservationPopup.dataset.slotId = slotId;
    }
        
    // Removed event listeners for non-existent buttons

    function confirmCancelReservation() {
      const cancelReservationPopup = document.getElementById("cancelReservationPopup");
      const slotId = cancelReservationPopup.dataset.slotId; // Retrieve the slotId

    }

    function closeCancelReservation() {
      const cancelReservationPopup = document.getElementById("cancelReservationPopup");
      cancelReservationPopup.style.display = "none"; // Hide the popup
    }

    function cancelSlotReservation(slotId) {
      console.log(`Canceling reservation for slot: ${slotId}`);
      
      // Reset the slot status to available
      slotStatuses[slotId] = { status: 'available' };
      
      // Find and update the correct slot button
      activeSlotMarkers.forEach(marker => {
        if (marker.options.slotId === slotId) {
          const button = marker.getElement()?.querySelector('.slot-button');
          if (button) {
            button.className = 'slot-button available';
            button.textContent = slotId.split('-').pop();
            button.onclick = () => reserveSlot(slotId, button);
          }
        }
      });
  
  // Close the reservation details popup if open
  closeReservationDetails();
  
  hasActiveReservation = false;
}
    

      function updateSlotButtons() {
        const slotButtons = document.querySelectorAll(".slot-button");
        slotButtons.forEach((button) => {
          const slotId = button.getAttribute("data-slot-id");
          if (slotId) {
            button.onclick = () => {
              // Show time left for booked slot
              const duration = getDurationForSlot(slotId);
              if (duration) {
                showTimeLeftNotification(`Time left for slot ${slotId}: ${duration} minutes.`);
              }
            };
          }
        });
      }

      // Function to get duration for a slot
              function getDurationForSlot(slotId) {
                const slotData = slotStatuses[slotId];
                if (slotData && slotData.status === "booked") {
                  return slotData.duration; // Return the stored duration
                }
                return null; // Return null if no duration is available
              }

        function showTimeLeftNotification(message) {
          const notification = document.getElementById("timeLeftNotification");
          notification.textContent = message;
          notification.style.display = "block";
          setTimeout(() => {
            notification.style.display = "none";
          }, 3000); // Hide the notification after 3 seconds
        }

  /* function refreshAllSlotButtons() {
  activeSlotMarkers.forEach(marker => {
    const slotId = marker.options.slotId;
    const button = marker.getElement()?.querySelector('.slot-button');

    if (button) {
      const status = slotStatuses[slotId]?.status || 'available';
      const duration = slotStatuses[slotId]?.duration || null;

      // Reset classes and set current status
      button.className = 'slot-button';
      button.classList.add(status);
      button.classList.add('show');

      // Set button text
      button.textContent =
        status === 'reserved'
          ? '✔'
          : status === 'booked'
            ? `B(${duration}h)`
            : slotId.split('-').pop();

      // Set appropriate click handler
      if (status === 'reserved') {
        button.onclick = () => showReservationDetailsPopup(slotId, duration);
        button.style.pointerEvents = "auto"; // keep clickable
      } else if (status === 'booked') {
        button.onclick = () => showBookingDetailsPopup(slotId, duration);
        button.style.pointerEvents = "none"; // prevent booking again, but stays red
      } else {
        button.onclick = () => {
          selectedSlotId = slotId;
          showSlotDetailsPopup(slotId);
        };
        button.style.pointerEvents = "auto";
      } 

      // Debug log
      console.log("Refreshed:", slotId, "Status:", status, "Classes:", button.className, "Text:", button.textContent);
    }
  });
}

*/
  
function animateSlotButtons(lat, lng, title) {
  clearSlotMarkers(); // Clear existing slot markers
  activeSlotMarkers.length = 0; // clear the array

  const radius = 0.0004;
  const latOffset = 0.0001;
  const lngOffset = -0.0001;
  const initialOffset = 0.00005;

  const slotPositions = [];
  for (let i = 0; i < 8; i++) {
    const angle = (2 * Math.PI / 8) * i;
    const initialLat = lat + latOffset + initialOffset * Math.cos(angle);
    const initialLng = lng + lngOffset + initialOffset * Math.sin(angle);
    const finalLat = lat + latOffset + radius * Math.cos(angle);
    const finalLng = lng + lngOffset + radius * Math.sin(angle);
    slotPositions.push({ initialLat, initialLng, finalLat, finalLng, angle });
  }

  let index = 0;

  function animateNext() {
    if (index >= slotPositions.length) return;

    const { initialLat, initialLng, finalLat, finalLng } = slotPositions[index];
    const slotId = `${title}-slot-${index + 1}`;
    
    // Get the current status of the slot
    const status = slotStatuses[slotId]?.status || 'available';
    const duration = slotStatuses[slotId]?.duration || null;

    // Create button with correct initial state
    const buttonHTML = `
      <button class="slot-button ${status} ${status !== 'available' ? 'show' : ''}" 
              data-slot-id="${slotId}">
        ${status === 'reserved' ? '✔' : status === 'booked' ? 'B' : index + 1}
      </button>`;

    const buttonIcon = L.divIcon({
      html: buttonHTML,
      className: '',
      iconSize: [0, 0],
    });

    const marker = L.marker([initialLat, initialLng], {
      icon: buttonIcon,
      slotId: slotId,
      pane: 'slotPane',
    }).addTo(map);

    activeSlotMarkers.push(marker);

    // Animation logic
    const animationDuration = 200;
    const frameRate = 30;
    const totalFrames = animationDuration / (1000 / frameRate);

    let currentFrame = 0;
    const latStep = (finalLat - initialLat) / totalFrames;
    const lngStep = (finalLng - initialLng) / totalFrames;

    function smoothMove() {
      if (currentFrame >= totalFrames) {
        marker.setLatLng([finalLat, finalLng]);
        const button = marker.getElement()?.querySelector('.slot-button');
        if (button) {
          // Only animate 'show' for available slots
          if (status === 'available') {
            button.classList.add('show');
          } else if (status === 'booked') {
            button.classList.add('show', 'booked');
          }
          
          // Set click handler
          if (status === 'reserved') {
            button.onclick = () => showReservationDetailsPopup(slotId, duration);
          } else if (status === 'booked') {
            button.onclick = () => showBookingDetailsPopup(slotId, duration);
          } else {
            button.onclick = () => {
              selectedSlotId = slotId;
              showSlotDetailsPopup(slotId);
            };
          }
        }
        return;
      }

      const newLat = initialLat + latStep * currentFrame;
      const newLng = initialLng + lngStep * currentFrame;
      marker.setLatLng([newLat, newLng]);

      currentFrame++;
      requestAnimationFrame(smoothMove);
    }

    smoothMove();

    index++;
    setTimeout(animateNext, 20);
  }

  animateNext();
}
          
    function addParkingMarker(lat, lng, title, description) {
      const markerContainer = L.divIcon({
        html: `
          <div class="marker-container">
            <img src="Logo.svg" style="width: 38px; height: 95px;" />
            <div class="arrow"></div>
          </div>`,
        className: '',
        iconSize: [38, 95]
      });
    
      const marker = L.marker([lat, lng], { icon: markerContainer }).addTo(map);
    
      marker.on('click', () => {
        map.setView([lat, lng], 18);
    
        // Show the popup in the fixed center-top position
        const popupElement = document.getElementById("popup");
        popupElement.style.display = 'block'; // Make the popup visible
    
        // Update popup content
        const popupTitle = document.getElementById("popup-title");
        const popupDescription = document.getElementById("popup-description");
        popupTitle.textContent = title;
        popupDescription.textContent = description;
    
        animateSlotButtons(lat, lng, title); // Regenerate slot buttons
      });
    }

    window.reserveSlot = reserveSlot;

    // Add legend to the map
    const legend = L.control({ position: 'bottomright' });

    legend.onAdd = function (map) {
      const div = L.DomUtil.create('div', 'leaflet-control legend');
      div.innerHTML += '<div><span style="background-color: #4CAF50"></span> Available</div>';
      div.innerHTML += '<div><span style="background-color: red"></span> Booked</div>';
      div.innerHTML += '<div><span style="background-color: yellow"></span> Reserved</div>';
      div.innerHTML += '<div><span style="background-color: blue"></span> Pending</div>';
      div.innerHTML += '<div><span style="background-color: gray"></span> Unavailable</div>';
      return div;
    };

    // Add parking markers to the map
    addParkingMarker(14.589734, 121.025057, 'Parking Slot 2', 'This is the description for Parking Slot 2.');
    addParkingMarker(14.590665, 121.025355, 'Parking Slot 1', 'This is the description for Parking Slot 1.');
    addParkingMarker(14.589808, 121.025438, 'Parking Slot 3', 'This is the description for Parking Slot 3.');
    
    // Popup-related functions
    function showTopRightPopup(title, description) {
      const popupElement = document.getElementById("popup");
      const popupTitle = document.getElementById("popup-title");
      const popupDescription = document.getElementById("popup-description");
    
      popupTitle.textContent = title;
      popupDescription.textContent = description;
      popupElement.style.display = 'block';
    }
    
    function hideTopRightPopup() {
      const popupElement = document.getElementById("popup");
      popupElement.style.display = 'none';
    }
    
    // Clear slot markers
    function clearSlotMarkers() {
      activeSlotMarkers.forEach(marker => map.removeLayer(marker)); // Remove each marker from he map
      activeSlotMarkers.length = 0; // Clear the array of active markers
    }

    legend.addTo(map);

    document.addEventListener("click", (event) => {
      const timeSelectionPopup = document.getElementById("timeSelectionPopup");
      const customPopup = document.getElementById("popup");
      const reservationPopup = document.getElementById("reservationDetailsPopup");

      // Check if click is inside any relevant popup or slot button
      if (
        (timeSelectionPopup && timeSelectionPopup.contains(event.target)) ||
        (customPopup && customPopup.contains(event.target)) ||
        (reservationPopup && reservationPopup.contains(event.target)) ||
        event.target.closest(".slot-button")
      ) {
        return; // Do nothing if click is inside relevant element
      }

      // Hide all slot buttons
      activeSlotMarkers.forEach(marker => {
        const markerElement = marker.getElement();
        if (markerElement) {
          const button = markerElement.querySelector('.slot-button');
          if (button) {
            button.classList.remove('show');
            button.classList.remove('booked');
          }
        }
      });

      // Reset the time selection popup to step 1
      document.getElementById("slotDetailsStep1").style.display = "block";
      document.getElementById("slotDetailsStep2").style.display = "none";
      document.getElementById("slotDetailsStep3").style.display = "none";

      // Hide all popups
      if (timeSelectionPopup) timeSelectionPopup.style.display = "none";
      if (customPopup) customPopup.style.display = "none";
      if (reservationPopup) reservationPopup.style.display = "none";
    });

    let selectedSlotId = null; // Track the currently selected slot
    let selectedAction = null; // Track the selected action (book or reserve)
    
      function showSlotDetailsPopup(slotId) {
      const slotDetailsPopup = document.getElementById("timeSelectionPopup");
      const slotDetailsTitle = document.getElementById("slotDetailsTitle");
      const slotDetailsStatus = document.getElementById("slotDetailsStatus");
    
      // Update the popup content
      selectedSlotId = slotId; // Store the selected slot ID
      const statusObj = slotStatuses[slotId];
      let statusText = "Available";
      if (statusObj && statusObj.status) {
        statusText = statusObj.status.charAt(0).toUpperCase() + statusObj.status.slice(1);
      }
      slotDetailsTitle.textContent = `Slot: ${slotId}`;
      slotDetailsStatus.textContent = `Status: ${statusText}`;
    
      // Show the popup
      slotDetailsPopup.style.display = "block";
    
      // Reset to step 1
      document.getElementById("slotDetailsStep1").style.display = "block";
      document.getElementById("slotDetailsStep2").style.display = "none";
      document.getElementById("slotDetailsStep3").style.display = "none";
    }

    // Get the booked slot circle element
    const bookedSlotCircle = document.getElementById("booked-slot-circle");
      if (bookedSlotCircle) {
      bookedSlotCircle.addEventListener("click", function() {
      showBookingDetailsPopup();
   });
    }
    
    function closeSlotDetailsPopup() {
      const slotDetailsPopup = document.getElementById("timeSelectionPopup");
      slotDetailsPopup.style.display = "none";

      // Reset all steps
      document.getElementById("slotDetailsStep1").style.display = "block";
      document.getElementById("slotDetailsStep2").style.display = "none";
      document.getElementById("slotDetailsStep3").style.display = "none";

      // Re-show all slot buttons
      activeSlotMarkers.forEach(marker => {
        const markerElement = marker.getElement();
        if (markerElement) {
          const slotBtn = markerElement.querySelector('.slot-button');
          if (slotBtn) {
            slotBtn.classList.add("show");
            slotBtn.style.opacity = "1";
            slotBtn.style.transform = "scale(1)";
          }
        }
      });

      // Reset selection state
      selectedAction = null;
      selectedSlotId = null;
      currentSlotId = null;
      currentSlotButton = null;
    }


    
    /*  function startBooking() {
      if (hasActiveBooking) {
        alert("You already have an active booking. Please complete or cancel it before booking another slot.");
        return;
      }
      if (hasActiveReservation) {
        alert("You have an active reservation. Please complete or cancel it before making a booking.");
        return;
      }
      // Check if slot is available
      const slotStatus = slotStatuses[selectedSlotId]?.status || 'available';
      if (slotStatus !== 'available') {
        alert("This slot is not available for booking.");
        return;
      }
      selectedAction = "book";
      showDurationOptions("hours", "Select Booking Duration (Hours):");
      showSlotDetailsStep2();
    }
    
    function startReservation() {
      if (hasActiveReservation) {
        alert("You already have an active reservation. Please cancel it before reserving another slot.");
        return;
      }
      if (hasActiveBooking) {
        alert("You already have an active booking. Please complete or cancel it before reserving a slot.");
        return;
      }
      // Check if slot is available
      const slotStatus = slotStatuses[selectedSlotId]?.status || 'available';
      if (slotStatus !== 'available') {
        alert("This slot is not available for reservation.");
        return;
      }
      selectedAction = "reserve";
      showDurationOptionsForReservation("minutes", "Select Reservation Duration (Minutes):");
      document.getElementById("slotDetailsStep1").style.display = "none";
      document.getElementById("slotDetailsStep2").style.display = "none";
      document.getElementById("slotDetailsStep3").style.display = "block";
    }


    function showDurationOptionsForReservation(unit, prompt) {
      const durationDropdown = document.getElementById("durationDropdownReserve");
      durationDropdown.innerHTML = "";

      // Add options for 5, 10, and 15 minutes
      const options = [5, 10, 15];
      options.forEach((option) => {
        const optionElement = document.createElement("option");
        optionElement.value = option;
        optionElement.textContent = `${option} ${unit}`;
        durationDropdown.appendChild(optionElement);
      });

      document.getElementById("slotDetailsStep1").style.display = "none";
      document.getElementById("slotDetailsStep2").style.display = "none";
      document.getElementById("slotDetailsStep3").style.display = "block";
    }


    function getSelectedSlotId() {
      // Get the selected slot ID from the slot details title
      const slotDetailsTitle = document.getElementById("slotDetailsTitle").textContent;
      // Remove "Slot: " and trim
      return slotDetailsTitle.replace("Slot: ", "").trim();
    }

    function showSlotDetailsStep2() {
      // Show the duration selection step
      const slotDetailsStep2 = document.getElementById("slotDetailsStep2");
      slotDetailsStep2.style.display = "block";
    }

    function showSlotDetailsStep3() {
      // Show the duration selection step
      const slotDetailsStep3 = document.getElementById("slotDetailsStep3");
      slotDetailsStep3.style.display = "block";
    }

   function closeBookingDetailsPopup() {
    const bookingDetailsPopup = document.getElementById("bookingDetailsPopup");
    bookingDetailsPopup.style.display = "none";

    // Clear the interval but keep the booking active
    if (window.bookingTimerInterval) {
        clearInterval(window.bookingTimerInterval);
        window.bookingTimerInterval = null;
    }
}
        function cancelBooking() {
      const bookingDetailsPopup = document.getElementById("bookingDetailsPopup");
      bookingDetailsPopup.style.display = "none";
    
      // Find the currently booked slot
      const slotId = currentBookingSlotId;
    
      if (slotId && slotStatuses[slotId]) {
        // Set slot to available
        slotStatuses[slotId] = { status: 'available' };
        refreshAllSlotButtons();
      }
    
      // Reset booking flags
      hasActiveBooking = false;
      currentBookingSlotId = null;
    
      // Clear booking timer if running
      if (window.bookingTimerInterval) {
        clearInterval(window.bookingTimerInterval);
        window.bookingTimerInterval = null;
      }
    }
          // Show step 2 and hide step 1
          document.getElementById("slotDetailsStep1").style.display = "none";
          document.getElementById("slotDetailsStep2").style.display = "block"; */

function confirmReservedSlot() {
    const selectedSlotId = document.querySelector('[data-slot-id]')?.dataset.slotId;
    
    if (!selectedSlotId) {
        alert('Please select a slot first');
        return;
    }

    fetch('../logic/reserve.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `slot_id=${selectedSlotId}`
    })
    .then(response => response.text())
    .then(text => {
        try {
            const data = JSON.parse(text);
            if (data.success) {
                // Success handling
                alert('Slot reserved successfully!');
                // Refresh the map or update UI as needed
                location.reload();
            } else {
                // Error handling
                alert(data.message || 'Failed to reserve slot');
            }
        } catch (e) {
            console.error('Server response:', text);
            alert('Invalid server response. Check console for details.');
        }
    })
    .catch(error => {
        console.error('Network error:', error);
        alert('Network error occurred. Please try again.');
    });
}

/*
function showReservationDetailsPopup(slotId, duration, expirationTime) {
    const reservationPopup = document.getElementById("reservationDetailsPopup");
    const slotInfo = document.getElementById("reservationSlotInfo");
    const durationInfo = document.getElementById("reservationDurationInfo");
    const countdownElement = document.getElementById("reservationCountdown");

    // Always get latest info from slotStatuses
    const slotData = slotStatuses[slotId] || {};
    duration = duration || slotData.duration || 0;
    expirationTime = expirationTime || slotData.expirationTime || Date.now();

    slotInfo.textContent = `Slot: ${slotId}`;
    durationInfo.textContent = `Duration: ${duration} minutes`;

    const remainingSeconds = Math.max(0, Math.floor((expirationTime - Date.now()) / 1000));
    if (window.reservationTimerInterval) {
        clearInterval(window.reservationTimerInterval);
    }
    reservationPopup.style.display = "block";
    startReservationCountdown(remainingSeconds, countdownElement, slotId);
}

function startReservationCountdown(remainingSeconds, timerElement, slotId) {
  let remainingTime = remainingSeconds;
  let timerInterval;

  function updateTimer() {
    const minutes = Math.floor(remainingTime / 60);
    const seconds = remainingTime % 60;

    timerElement.textContent = `Time Remaining: ${minutes}m ${seconds}s`;

    if (remainingTime <= 0) {
      clearInterval(timerInterval);
      timerElement.textContent = "Reservation Expired";
      slotStatuses[slotId] = { status: 'available' };
      refreshAllSlotButtons();
      hasActiveReservation = false;
      return;
    }

    remainingTime--;
  }

  if (window.reservationTimerInterval) {
    clearInterval(window.reservationTimerInterval);
  }

  updateTimer();
  window.reservationTimerInterval = setInterval(updateTimer, 1000);
}
function cancelReservation() {
  const reservationPopup = document.getElementById("reservationDetailsPopup");
  const slotId = document.getElementById("reservationSlotInfo").textContent.split(": ")[1];
  
  // Cancel the reservation
  cancelSlotReservation(slotId);
  
  // Close the popup
  reservationPopup.style.display = "none";
}

function closeReservationDetails() {
    const reservationPopup = document.getElementById("reservationDetailsPopup");
    reservationPopup.style.display = "none";
    
    // Clear the interval but keep the reservation active
    if (window.reservationTimerInterval) {
        clearInterval(window.reservationTimerInterval);
        window.reservationTimerInterval = null;
    }
}


    
    function cancelDuration() {
      // Go back to step 1
      document.getElementById("slotDetailsStep1").style.display = "block";
      document.getElementById("slotDetailsStep2").style.display = "none";
    }
    
      function cancelReservedSlot() {
        // Go back to step 1 and hide step 3
        document.getElementById("slotDetailsStep1").style.display = "block";
        document.getElementById("slotDetailsStep2").style.display = "none";
        document.getElementById("slotDetailsStep3").style.display = "none";
      }
    
    function showBookingDetailsPopup(slotId, duration, expirationTime) {
    const bookingDetailsPopup = document.getElementById("bookingDetailsPopup");
    const bookingSlotInfo = document.getElementById("bookingSlotInfo");
    const bookingDurationInfo = document.getElementById("bookingDurationInfo");
    const countdownTimer = document.getElementById("countdownTimer");

    // Always get latest info from slotStatuses
    const slotData = slotStatuses[slotId] || {};
    duration = duration || slotData.duration || 0;
    expirationTime = expirationTime || slotData.expirationTime || Date.now();

    bookingSlotInfo.textContent = `Slot: ${slotId}`;
    bookingDurationInfo.textContent = `Duration: ${duration} hour(s)`;

    // Calculate remaining time based on expirationTime
    const remainingSeconds = Math.max(0, Math.floor((expirationTime - Date.now()) / 1000));
    bookingDetailsPopup.style.display = "block";

    if (window.bookingTimerInterval) {
        clearInterval(window.bookingTimerInterval);
    }
    startCountdown(remainingSeconds, countdownTimer, slotId);
}


function startCountdown(remainingSeconds, timerElement, slotId) {
    let remainingTime = remainingSeconds;
    
    // Clear any existing interval
    if (window.bookingTimerInterval) {
        clearInterval(window.bookingTimerInterval);
    }

    function updateTimer() {
        const hours = Math.floor(remainingTime / 3600);
        const minutes = Math.floor((remainingTime % 3600) / 60);
        const seconds = remainingTime % 60;

        timerElement.textContent = `Time Remaining: ${hours}h ${minutes}m ${seconds}s`;

        if (remainingTime <= 0) {
            clearInterval(window.bookingTimerInterval);
            timerElement.textContent = "Time Remaining: Expired";
            hasActiveBooking = false;
            currentBookingSlotId = null;
            
            if (slotId) {
                slotStatuses[slotId] = { status: 'available' };
                refreshAllSlotButtons();
            }
            return;
        }

        remainingTime--;
    }

    updateTimer();
    window.bookingTimerInterval = setInterval(updateTimer, 1000);
} */

function startReservationCountdown(remainingSeconds, timerElement, slotId) {
    let remainingTime = remainingSeconds;
    
    // Clear any existing interval
    if (window.reservationTimerInterval) {
        clearInterval(window.reservationTimerInterval);
    }

    function updateTimer() {
        const minutes = Math.floor(remainingTime / 60);
        const seconds = remainingTime % 60;

        timerElement.textContent = `Time Remaining: ${minutes}m ${seconds}s`;

        if (remainingTime <= 0) {
            clearInterval(window.reservationTimerInterval);
            timerElement.textContent = "Reservation Expired";
            slotStatuses[slotId] = { status: 'available' };
            refreshAllSlotButtons();
            hasActiveReservation = false;
            return;
        }

        remainingTime--;
    }

    updateTimer();
    window.reservationTimerInterval = setInterval(updateTimer, 1000);
}