<?php
declare(strict_types=1);

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function characterCount(string $value): int
{
    preg_match_all('/./us', $value, $characters);
    return count($characters[0] ?? []);
}

$programs = [
    'web-development' => 'Web Development',
    'data-analytics' => 'Data Analytics',
    'ui-ux-design' => 'UI/UX Design',
    'cybersecurity' => 'Cybersecurity',
];

$educationLevels = [
    'high-school' => 'High school',
    'undergraduate' => 'Undergraduate',
    'graduate' => 'Graduate',
    'other' => 'Other',
];

$fields = ['full_name', 'email', 'phone', 'date_of_birth', 'program', 'education', 'city', 'motivation'];
$data = array_fill_keys($fields, '');
$errors = [];
$submitted = $_SERVER['REQUEST_METHOD'] === 'POST';

if ($submitted) {
    foreach ($fields as $field) {
        $value = $_POST[$field] ?? '';
        $data[$field] = is_string($value) ? trim($value) : '';
    }

    if (characterCount($data['full_name']) < 2 || characterCount($data['full_name']) > 80) {
        $errors[] = 'Enter your name using 2 to 80 characters.';
    }
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) || strlen($data['email']) > 254) {
        $errors[] = 'Enter a valid email address.';
    }
    $phoneDigits = preg_replace('/\D/', '', $data['phone']);
    if (!preg_match('/^[0-9+().\-\s]{7,24}$/', $data['phone']) || strlen($phoneDigits) < 7) {
        $errors[] = 'Enter a valid phone number with at least 7 digits.';
    }

    $birthDate = DateTimeImmutable::createFromFormat('!Y-m-d', $data['date_of_birth']);
    $dateErrors = DateTimeImmutable::getLastErrors();
    if (
        !$birthDate
        || $birthDate->format('Y-m-d') !== $data['date_of_birth']
        || ($dateErrors !== false && ($dateErrors['warning_count'] > 0 || $dateErrors['error_count'] > 0))
        || $birthDate > new DateTimeImmutable('today')
    ) {
        $errors[] = 'Enter a valid date of birth that is not in the future.';
    }
    if (!array_key_exists($data['program'], $programs)) {
        $errors[] = 'Choose a program.';
    }
    if (!array_key_exists($data['education'], $educationLevels)) {
        $errors[] = 'Choose your education level.';
    }
    if (characterCount($data['city']) < 2 || characterCount($data['city']) > 80) {
        $errors[] = 'Enter your city using 2 to 80 characters.';
    }
    $motivationLength = characterCount($data['motivation']);
    if ($motivationLength < 20 || $motivationLength > 500) {
        $errors[] = 'Tell us about your goals using 20 to 500 characters.';
    }
    if (($_POST['consent'] ?? '') !== 'yes') {
        $errors[] = 'Please confirm that your information is accurate.';
    }
}

$success = $submitted && !$errors;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f7f5fa">
    <title><?= $success ? 'Application received' : 'Program application' ?> | Northstar</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" defer></script>
    <script src="script.js" defer></script>
