document.addEventListener("DOMContentLoaded", function() {
  const bookingForm = document.getElementById("bookingForm");

  if (bookingForm) {
    bookingForm.addEventListener("submit", function(event) {
      const name = document.getElementById("name").value.trim();
      const phone = document.getElementById("phone").value.trim();
      const email = document.getElementById("email").value.trim();
      const date = document.getElementById("date").value;
      const timeFrom = document.getElementById("timeFrom").value;
      const timeTo = document.getElementById("timeTo").value;

      let errors = [];

      if (!name) {
        errors.push("Please enter your full name.");
      }

      if (!phone) {
        errors.push("Please enter your phone number.");
      } else if (!/^[0-9]{10,}$/.test(phone)) {
        errors.push("Phone number must be at least 10 digits and numeric only.");
      }

      if (!email) {
        errors.push("Please enter your email address.");
      } else if (!/\S+@\S+\.\S+/.test(email)) {
        errors.push("Please enter a valid email address.");
      }

      if (!date) {
        errors.push("Please select a date.");
      }

      if (!timeFrom || !timeTo) {
        errors.push("Please select both booking start and end time.");
      } else if (timeFrom >= timeTo) {
        errors.push("Start time must be earlier than end time.");
      }

      if (errors.length > 0) {
        event.preventDefault();
        alert(errors.join("\n"));
      } else {
        alert("Booking submitted successfully!");
      }
    });
  }
});

document.addEventListener("DOMContentLoaded", function() {
  const bookingForm = document.getElementById("bookingForm");

  if (bookingForm) {
    bookingForm.addEventListener("submit", function(event) {
      const date = document.getElementById("date").value;
      const timeFrom = document.getElementById("timeFrom").value;
      const timeTo = document.getElementById("timeTo").value;

      let errors = [];

      if (!date) {
        errors.push("Please select a date.");
      }

      if (!timeFrom || !timeTo) {
        errors.push("Please select both booking start and end time.");
      } else if (timeFrom >= timeTo) {
        errors.push("Start time must be earlier than end time.");
      }

      if (errors.length > 0) {
        event.preventDefault();
        alert(errors.join("\n"));
      } else {
        alert("Booking submitted successfully!");
      }
    });
  }

  // FullCalendar integration
  const calendarEl = document.getElementById('calendar');

  if (calendarEl) {
    const calendar = new FullCalendar.Calendar(calendarEl, {
      initialView: 'dayGridMonth',
      height: 300, // smaller height
      events: [
        { title: 'Booked: 10am-12pm', start: '2025-07-25' },
        { title: 'Booked: 2pm-4pm', start: '2025-07-27' }
      ]
    });
    calendar.render();
  }
});

const form = document.getElementById('bookingForm');
const successMessage = document.getElementById('successMessage');

form.addEventListener('submit', function(event) {
  event.preventDefault();

  const formData = new FormData(form);

  fetch('book.php', {
    method: 'POST',
    body: formData
  })
  
  .then(response => response.text())
  .then(data => {
    successMessage.textContent = data;
    form.reset();
  })
  .catch(error => {
    successMessage.textContent = "Booking failed. Please try again.";
    console.error('Error:', error);
  });
});



