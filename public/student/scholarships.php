<?php
// Student scholarships: screen "2.2 Scholarships" in Figma.

// TODO: sample data from the design. Replace it with Oracle queries after login works.
$student = [
    'id'   => '22-47101-1',
    'name' => 'Ayesha Siddiqua',
];
$currentSemester = 'Fall 2026-2027';

$scholarships = [
    ['id' => 502, 'name' => 'Dr. Anwarul Abedin Scholarship',                 'category' => 'Academic',         'min_cgpa' => 3.80, 'min_credits' => 12, 'gender' => 'Female', 'waiver' => 100],
    ['id' => 501, 'name' => 'Academic Scholarship for Regular Students',      'category' => 'Academic',         'min_cgpa' => 3.75, 'min_credits' => 14, 'gender' => 'Any',    'waiver' => 50],
    ['id' => 503, 'name' => 'General Need Based Waiver',                      'category' => 'Financial aid',    'min_cgpa' => 3.50, 'min_credits' => 14, 'gender' => 'Any',    'waiver' => 25],
    ['id' => 504, 'name' => 'Sibling Waiver',                                 'category' => 'Financial aid',    'min_cgpa' => 2.00, 'min_credits' => 12, 'gender' => 'Any',    'waiver' => 20],
    ['id' => 505, 'name' => 'Extra-Curricular Scholarship (Sports and Club)', 'category' => 'Extra-curricular', 'min_cgpa' => 3.00, 'min_credits' => 12, 'gender' => 'Any',    'waiver' => 30],
];

// The chosen filter comes from the link, for example scholarships.php?category=Academic

$categories = ['All', 'Academic', 'Financial aid', 'Extra-curricular'];
$selected = $_GET['category'] ?? 'All';
if (!in_array($selected, $categories, true)) {
    $selected = 'All';
}

// Keep only the scholarships of the chosen category
$shown = [];
foreach ($scholarships as $s) {
    if ($selected === 'All' || $s['category'] === $selected) {
        $shown[] = $s;
    }
}

$pageTitle = 'Scholarships';
$userName = $student['name'];
$userInfo = $student['id'];
require __DIR__ . '/../../app/includes/student-menu.php';
require __DIR__ . '/../../app/includes/header.php';
?>
<div class="page-title">
  <div>
    <h1>Scholarships for you</h1>
    <p>You meet the rules for all <?= count($scholarships) ?> scholarships in <?= $currentSemester ?>.</p>
  </div>
</div>

<nav class="filters" aria-label="Scholarship category">
  <?php foreach ($categories as $category): ?>
  <a href="?category=<?= urlencode($category) ?>"
    <?= $category === $selected ? 'aria-current="true"' : '' ?>><?= $category ?></a>
  <?php endforeach; ?>
</nav>

<p class="note">Every scholarship also needs attendance above 80%, no F, I, W, UW or retaken course, and no disciplinary
  action. You can hold only one award in a semester.</p>

<?php foreach ($shown as $i => $s): ?>
<section class="card scholarship">
  <div>
    <h2><?= htmlspecialchars($s['name']) ?></h2>
    <p><?= htmlspecialchars($s['category']) ?></p>
  </div>
  <p class="rule">Minimum CGPA <strong><?= number_format($s['min_cgpa'], 2) ?></strong></p>
  <p class="rule">Minimum credits <strong><?= $s['min_credits'] ?></strong></p>
  <p class="rule">Gender <strong><?= htmlspecialchars($s['gender']) ?></strong></p>
  <p class="waiver"><strong><?= $s['waiver'] ?>%</strong> tuition waiver</p>
  <a class="button <?= $i === 0 ? '' : 'button-outline' ?>" href="apply.php?id=<?= $s['id'] ?>"
    aria-label="Apply for <?= htmlspecialchars($s['name']) ?>">Apply</a>
</section>
<?php endforeach; ?>
<?php require __DIR__ . '/../../app/includes/footer.php'; ?>