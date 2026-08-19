<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_student();

$faqs = $pdo->query(
    'SELECT f.*, c.name AS category_name FROM faqs f
     LEFT JOIN categories c ON c.id = f.category_id
     ORDER BY f.id'
)->fetchAll();

$pageTitle = 'FAQs';
$assetPath = '../';
require __DIR__ . '/../includes/header.php';
?>

<h4 class="mb-3">Frequently Asked Questions</h4>
<div class="accordion" id="faqAccordion">
  <?php foreach ($faqs as $i => $f): ?>
    <div class="accordion-item mb-2">
      <h2 class="accordion-header">
        <button class="accordion-button <?= $i === 0 ? '' : 'collapsed' ?>" type="button"
                data-bs-toggle="collapse" data-bs-target="#faq<?= $f['id'] ?>">
          <?= h($f['question']) ?>
        </button>
      </h2>
      <div id="faq<?= $f['id'] ?>" class="accordion-collapse collapse <?= $i === 0 ? 'show' : '' ?>" data-bs-parent="#faqAccordion">
        <div class="accordion-body">
          <?= nl2br(h($f['answer'])) ?>
          <?php if ($f['category_name']): ?>
            <br><small class="text-muted">Category: <?= h($f['category_name']) ?></small>
          <?php endif; ?>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<p class="mt-4">Can't find your answer? <a href="submit_ticket.php">Submit a ticket</a> and our team will help.</p>

<?php require __DIR__ . '/../includes/footer.php'; ?>