</head>
<body>
    <header class="site-header">
        <a class="brand" href="index.php" aria-label="Northstar home">
            <span class="brand-mark" aria-hidden="true">N</span>
            <span>northstar<span class="brand-dot">.</span></span>
        </a>
        <span class="header-note"><span class="status-dot"></span> Applications open for 2026</span>
    </header>

    <main>
        <?php if ($success): ?>
            <section class="success-layout" aria-labelledby="success-title">
                <div class="success-intro">
                    <span class="eyebrow"><span class="success-check" aria-hidden="true">✓</span> APPLICATION RECEIVED</span>
                    <h1 id="success-title">You’re on<br>your way.</h1>
                    <p class="lead">Thanks for taking the first step, <?= escape($data['full_name']) ?>. Here’s a copy of the information you submitted.</p>
                    <a class="text-link" href="index.php">← Back to Northstar</a>
                </div>
                <article class="receipt-card">
                    <div class="receipt-heading">
                        <div>
                            <span class="card-kicker">YOUR APPLICATION</span>
                            <h2>Applicant details</h2>
                        </div>
                        <span class="receipt-icon" aria-hidden="true">✦</span>
                    </div>
                    <dl class="details-grid">
                        <div class="detail-item">
                            <dt>Full name</dt>
                            <dd><?= escape($data['full_name']) ?></dd>
                        </div>
                        <div class="detail-item">
                            <dt>Email address</dt>
                            <dd><?= escape($data['email']) ?></dd>
                        </div>
                        <div class="detail-item">
                            <dt>Phone number</dt>
                            <dd><?= escape($data['phone']) ?></dd>
                        </div>
                        <div class="detail-item">
                            <dt>Date of birth</dt>
                            <dd><?= escape($birthDate->format('F j, Y')) ?></dd>
                        </div>
                        <div class="detail-item">
                            <dt>Program of interest</dt>
                            <dd><?= escape($programs[$data['program']]) ?></dd>
                        </div>
                        <div class="detail-item">
                            <dt>Education</dt>
                            <dd><?= escape($educationLevels[$data['education']]) ?></dd>
                        </div>
                        <div class="detail-item">
                            <dt>City</dt>
                            <dd><?= escape($data['city']) ?></dd>
                        </div>
                        <div class="detail-item detail-wide">
                            <dt>Your goals</dt>
                            <dd class="motivation-copy"><?= nl2br(escape($data['motivation'])) ?></dd>
                        </div>
                    </dl>
                    <p class="privacy-note"><span aria-hidden="true">ⓘ</span> This is a preview of your submission. This demo does not save application data.</p>
                </article>
            </section>
        <?php else: ?>
            <section class="form-layout" aria-labelledby="page-title">
                <div class="intro-panel">
                    <span class="eyebrow"><span class="eyebrow-line"></span> YOUR NEXT CHAPTER STARTS HERE</span>
                    <h1 id="page-title">Make room<br>for <span>what’s next.</span></h1>
                    <p class="lead">Big ambitions need a starting point. Tell us a little about yourself and the future you’re building.</p>
                    <div class="intro-note">
                        <span class="note-icon" aria-hidden="true">✳</span>
                        <p><strong>One application.</strong><br>Find the program that fits your next move.</p>
                    </div>
                    <div class="decorative-orbit" aria-hidden="true"><span></span><i></i></div>
                </div>

                <div class="form-card">
                    <div class="form-heading">
                        <div>
                            <span class="card-kicker">NORTHSTAR PROGRAMS</span>
                            <h2>Let’s get to know you.</h2>
                        </div>
                        <span class="step-badge">01 <span>/ 01</span></span>
                    </div>
                    <p class="form-subtitle">All fields are required unless noted.</p>

                    <?php if ($errors): ?>
                        <div class="error-summary" role="alert" aria-labelledby="error-title">
                            <strong id="error-title">A few details need your attention:</strong>
                            <ul>
                                <?php foreach ($errors as $error): ?>
                                    <li><?= escape($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form id="application-form" method="post" action="index.php">
                        <div class="field-grid">
                            <div class="field">
                                <label for="full_name">Full name <span>*</span></label>
                                <input id="full_name" name="full_name" type="text" autocomplete="name" placeholder="e.g. Alex Morgan" minlength="2" maxlength="80" value="<?= escape($data['full_name']) ?>" required>
                            </div>
                            <div class="field">
                                <label for="email">Email address <span>*</span></label>
                                <input id="email" name="email" type="email" autocomplete="email" placeholder="you@example.com" maxlength="254" value="<?= escape($data['email']) ?>" required>
                            </div>
                            <div class="field">
                                <label for="phone">Phone number <span>*</span></label>
                                <input id="phone" name="phone" type="tel" autocomplete="tel" placeholder="+1 (555) 000-0000" maxlength="24" value="<?= escape($data['phone']) ?>" required>
                            </div>
                            <div class="field">
                                <label for="date_of_birth">Date of birth <span>*</span></label>
                                <input id="date_of_birth" name="date_of_birth" type="date" autocomplete="bday" max="<?= date('Y-m-d') ?>" value="<?= escape($data['date_of_birth']) ?>" required>
                            </div>
                            <div class="field">
                                <label for="program">Program of interest <span>*</span></label>
                                <select id="program" name="program" required>
                                    <option value="" disabled <?= $data['program'] === '' ? 'selected' : '' ?>>Choose a program</option>
                                    <?php foreach ($programs as $value => $label): ?>
                                        <option value="<?= escape($value) ?>" <?= $data['program'] === $value ? 'selected' : '' ?>><?= escape($label) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="field">
                                <label for="education">Education level <span>*</span></label>
                                <select id="education" name="education" required>
                                    <option value="" disabled <?= $data['education'] === '' ? 'selected' : '' ?>>Choose your level</option>
                                    <?php foreach ($educationLevels as $value => $label): ?>
                                        <option value="<?= escape($value) ?>" <?= $data['education'] === $value ? 'selected' : '' ?>><?= escape($label) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="field field-full">
                                <label for="city">City <span>*</span></label>
                                <input id="city" name="city" type="text" autocomplete="address-level2" placeholder="Where are you based?" minlength="2" maxlength="80" value="<?= escape($data['city']) ?>" required>
                            </div>
                            <div class="field field-full">
                                <div class="label-row">
                                    <label for="motivation">What are you hoping to achieve? <span>*</span></label>
                                    <span class="character-count" aria-live="polite"><span id="character-count">0</span>/500</span>
                                </div>
                                <textarea id="motivation" name="motivation" rows="4" minlength="20" maxlength="500" placeholder="Tell us what inspires you and where you’d like to go next..." required><?= escape($data['motivation']) ?></textarea>
                                <span class="field-hint">A few sentences is perfect (20–500 characters).</span>
                            </div>
                        </div>

                        <label class="consent" for="consent">
                            <input id="consent" name="consent" type="checkbox" value="yes" <?= $submitted && ($_POST['consent'] ?? '') === 'yes' ? 'checked' : '' ?> required>
                            <span class="custom-checkbox" aria-hidden="true"></span>
                            <span>I confirm that the information above is accurate.</span>
                        </label>

                        <button class="submit-button" type="submit">
                            <span>Submit application</span>
                            <span class="button-arrow" aria-hidden="true">↗</span>
                        </button>
                        <p class="form-footnote"><span aria-hidden="true">⌑</span> Your details are only shown in your confirmation preview.</p>
                    </form>
                </div>
            </section>
        <?php endif; ?>
    </main>
    <footer class="site-footer">
        <span>© <?= date('Y') ?> Northstar Programs</span>
        <span>Small steps. Big horizons.</span>
    </footer>
</body>
</html>
