<?php include 'includes/header.php'; ?>
<h1>Register</h1>
<?php
  $reg_success = null;
  $reg_error = null;
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $event    = trim($_POST['event'] ?? '');
    $year     = trim($_POST['year'] ?? '');
    $branch   = trim($_POST['branch'] ?? '');

    if ($fullname === '' || $email === '' || $event === '') {
      $reg_error = "Name, Email, and Event are required.";
    } else {
      $stmt = $mysqli->prepare("INSERT INTO registrations (fullname, email, phone, event, year, branch) VALUES (?, ?, ?, ?, ?, ?)");
      if ($stmt) {
        $stmt->bind_param("ssssss", $fullname, $email, $phone, $event, $year, $branch);
        if ($stmt->execute()) {
          $reg_success = "Registration successful! Check your email for updates.";
        } else {
          $reg_error = "Failed to register. Maybe already registered?";
        }
        $stmt->close();
      } else {
        $reg_error = "Failed to prepare statement.";
      }
    }
  }
?>
<?php if ($reg_success): ?>
  <div class="card" data-auto-dismiss><p><?= htmlspecialchars($reg_success) ?></p></div>
<?php elseif ($reg_error): ?>
  <div class="card" data-auto-dismiss><p style="color:#b91c1c;"><?= htmlspecialchars($reg_error) ?></p></div>
<?php endif; ?>

<form method="post" action="register">
  <div class="row">
    <div>
      <label>Full Name</label>
      <input type="text" name="fullname" required>
    </div>
    <div>
      <label>Email</label>
      <input type="email" name="email" required>
    </div>
  </div>
  <div class="row">
    <div>
      <label>Phone</label>
      <input type="text" name="phone" placeholder="+91-XXXXXXXXXX">
    </div>
    <div>
      <label>Event</label>
      <select name="event" required>
        <option value="">-- Select Event --</option>
        <option value="tech symposium">Tech Symposium</option>
        <option value="cultural night">Cultural Night</option>
        <option value="sports meet">Sports Meet</option>
      </select>
    </div>
  </div>
  <div class="row">
    <div>
      <label>Year</label>
      <select name="year">
        <option value="">--</option>
        <option value="FY">FY</option>
        <option value="SY">SY</option>
        <option value="TY">TY</option>
        <option value="Final">Final</option>
      </select>
    </div>
    <div>
      <label>Branch</label>
      <input type="text" name="branch" placeholder="Computer, Mech, Civil, ...">
    </div>
  </div>
  <div class="actions">
    <button class="btn primary" type="submit">Register</button>
  </div>
</form>
<?php include 'includes/footer.php'; ?>
