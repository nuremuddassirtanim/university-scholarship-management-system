<?php
// Login page: "1.1Log in - Student" and "1.2 Log in - Employee" in Figma.

$userType = 'STUDENT';
$loginId = '';
$loginIdError = '';
$passwordError = '';
$formError = '';

function checkPassword($password)
{
    $strong = '/^(?=.*[A-Z])(?=.*[a-z])(?=.*[0-9])(?=.*[^A-Za-z0-9\s]).{8,}$/';

    if ($password === '') return 'Enter your password.';
    return preg_match($strong, $password) ? '' : 'Use 8 or more characters with an uppercase letter, a lowercase letter, a number and a special character.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userType = ($_POST['user_type'] ?? '') === 'EMPLOYEE' ? 'EMPLOYEE' : 'STUDENT';
    $loginId = trim($_POST['login_id'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($loginId === '') {
        $loginIdError = $userType === 'STUDENT' ? 'Enter your AIUB student ID.' : 'Enter your username.';
    } elseif ($userType === 'STUDENT' && !preg_match('/^\d{2}-\d{5}-\d$/', $loginId)) {
        $loginIdError = 'Student ID must look like 22-12345-1.';
    } elseif ($userType === 'EMPLOYEE' && !preg_match('/^[a-z0-9._-]+@aiub\.edu$/i', $loginId)) {
        $loginIdError = 'Username must look like farhana@aiub.edu.';
    }

    $passwordError = checkPassword($password);

    if ($loginIdError === '' && $passwordError === '') {
        // TODO: check the login in Oracle. Students are in the STUDENT table.
        // For employees, EMPLOYEE_ROLE decides which panel opens.
        $formError = 'Login is not connected to the database yet.';
    }
}

$isStudent = $userType === 'STUDENT';
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Log in | University Scholarship Management System</title>
  <link rel="stylesheet" href="css/style.css">
</head>

<body>
  <div class="login-page">
    <section class="hero">
      <header class="brand">
        <img src="images/logo.svg" alt="" width="56" height="56">
        <p>University Scholarship Management System</p>
      </header>
      <p class="headline">Your hard work<br>deserves<br><span>a scholarship</span></p>
      <p class="tagline">Apply, review and track AIUB<br>scholarships in one place.</p>
    </section>

    <main class="login-panel">
      <form class="login-form" id="login-form" method="post" action="index.php" novalidate>
        <h1>Log in</h1>

        <fieldset class="switch">
          <legend class="visually-hidden">I am a</legend>
          <input type="radio" id="type-student" name="user_type" value="STUDENT" <?= $isStudent ? 'checked' : '' ?>>
          <label for="type-student">Student</label>
          <input type="radio" id="type-employee" name="user_type" value="EMPLOYEE" <?= $isStudent ? '' : 'checked' ?>>
          <label for="type-employee">Employee</label>
        </fieldset>

        <div class="field">
          <label for="login_id" id="login-id-label"><?= $isStudent ? 'AIUB student ID' : 'Username' ?></label>
          <input type="text" id="login_id" name="login_id" value="<?= htmlspecialchars($loginId) ?>"
            placeholder="<?= $isStudent ? '22-12345-1' : 'farhana@aiub.edu' ?>" autocomplete="username"
            autocapitalize="none" spellcheck="false" aria-describedby="login-id-error">
          <p class="error" id="login-id-error" role="alert"><?= htmlspecialchars($loginIdError) ?></p>
        </div>

        <div class="field">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" autocomplete="current-password"
            aria-describedby="password-error">
          <p class="error" id="password-error" role="alert"><?= htmlspecialchars($passwordError) ?></p>
        </div>

        <button type="submit">Log in</button>
        <p class="error" id="form-error" role="alert"><?= htmlspecialchars($formError) ?></p>
      </form>
    </main>
  </div>

  <script src="js/login.js"></script>
</body>

</html>