<?php
declare(strict_types=1);

$programs = [
    'computer-science' => 'Computer science',
    'business' => 'Business',
    'design' => 'Design',
    'engineering' => 'Engineering',
    'other' => 'Other',
];

$studyModes = [
    'on-campus' => 'On campus',
    'online' => 'Online',
    'hybrid' => 'Hybrid',
];

$educationLevels = [
    'secondary' => 'Secondary school',
    'undergraduate' => 'Undergraduate',
    'graduate' => 'Graduate',
    'other' => 'Other',
];

$values = [
    'full_name' => '',
    'email' => '',
    'phone' => '',
    'program' => '',
    'study_mode' => '',
    'education_level' => '',
    'statement' => '',
];
$errors = [];
$submitted = false;

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function postedString(string $key): string
{
    $value = $_POST[$key] ?? '';

    return is_string($value) ? trim($value) : '';
}

function utf8Length(string $value): ?int
{
    $length = preg_match_all('/./us', $value);

    return $length === false ? null : $length;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $key => $_) {
        $values[$key] = postedString($key);
    }

    $fullNameLength = utf8Length($values['full_name']);
    if ($values['full_name'] === '' || $fullNameLength === null || $fullNameLength > 100) {
        $errors['full_name'] = 'Enter your name (up to 100 characters).';
    }

    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL) || strlen($values['email']) > 254) {
        $errors['email'] = 'Enter a valid email address.';
    }

    if ($values['phone'] !== '' && !preg_match('/^[+0-9().\-\s]{7,30}$/', $values['phone'])) {
        $errors['phone'] = 'Enter a valid phone number or leave this field blank.';
    }

    if (!array_key_exists($values['program'], $programs)) {
        $errors['program'] = 'Choose a program from the list.';
    }

    if (!array_key_exists($values['study_mode'], $studyModes)) {
        $errors['study_mode'] = 'Choose a study mode from the list.';
    }

    if (!array_key_exists($values['education_level'], $educationLevels)) {
        $errors['education_level'] = 'Choose your current education level.';
    }

    $statementLength = utf8Length($values['statement']);
    if ($statementLength === null || $statementLength < 20 || $statementLength > 800) {
        $errors['statement'] = 'Write between 20 and 800 characters about your goals.';
    }

    if (!isset($_POST['privacy_acknowledged']) || $_POST['privacy_acknowledged'] !== 'yes') {
        $errors['privacy_acknowledged'] = 'Please confirm before submitting.';
    }

    $submitted = $errors === [];

    if (!$submitted) {
        http_response_code(422);
    }
}

