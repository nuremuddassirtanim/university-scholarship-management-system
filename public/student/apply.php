<?php
// Apply for a scholarship: screen "2.3 Apply" in Figma.
date_default_timezone_set('Asia/Dhaka');

// TODO: sample data from the design. Replace it with Oracle queries after login works.
$student = [
    'id'         => '22-47101-1',
    'name'       => 'Ayesha Siddiqua',
    'department' => 'Computer Science',
    'gender'     => 'Female',
];
$currentSemester = 'Fall 2026-2027';

$record = [
    'semester'     => 'Summer 2025-2026',
    'cgpa'         => 3.88,
    'credits'      => 15,
    'attendance'   => 94,
    'bad_grade'    => 'N', // Y if there is any F, I, W, UW or retake
    'disciplinary' => 'N',
];

// The key is the scholarship ID
$scholarships = [
    501 => ['name' => 'Academic Scholarship for Regular Students',      'category' => 'Academic',         'min_cgpa' => 3.75, 'min_credits' => 14, 'gender' => 'Any',    'waiver' => 50],
    502 => ['name' => 'Dr. Anwarul Abedin Scholarship',                 'category' => 'Academic',         'min_cgpa' => 3.80, 'min_credits' => 12, 'gender' => 'Female', 'waiver' => 100],
    503 => ['name' => 'General Need Based Waiver',                      'category' => 'Financial aid',    'min_cgpa' => 3.50, 'min_credits' => 14, 'gender' => 'Any',    'waiver' => 25],
    504 => ['name' => 'Sibling Waiver',                                 'category' => 'Financial aid',    'min_cgpa' => 2.00, 'min_credits' => 12, 'gender' => 'Any',    'waiver' => 20],
    505 => ['name' => 'Extra-Curricular Scholarship (Sports and Club)', 'category' => 'Extra-curricular', 'min_cgpa' => 3.00, 'min_credits' => 12, 'gender' => 'Any',    'waiver' => 30],
];

// The ID comes from the link, for example apply.php?id=502
$id = (int) ($_GET['id'] ?? 0);
if (!isset($scholarships[$id])) {
    header('Location: scholarships.php');
    exit;
}
$scholarship = $scholarships[$id];

// Compare the record with each rule. 'ok' is true when the student meets it.
$rules = [
    [
        'name'     => 'CGPA',
        'required' => number_format($scholarship['min_cgpa'], 2) . ' or more',
        'yours'    => number_format($record['cgpa'], 2),
        'ok'       => $record['cgpa'] >= $scholarship['min_cgpa'],
    ],
    [
        'name'     => 'Credits',
        'required' => $scholarship['min_credits'] . ' or more',
        'yours'    => $record['credits'],
        'ok'       => $record['credits'] >= $scholarship['min_credits'],
    ],
    [
        'name'     => 'Gender',
        'required' => $scholarship['gender'],
        'yours'    => $student['gender'],
        'ok'       => $scholarship['gender'] === 'Any' || $scholarship['gender'] === $student['gender'],
    ],
    [
        'name'     => 'Attendance',
        'required' => 'Above 80%',
        'yours'    => $record['attendance'] . '%',
        'ok'       => $record['attendance'] > 80,
    ],
    [
        'name'     => 'F, I, W, UW or retake',
        'required' => 'None',
        'yours'    => $record['bad_grade'] === 'N' ? 'None' : 'Yes',
        'ok'       => $record['bad_grade'] === 'N',
    ],
    [
        'name'     => 'Disciplinary action',
        'required' => 'None',
        'yours'    => $record['disciplinary'] === 'N' ? 'None' : 'Yes',
        'ok'       => $record['disciplinary'] === 'N',
    ],
];

// One failed rule is enough to stop the application
$eligible = !in_array(false, array_column($rules, 'ok'), true);

