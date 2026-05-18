<?php
// ----- Backend: handle form submission -----
$errors  = [];
$success = false;
$old     = ['name' => '', 'email' => '', 'subject' => '', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect & sanitize
    $name    = trim(filter_input(INPUT_POST, 'name',    FILTER_SANITIZE_SPECIAL_CHARS) ?? '');
    $email   = trim(filter_input(INPUT_POST, 'email',   FILTER_SANITIZE_EMAIL) ?? '');
    $subject = trim(filter_input(INPUT_POST, 'subject', FILTER_SANITIZE_SPECIAL_CHARS) ?? '');
    $message = trim(filter_input(INPUT_POST, 'message', FILTER_SANITIZE_SPECIAL_CHARS) ?? '');
    $honeypot = trim($_POST['website'] ?? ''); // anti-bot

    $old = compact('name', 'email', 'subject', 'message');

    // Validate
    if ($honeypot !== '')                                $errors[] = 'Spam detected.';
    if ($name === '' || strlen($name) > 100)             $errors[] = 'Please enter your name (max 100 chars).';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))      $errors[] = 'Please enter a valid email address.';
    if ($subject === '' || strlen($subject) > 150)       $errors[] = 'Please enter a subject (max 150 chars).';
    if (strlen($message) < 10 || strlen($message) > 2000)$errors[] = 'Message must be between 10 and 2000 characters.';

    if (empty($errors)) {
        // Simulate dispatch: append to local log file.
        $logDir = __DIR__ . '/storage';
        if (!is_dir($logDir)) { @mkdir($logDir, 0775, true); }
        $entry = sprintf(
            "[%s] %s <%s> — %s\n%s\n--\n",
            date('Y-m-d H:i:s'),
            $name, $email, $subject, $message
        );
        @file_put_contents($logDir . '/inquiries.log', $entry, FILE_APPEND | LOCK_EX);

        // In production, send email here (mail() / PHPMailer / API).
        $success = true;
        $old = ['name' => '', 'email' => '', 'subject' => '', 'message' => ''];
    }
}

$pageTitle = 'Mwololu & Sons | Agricultural Solutions';
$pageDesc  = 'Get in touch about consulting, soil planning, or field visits.';
include __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="container two-col">
    <div>
      <span class="eyebrow">Contact</span>
      <h1>Let's talk about your Farm.</h1>
      <p class="lede">Tell me a bit about your operation and what you're trying to figure out. I usually reply within an hour.</p>

      <ul class="contact-list">
        <li><strong>Email:</strong> mwololuagrisolutions@gmail.com</li>
        <li><strong>Phone:</strong> + (254) 114203806 / + (254) 792512862</li>
        <li><strong>Service area:</strong> East Africa.</li>
      </ul>
    </div>

    <div class="form-card">
      <?php if ($success): ?>
        <div class="alert alert-success">
          <strong>Thanks!</strong> Your message was received. I'll be in touch soon.
        </div>
      <?php endif; ?>

      <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
          <strong>Please fix the following:</strong>
          <ul>
            <?php foreach ($errors as $e): ?>
              <li><?= htmlspecialchars($e) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form method="post" novalidate>
        <label>Name
          <input type="text" name="name" maxlength="100" required value="<?= htmlspecialchars($old['name']) ?>">
        </label>
        <label>Email
          <input type="email" name="email" maxlength="180" required value="<?= htmlspecialchars($old['email']) ?>">
        </label>
        <label>Subject
          <input type="text" name="subject" maxlength="150" required value="<?= htmlspecialchars($old['subject']) ?>">
        </label>
        <label>Message
          <textarea name="message" rows="6" maxlength="2000" required><?= htmlspecialchars($old['message']) ?></textarea>
        </label>
        <!-- Honeypot -->
        <input type="text" name="website" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px;" aria-hidden="true">
        <button type="submit" class="btn btn-primary">Send inquiry</button>
      </form>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
