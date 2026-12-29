<?php
// Student dashboard: screen "2.1 Dashboard" in Figma.

// TODO: sample data from the design. Replace it with Oracle queries after login works.
$student = [
    'id'         => '22-47101-1',
    'name'       => 'Ayesha Siddiqua',
    'department' => 'Computer Science',
    'level'      => 'Undergraduate',
];
$currentSemester = 'Fall 2026-2027';

$application = [
    'id'          => 601,
    'scholarship' => 'Dr. Anwarul Abedin Scholarship',
    'date'        => '8 Sep 2026',
    'status'      => 'Dept Approved',
];

// state is done, current or next
$steps = [
    ['name' => 'You applied',     'note' => '8 Sep 2026',             'state' => 'done'],
    ['name' => 'Committee',       'note' => 'Recommended, 13 Sep',    'state' => 'done'],
    ['name' => 'Department head', 'note' => 'Approved, 18 Sep',       'state' => 'done'],
    ['name' => 'Registrar',       'note' => 'Final decision is next', 'state' => 'current'],
    ['name' => 'Award',           'note' => 'Created if approved',    'state' => 'next'],
];

$uploadId = 301;
$record = [
    'Semester'              => 'Summer 2025-2026',
    'CGPA'                  => '3.88',
    'Credits'               => '15',
    'Attendance'            => '94%',
    'F, I, W, UW or retake' => 'None',
    'Disciplinary action'   => 'None',
];

$scholarships = [
    ['name' => 'Dr. Anwarul Abedin Scholarship',                 'category' => 'Academic',         'waiver' => 100],
    ['name' => 'Academic Scholarship for Regular Students',      'category' => 'Academic',         'waiver' => 50],
    ['name' => 'General Need Based Waiver',                      'category' => 'Financial aid',    'waiver' => 25],
    ['name' => 'Sibling Waiver',                                 'category' => 'Financial aid',    'waiver' => 20],
    ['name' => 'Extra-Curricular Scholarship (Sports and Club)', 'category' => 'Extra-curricular', 'waiver' => 30],
];

$firstName = explode(' ', $student['name'])[0];

$pageTitle = 'Dashboard';
$userName = $student['name'];
$userInfo = $student['id'];
require __DIR__ . '/../../app/includes/student-menu.php';
require __DIR__ . '/../../app/includes/header.php';
?>
    <div class="page-title">
      <div>
        <h1>Hello, <?= htmlspecialchars($firstName) ?></h1>
        <p><?= htmlspecialchars("{$student['department']}, {$student['level']}. Current semester: $currentSemester") ?></p>
      </div>
      <a class="button" href="scholarships.php">View scholarships</a>
    </div>

    <section class="card">
      <div class="card-heading">
        <div>
          <h2><?= htmlspecialchars($application['scholarship']) ?></h2>
          <p>Application <?= $application['id'] ?>, sent on <?= $application['date'] ?></p>
        </div>
        <span class="badge"><?= htmlspecialchars($application['status']) ?></span>
      </div>

      <ol class="steps">
        <?php foreach ($steps as $i => $step): ?>
          <li class="step step-<?= $step['state'] ?>" <?= $step['state'] === 'current' ? 'aria-current="step"' : '' ?>>
            <span class="step-circle">
              <?php if ($step['state'] === 'done'): ?>
                <svg width="16" height="16" viewBox="0 0 16 16" role="img" aria-label="Done"><path d="M3.5 8.5l3 3 6-6.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
              <?php else: ?>
                <?= $i + 1 ?>
              <?php endif; ?>
            </span>
            <strong><?= htmlspecialchars($step['name']) ?></strong>
            <span class="step-note"><?= htmlspecialchars($step['note']) ?></span>
          </li>
        <?php endforeach; ?>
      </ol>
    </section>

    <div class="columns">
      <section class="card">
        <h2>Latest academic record</h2>
        <p>From the Registrar’s upload <?= $uploadId ?></p>
        <dl class="details">
          <?php foreach ($record as $label => $value): ?>
            <div>
              <dt><?= htmlspecialchars($label) ?></dt>
              <dd><?= htmlspecialchars($value) ?></dd>
            </div>
          <?php endforeach; ?>
        </dl>
      </section>

      <section class="card">
        <h2>Scholarships you qualify for</h2>
        <p>Checked against your latest record. You can hold one award in a semester.</p>
        <ul class="scholarship-list">
          <?php foreach ($scholarships as $s): ?>
            <li>
              <div>
                <strong><?= htmlspecialchars($s['name']) ?></strong>
                <span><?= htmlspecialchars($s['category']) ?></span>
              </div>
              <strong><?= $s['waiver'] ?>% waiver</strong>
            </li>
          <?php endforeach; ?>
        </ul>
      </section>
    </div>
<?php require __DIR__ . '/../../app/includes/footer.php'; ?>