$confirmed = isset($_POST['confirm']);
$confirmError = '';
$formError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$eligible) {
        $formError = 'You do not meet every rule of this scholarship.';
    } elseif (!$confirmed) {
        $confirmError = 'Confirm that your details are correct.';
    } else {
        // TODO: INSERT INTO APPLICATION after Oracle is connected.
        $formError = 'Your application was not saved. The database is not connected yet.';
    }
}

$details = [
    'Student'       => $student['name'],
    'AIUB ID'       => $student['id'],
    'Department'    => $student['department'],
    'Semester'      => $currentSemester,
    'Apply date'    => date('j M Y'),
    'CGPA at apply' => number_format($record['cgpa'], 2),
];

$steps = [
    ['name' => 'Submitted',       'note' => 'You can follow it in My applications', 'state' => 'current'],
    ['name' => 'Committee',       'note' => 'Recommends or does not recommend',     'state' => 'next'],
    ['name' => 'Department head', 'note' => 'A rejection ends the application',     'state' => 'next'],
    ['name' => 'Registrar',       'note' => 'Makes the final decision',             'state' => 'next'],
    ['name' => 'Award',           'note' => 'One award, for this semester',         'state' => 'next'],
];

$pageTitle = 'Apply';
$currentPage = 'scholarships.php'; // this page has no menu link, so mark Scholarships
$userName = $student['name'];
$userInfo = $student['id'];
require __DIR__ . '/../../app/includes/student-menu.php';
require __DIR__ . '/../../app/includes/header.php';
?>
<div class="page-title">
  <div>
    <h1>Apply for the <?= htmlspecialchars($scholarship['name']) ?></h1>
    <p><?= htmlspecialchars($scholarship['category']) ?>, <?= $scholarship['waiver'] ?>% tuition waiver for one semester</p>
  </div>
</div>

<div class="columns columns-form">
  <section class="card">
    <h2>Eligibility check</h2>
    <p>Your <?= htmlspecialchars($record['semester']) ?> record against this scholarship’s rules</p>
    <table class="table">
      <thead>
        <tr>
          <th scope="col">Rule</th>
          <th scope="col">Required</th>
          <th scope="col">Yours</th>
          <th scope="col">Check</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rules as $rule): ?>
        <tr>
          <th scope="row"><?= htmlspecialchars($rule['name']) ?></th>
          <td><?= htmlspecialchars($rule['required']) ?></td>
          <td><?= htmlspecialchars($rule['yours']) ?></td>
          <td>
            <?php if ($rule['ok']): ?>
            <span class="badge badge-green">Meets rule</span>
            <?php else: ?>
            <span class="badge badge-red">Not met</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </section>

  <section class="card">
    <h2>Your application</h2>
    <dl class="details">
      <?php foreach ($details as $label => $value): ?>
      <div>
        <dt><?= htmlspecialchars($label) ?></dt>
        <dd><?= htmlspecialchars($value) ?></dd>
      </div>
      <?php endforeach; ?>
    </dl>

    <form class="apply-form" method="post">
      <label class="confirm">
        <input type="checkbox" name="confirm" value="Y" aria-describedby="confirm-error" <?= $confirmed ? 'checked' : '' ?>>
        I confirm that my details are correct.
      </label>
      <p class="error" id="confirm-error"><?= htmlspecialchars($confirmError) ?></p>

      <button class="button" type="submit" <?= $eligible ? '' : 'disabled' ?>>Submit application</button>
      <p class="error" role="alert"><?= htmlspecialchars($formError) ?></p>
      <a class="button button-outline" href="scholarships.php">Cancel</a>
    </form>
  </section>
</div>

<section class="card next-steps">
  <h2>What happens after you submit</h2>
  <ol class="steps">
    <?php foreach ($steps as $i => $step): ?>
    <li class="step step-<?= $step['state'] ?>">
      <span class="step-circle"><?= $i + 1 ?></span>
      <strong><?= htmlspecialchars($step['name']) ?></strong>
      <span class="step-note"><?= htmlspecialchars($step['note']) ?></span>
    </li>
    <?php endforeach; ?>
  </ol>
</section>
<?php require __DIR__ . '/../../app/includes/footer.php'; ?>
