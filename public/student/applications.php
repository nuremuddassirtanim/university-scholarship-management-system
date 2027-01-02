<?php
// Student applications: screen "2.4 My applications" in Figma.
require __DIR__ . '/../../app/includes/badge.php';

// TODO: sample data from the design. Replace it with Oracle queries after login works.
$student = [
    'id'   => '22-47101-1',
    'name' => 'Ayesha Siddiqua',
];

// From APPLICATION, newest first
$applications = [
    ['id' => 601, 'scholarship' => 'Dr. Anwarul Abedin Scholarship', 'semester' => 'Fall 2026-2027', 'date' => '8 Sep 2026', 'cgpa' => 3.88, 'status' => 'Approved'],
];

// Steps of the newest application, oldest first
$history = [
    ['date' => '8 Sep 2026',  'title' => 'Application submitted', 'remarks' => 'CGPA at apply: 3.88',                   'by' => 'Ayesha Siddiqua',                 'status' => 'Submitted'],
    ['date' => '13 Sep 2026', 'title' => 'Committee review',      'remarks' => 'Meets all Dr. Anwarul Abedin criteria.', 'by' => 'Farhana Akter, Committee member', 'status' => 'Recommend'],
    ['date' => '18 Sep 2026', 'title' => 'Department approval',   'remarks' => 'Recommended by the department.',        'by' => 'Shahriar Kabir, Department head', 'status' => 'Approve'],
    ['date' => '24 Sep 2026', 'title' => 'Final decision',        'remarks' => 'All criteria met.',                     'by' => 'Md. Kamal Hossain, Registrar',    'status' => 'Approve'],
];

// null when the student has no award
$award = ['id' => 1001, 'waiver' => 100, 'semester' => 'Fall 2026-2027', 'status' => 'Active'];

$pageTitle = 'My applications';
$userName = $student['name'];
$userInfo = $student['id'];
require __DIR__ . '/../../app/includes/student-menu.php';
require __DIR__ . '/../../app/includes/header.php';
?>
<div class="page-title">
  <div>
    <h1>My applications</h1>
    <p>Every step, with the remarks from each reviewer</p>
  </div>
</div>

<?php if (!$applications): ?>
<p class="note">You have not applied for a scholarship yet.</p>
<?php else: ?>
<section class="card">
  <h2>Applications</h2>
  <div class="table-scroll">
    <table class="table">
      <thead>
        <tr>
          <th scope="col" style="width: 12%">Application</th>
          <th scope="col" style="width: 34%">Scholarship</th>
          <th scope="col" style="width: 15%">Semester</th>
          <th scope="col" style="width: 14%">Applied</th>
          <th scope="col" class="number" style="width: 12%">CGPA at apply</th>
          <th scope="col" style="width: 13%">Status</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($applications as $a): ?>
        <tr>
          <th scope="row"><?= $a['id'] ?></th>
          <td><?= htmlspecialchars($a['scholarship']) ?></td>
          <td><?= htmlspecialchars($a['semester']) ?></td>
          <td><?= $a['date'] ?></td>
          <td class="number"><?= number_format($a['cgpa'], 2) ?></td>
          <td><span class="<?= badgeClass($a['status']) ?>"><?= htmlspecialchars($a['status']) ?></span></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>

<div class="columns columns-history">
  <section class="card">
    <h2>History of application <?= $applications[0]['id'] ?></h2>
    <ol class="history">
      <?php foreach ($history as $h): ?>
      <li>
        <span class="history-date"><?= $h['date'] ?></span>
        <div>
          <h3><?= htmlspecialchars($h['title']) ?></h3>
          <p><?= htmlspecialchars($h['remarks']) ?></p>
          <p class="history-by"><?= htmlspecialchars($h['by']) ?></p>
        </div>
        <span class="<?= badgeClass($h['status']) ?>"><?= htmlspecialchars($h['status']) ?></span>
      </li>
      <?php endforeach; ?>
    </ol>
  </section>

  <section class="card">
    <h2>Your award</h2>
    <?php if ($award): ?>
    <p class="award-waiver"><strong><?= $award['waiver'] ?>%</strong> tuition waiver</p>
    <dl class="details">
      <div>
        <dt>Award ID</dt>
        <dd><?= $award['id'] ?></dd>
      </div>
      <div>
        <dt>Semester</dt>
        <dd><?= htmlspecialchars($award['semester']) ?></dd>
      </div>
      <div>
        <dt>Status</dt>
        <dd class="<?= badgeClass($award['status']) ?>"><?= htmlspecialchars($award['status']) ?></dd>
      </div>
    </dl>
    <p class="note">This award covers one semester. Apply again next semester to be considered.</p>
    <?php else: ?>
    <p>No award yet.</p>
    <?php endif; ?>
  </section>
</div>
<?php endif; ?>
<?php require __DIR__ . '/../../app/includes/footer.php'; ?>
