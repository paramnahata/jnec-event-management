// Minimal JS for demo behaviors
document.addEventListener('DOMContentLoaded', function() {
  const alerts = document.querySelectorAll('[data-auto-dismiss]');
  alerts.forEach(el => setTimeout(() => el.remove(), 4000));
});