$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$fieldValue = static fn (string $key): string => escape($values[$key]);
$fieldError = static fn (string $key): string => isset($errors[$key]) ? escape($errors[$key]) : '';
$selected = static fn (string $key, string $option): string => $values[$key] === $option ? ' selected' : '';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Complete a student application and review a formatted copy before you finish.">
    <title>Student application</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;500;600;700&family=Oswald:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" defer></script>
    <script src="app.js" defer></script>
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a class="wordmark" href="./" aria-label="Student application home">Student application</a>
            <span class="header-note">Application demo / New applicant</span>
        </div>
    </header>

    <main>
        <section class="hero container" aria-labelledby="page-title">
            <div class="hero-copy">
                <p class="hero-kicker">Your next chapter</p>
                <h1 id="page-title">Make your next move count</h1>
                <p class="lead">Tell us where you want your learning to go, then review your application.</p>
                <?php if (!$submitted): ?>
                    <a class="button button-primary" href="#application-form">Start your application</a>
                <?php endif; ?>
            </div>
            <aside class="hero-aside" aria-label="Application information">
                <span class="aside-rule" aria-hidden="true"></span>
                <p class="aside-title">A clear place to begin.</p>
                <p>This demonstration creates a preview only; it does not forward or store your details.</p>
            </aside>
        </section>

        <?php if ($submitted): ?>
            <section class="confirmation container" aria-labelledby="confirmation-title" aria-live="polite">
                <div class="confirmation-heading">
                    <p class="section-label">Application preview</p>
                    <h2 id="confirmation-title">Your details, in one place</h2>
                    <p class="confirmation-intro">Review the information below. It is not sent to an admissions office or saved.</p>
                </div>
                <dl class="application-record">
                    <div class="record-row">
                        <dt>Applicant</dt>
                        <dd><?= $fieldValue('full_name') ?></dd>
                    </div>
                    <div class="record-row">
                        <dt>Email address</dt>
                        <dd><?= $fieldValue('email') ?></dd>
                    </div>
                    <?php if ($values['phone'] !== ''): ?>
                        <div class="record-row">
                            <dt>Phone</dt>
                            <dd><?= $fieldValue('phone') ?></dd>
                        </div>
                    <?php endif; ?>
                    <div class="record-row">
                        <dt>Program</dt>
                        <dd><?= escape($programs[$values['program']]) ?></dd>
                    </div>
                    <div class="record-row">
                        <dt>Study mode</dt>
                        <dd><?= escape($studyModes[$values['study_mode']]) ?></dd>
                    </div>
                    <div class="record-row">
                        <dt>Current education</dt>
                        <dd><?= escape($educationLevels[$values['education_level']]) ?></dd>
                    </div>
                    <div class="record-row record-row-statement">
                        <dt>What you hope to learn</dt>
                        <dd><?= nl2br($fieldValue('statement')) ?></dd>
                    </div>
                </dl>
                <div class="confirmation-actions">
                    <button class="button button-primary" type="button" id="print-application">Print application</button>
                    <a class="text-link" href="./">Start a new application</a>
                </div>
            </section>
        <?php else: ?>
            <section class="application-section" id="application-form" aria-labelledby="form-title">
                <div class="container application-layout">
                    <div class="section-intro">
                        <p class="section-label">Student application</p>
                        <h2 id="form-title">A few details to get started</h2>
                        <p>An asterisk marks required fields. Your statement can be up to 800 characters.</p>
                    </div>

                    <?php if ($isPost && $errors !== []): ?>
                        <div class="error-summary" role="alert" tabindex="-1">
                            <strong>Check your application</strong>
                            <p>Please correct the highlighted fields and submit again.</p>
                        </div>
                    <?php endif; ?>

                    <form class="application-form" method="post" action="./" novalidate>
                        <fieldset class="form-group">
                            <legend>Your details</legend>
                            <div class="field-grid">
                                <div class="field">
                                    <label for="full-name">Full name <span aria-hidden="true">*</span></label>
                                    <input id="full-name" name="full_name" type="text" autocomplete="name" maxlength="100" required value="<?= $fieldValue('full_name') ?>" aria-invalid="<?= isset($errors['full_name']) ? 'true' : 'false' ?>" aria-describedby="full-name-hint full-name-error">
                                    <span class="field-hint" id="full-name-hint">Enter your name as you would like it shown.</span>
                                    <span class="field-error" id="full-name-error"><?= $fieldError('full_name') ?></span>
                                </div>
                                <div class="field">
                                    <label for="email">Email address <span aria-hidden="true">*</span></label>
                                    <input id="email" name="email" type="email" autocomplete="email" maxlength="254" required value="<?= $fieldValue('email') ?>" aria-invalid="<?= isset($errors['email']) ? 'true' : 'false' ?>" aria-describedby="email-error">
                                    <span class="field-error" id="email-error"><?= $fieldError('email') ?></span>
                                </div>
                                <div class="field">
                                    <label for="phone">Phone number <span class="optional">(optional)</span></label>
                                    <input id="phone" name="phone" type="tel" autocomplete="tel" maxlength="30" value="<?= $fieldValue('phone') ?>" aria-invalid="<?= isset($errors['phone']) ? 'true' : 'false' ?>" aria-describedby="phone-error">
                                    <span class="field-error" id="phone-error"><?= $fieldError('phone') ?></span>
                                </div>
                            </div>
                        </fieldset>

                        <fieldset class="form-group">
                            <legend>Your study plan</legend>
                            <div class="field-grid">
                                <div class="field">
                                    <label for="program">Program of interest <span aria-hidden="true">*</span></label>
                                    <select id="program" name="program" required aria-invalid="<?= isset($errors['program']) ? 'true' : 'false' ?>" aria-describedby="program-error">
                                        <option value="">Choose a program</option>
                                        <?php foreach ($programs as $value => $label): ?>
                                            <option value="<?= escape($value) ?>"<?= $selected('program', $value) ?>><?= escape($label) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <span class="field-error" id="program-error"><?= $fieldError('program') ?></span>
                                </div>
                                <div class="field">
                                    <label for="study-mode">Preferred study mode <span aria-hidden="true">*</span></label>
                                    <select id="study-mode" name="study_mode" required aria-invalid="<?= isset($errors['study_mode']) ? 'true' : 'false' ?>" aria-describedby="study-mode-error">
                                        <option value="">Choose a study mode</option>
                                        <?php foreach ($studyModes as $value => $label): ?>
                                            <option value="<?= escape($value) ?>"<?= $selected('study_mode', $value) ?>><?= escape($label) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <span class="field-error" id="study-mode-error"><?= $fieldError('study_mode') ?></span>
                                </div>
                                <div class="field field-wide">
                                    <label for="education-level">Current education level <span aria-hidden="true">*</span></label>
                                    <select id="education-level" name="education_level" required aria-invalid="<?= isset($errors['education_level']) ? 'true' : 'false' ?>" aria-describedby="education-level-error">
                                        <option value="">Choose your current level</option>
                                        <?php foreach ($educationLevels as $value => $label): ?>
                                            <option value="<?= escape($value) ?>"<?= $selected('education_level', $value) ?>><?= escape($label) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <span class="field-error" id="education-level-error"><?= $fieldError('education_level') ?></span>
                                </div>
                            </div>
                        </fieldset>

                        <fieldset class="form-group">
                            <legend>Your goals</legend>
                            <div class="field">
                                <label for="statement">What would you like to learn? <span aria-hidden="true">*</span></label>
                                <textarea id="statement" name="statement" rows="5" minlength="20" maxlength="800" required aria-invalid="<?= isset($errors['statement']) ? 'true' : 'false' ?>" aria-describedby="statement-hint statement-count statement-error"><?= $fieldValue('statement') ?></textarea>
                                <div class="textarea-meta">
                                    <span class="field-hint" id="statement-hint">Share a little about your interests and goals.</span>
                                    <span class="field-hint" id="statement-count" aria-live="polite"><?= strlen($values['statement']) ?> / 800</span>
                                </div>
                                <span class="field-error" id="statement-error"><?= $fieldError('statement') ?></span>
                            </div>
                        </fieldset>

                        <div class="privacy-check">
                            <input id="privacy-acknowledged" name="privacy_acknowledged" type="checkbox" value="yes" required <?= isset($_POST['privacy_acknowledged']) && $_POST['privacy_acknowledged'] === 'yes' ? 'checked' : '' ?> aria-invalid="<?= isset($errors['privacy_acknowledged']) ? 'true' : 'false' ?>" aria-describedby="privacy-error">
                            <label for="privacy-acknowledged">I understand this demo does not forward my application or store my answers.</label>
                        </div>
                        <span class="field-error privacy-error" id="privacy-error"><?= $fieldError('privacy_acknowledged') ?></span>

                        <div class="form-footer">
                            <p>Check your details before creating a preview you can print.</p>
                            <button class="button button-primary" type="submit">Review my application</button>
                        </div>
                    </form>
                </div>
            </section>
        <?php endif; ?>
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <span>Student application</span>
            <span>Registration form demonstration</span>
        </div>
    </footer>
</body>
</html>
