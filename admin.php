<<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "facility_booking");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all bookings
$sql = "SELECT * FROM bookings ORDER BY date DESC, time_from DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
body {
    font-family: 'Lato', sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f4f6f8;
}


header {
  background-color: #333;
  color: white;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 10px 20px;
  position: relative;
}

.header-left,
.header-right {
  min-width: 50px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.header-left a,
.header-right a {
  color: white;
  text-decoration: none;
  font-size: 1em;
  font-weight: bold;
}

.header-left a:hover,
.header-right a:hover {
  color: #ffcc00;
  transition: color 0.3s ease;
}

header h1 {
  margin: 0;
  flex: 1;
  text-align: center;
  font-size: 1.2em;
}


/* Table styling */

table {
  border-collapse: collapse;
  width: 95%;
  margin: 20px auto;
  background: #fff;
  box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

th, td {
  border: 1px solid #ccc;
  padding: 10px;
  text-align: left;
}

th {
  background-color: #333;
  color: white;
}

tr:nth-child(even) {
  background-color: #f9f9f9;
}

    </style>
</head>
<body>
    <header>
    <div class="header-left">
      <a href="index.html">Home</a>
    </div>
    <h1>Facility Booking System</h1>
    <div class="header-right">
      <a href="login.php">Admin</a>
    </div>
  </header>
    
    <?php if ($result->num_rows > 0): ?>
        <table>
            <tr>
              <th>Name</th>
              <th>Phone</th>
              <th>Email</th>
              <th>Date</th>
              <th>Time From</th>
              <th>Time To</th>
              <th>Place</th>
              <th>Comments</th>
              <th>Booking Date</th>
            </tr>
            
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>

                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['phone']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= $row['date'] ?></td>
                <td><?= $row['time_from'] ?></td>
                <td><?= $row['time_to'] ?></td>
                <td><?= htmlspecialchars($row['place']) ?></td>
                <td><?= htmlspecialchars($row['comments']) ?></td>
                <td><?= $row['booking_date'] ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No bookings found</p>
    <?php endif; ?>
    
    <?php $conn->close(); ?>
</body>
</html>

