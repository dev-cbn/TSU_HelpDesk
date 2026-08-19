<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$byCategory = $pdo->query(
    "SELECT c.name, COUNT(t.id) c FROM categories c
     LEFT JOIN tickets t ON t.category_id = c.id
     GROUP BY c.id ORDER BY c.name"
)->fetchAll();

$byStatus = $pdo->query("SELECT status, COUNT(*) c FROM tickets GROUP BY status")->fetchAll();

$avgResolutionHours = $pdo->query(
    "SELECT AVG(TIMESTAMPDIFF(HOUR, created_at, resolved_at)) avg_hrs
     FROM tickets WHERE resolved_at IS NOT NULL"
)->fetch()['avg_hrs'];

$byMonth = $pdo->query(
    "SELECT DATE_FORMAT(created_at, '%Y-%m') ym, COUNT(*) c
     FROM tickets GROUP BY ym ORDER BY ym"
)->fetchAll();

$pageTitle = 'Reports';
$assetPath = '../';
require __DIR__ . '/../includes/header.php';
?>

<h4 class="mb-4">Reports & Analytics</h4>

<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="card p-3 text-center">
      <h4><?= $avgResolutionHours !== null ? round($avgResolutionHours, 1) . ' hrs' : 'N/A' ?></h4>
      <small class="text-muted">Average Resolution Time</small>
    </div>
  </div>
</div>

<div class="row g-3">
  <div class="col-md-6">
    <div class="card p-3">
      <h6>Tickets by Category</h6>
      <canvas id="catChart" height="220"></canvas>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card p-3">
      <h6>Tickets by Status</h6>
      <canvas id="statusChart" height="220"></canvas>
    </div>
  </div>
  <div class="col-12">
    <div class="card p-3">
      <h6>Tickets Over Time</h6>
      <canvas id="monthChart" height="120"></canvas>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
const catLabels = <?= json_encode(array_column($byCategory, 'name')) ?>;
const catData   = <?= json_encode(array_map('intval', array_column($byCategory, 'c'))) ?>;
new Chart(document.getElementById('catChart'), {
  type: 'bar',
  data: { labels: catLabels, datasets: [{ label: 'Tickets', data: catData, backgroundColor: '#0b6e4f' }] },
  options: { plugins: { legend: { display: false } } }
});

const statusLabels = <?= json_encode(array_column($byStatus, 'status')) ?>;
const statusData   = <?= json_encode(array_map('intval', array_column($byStatus, 'c'))) ?>;
new Chart(document.getElementById('statusChart'), {
  type: 'doughnut',
  data: { labels: statusLabels, datasets: [{ data: statusData, backgroundColor: ['#dc3545','#fd7e14','#198754','#6c757d'] }] }
});

const monthLabels = <?= json_encode(array_column($byMonth, 'ym')) ?>;
const monthData   = <?= json_encode(array_map('intval', array_column($byMonth, 'c'))) ?>;
new Chart(document.getElementById('monthChart'), {
  type: 'line',
  data: { labels: monthLabels, datasets: [{ label: 'Tickets Submitted', data: monthData, borderColor: '#0b6e4f', fill: false, tension: 0.3 }] }
});
</script>

<?php require __DIR__ . '/../includes/footer.php'; ?>
