<?php include "db.php" ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Booking System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

  <style>
    body {
      background: #fdfdfe;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      color: #333;
    }

    h2 {
      background: linear-gradient(90deg, #a2d2ff, #ffc8dd);
      color: #fff;
      border-radius: 12px;
      padding: 15px;
      font-weight: 600;
      text-align: center;
      box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    }

    .booking-card {
      background: #ffffff;
      border: 1px solid #e9ecef;
      border-radius: 12px;
      padding: 25px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
      margin-bottom: 30px;
      transition: transform 0.2s ease-in-out;
    }

    .booking-card:hover {
      transform: scale(1.01);
    }

    .btn-gradient {
      background: linear-gradient(90deg, #a2d2ff, #ffc8dd);
      border: none;
      color: white;
      font-weight: 500;
    }
    .btn-gradient:hover {
      background: linear-gradient(90deg, #ffc8dd, #a2d2ff);
      color: white;
    }

    h3 {
      background: linear-gradient(90deg, #bde0fe, #ffafcc);
      color: #fff;
      padding: 12px;
      border-radius: 10px;
      margin-top: 30px;
      margin-bottom: 20px;
      font-weight: 600;
      text-align: center;
    }

    #calendar {
      background: #ffffff;
      border-radius: 12px;
      padding: 15px;
      border: 1px solid #dee2e6;
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    .floating-btn {
      position: fixed;
      bottom: 30px;
      right: 30px;
      background: linear-gradient(135deg, #a2d2ff, #ffafcc);
      color: white;
      border-radius: 50%;
      padding: 15px 20px;
      font-size: 20px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.2);
      transition: transform 0.2s ease-in-out;
    }
    .floating-btn:hover {
      transform: scale(1.1);
      color: white;
    }

    /* Input styling */
    .form-control {
      background: #fdfdfd;
      border: 1px solid #ced4da;
      color: #495057;
    }
    .form-control:focus {
      border-color: #a2d2ff;
      box-shadow: 0 0 6px rgba(162, 210, 255, 0.6);
    }
  </style>
</head>
<body class="container py-4">

  <h2>📅 Smart Booking System</h2>
  
  <!-- Booking Form -->
  <div class="booking-card">
    <form id="bookingForm" class="row g-3">
      <div class="col-md-4">
        <input type="text" name="name" class="form-control" placeholder="Enter your Name" required> 
      </div>
      <div class="col-md-3">
        <input type="date" name="date" class="form-control" required>
      </div>
      <div class="col-md-3">
        <input type="time" name="time" class="form-control" required> 
      </div>
      <div class="col-md-2">
        <button type="submit" class="btn btn-gradient w-100">Book</button>
      </div>
    </form>
  </div>

  <!-- Calendar -->
  <h3>Your Appointments Calendar</h3>
  <div id="calendar"></div>

  <!-- Floating Button -->
  <a href="list.php" class="floating-btn btn" title="View All Appointments">
    📋
  </a>

  <!-- Bootstrap Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    $(function(){
      $("#bookingForm").submit(function(e){
        e.preventDefault();
        $.post("save.php",$(this).serialize(),function(res){
          if(res=="success"){
            alert("Booked successfully");
            location.reload();
          }
          else if(res=="taken"){
            alert("This slot is already taken!");
          }else{
            alert("Error try again");
          }
        });
      });
    });

    document.addEventListener("DOMContentLoaded", function() {
      var calendarEl = document.getElementById('calendar');
      var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        height: 500,
        events: "fetch_events.php",
        eventColor: '#a2d2ff',
        eventTextColor: '#000'
      });
      calendar.render();
    });
  </script>

</body>
</html>
