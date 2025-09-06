<?php include 'includes/header.php'; ?>
<h1>Upcoming Events</h1>
<div class="grid grid-3">
  <div class="card">
    <h3>Tech Symposium</h3>
    <p class="muted">Seminars & Project Expo</p>
    <p><strong>Date:</strong> 15 Sept</p>
    <a class="btn" href="register">Register</a>
  </div>
  <div class="card">
    <h3>Cultural Night</h3>
    <p class="muted">Music • Dance • Drama</p>
    <p><strong>Date:</strong> 22 Sept</p>
    <a class="btn" href="register">Register</a>
  </div>
  <div class="card">
    <h3>Sports Meet</h3>
    <p class="muted">Track • Field • Games</p>
    <p><strong>Date:</strong> 30 Sept</p>
    <a class="btn" href="register">Register</a>
  </div>
</div>
<div class="card" style="margin-top:16px;">
  <h3>Recent Registrations (latest 10)</h3>
  <?php
    $result = $mysqli->query("SELECT fullname, email, event, created_at FROM registrations ORDER BY id DESC LIMIT 10");
    if ($result && $result->num_rows) {
      echo '<table class="table"><thead><tr><th>Name</th><th>Email</th><th>Event</th><th>When</th></tr></thead><tbody>';
      while ($row = $result->fetch_assoc()) {
        echo '<tr><td>'.htmlspecialchars($row['fullname']).'</td><td>'.htmlspecialchars($row['email']).'</td><td>'.htmlspecialchars(ucfirst($row['event'])).'</td><td>'.htmlspecialchars($row['created_at']).'</td></tr>';
      }
      echo '</tbody></table>';
    } else {
      echo '<p class="muted">No registrations yet.</p>';
    }
  ?>
</div>
<?php include 'includes/footer.php'; ?>
