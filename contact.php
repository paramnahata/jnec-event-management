<?php include 'includes/header.php'; ?>
<h1>Contact</h1>
<?php
  $contact_success = null;
  $contact_error = null;
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || $email === '' || $message === '') {
      $contact_error = "All fields are required.";
    } else {
      $stmt = $mysqli->prepare("INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)");
      if ($stmt) {
        $stmt->bind_param("sss", $name, $email, $message);
        if ($stmt->execute()) {
          $contact_success = "Thanks! Your message has been received.";
        } else {
          $contact_error = "Failed to submit. Try again.";
        }
        $stmt->close();
      } else {
        $contact_error = "Failed to prepare statement.";
      }
    }
  }
?>
<?php if ($contact_success): ?>
  <div class="card" data-auto-dismiss><p><?= htmlspecialchars($contact_success) ?></p></div>
<?php elseif ($contact_error): ?>
  <div class="card" data-auto-dismiss><p style="color:#b91c1c;"><?= htmlspecialchars($contact_error) ?></p></div>
<?php endif; ?>

<form method="post" action="contact">
  <div class="row">
    <div>
      <label>Name</label>
      <input type="text" name="name" required>
    </div>
    <div>
      <label>Email</label>
      <input type="email" name="email" required>
    </div>
  </div>
  <div class="row row-1">
    <div>
      <label>Message</label>
      <textarea name="message" required></textarea>
    </div>
  </div>
  <div class="actions">
    <button class="btn primary" type="submit">Send</button>
  </div>
</form>
<?php include 'includes/footer.php'; ?>
