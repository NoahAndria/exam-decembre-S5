<?php $escape = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="referrer" content="no-referrer">
  <title>Tasky Brousse — Reset password email</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <main class="inbox">
    <div class="subject-row">
      <h1 class="subject">Reset password instructions. Expires at <?= $escape($expiration) ?></h1>
      <span class="label">Boîte de réception ×</span>
    </div>

    <article class="message" aria-label="Simulated password reset email">
      <div class="avatar" aria-hidden="true">●</div>
      <div>
        <div class="sender">Tasky Brousse <span class="address">&lt;no-reply@taskybrousse.example&gt;</span></div>
        <div class="recipient">À moi</div>

        <div class="email-background">
          <p class="view-note">If you can’t see this email - <span>View it in your browser.</span></p>
          <div class="email-card">
            <header class="email-top">
              <div class="brand"><span class="brand-box">Tasky</span> Brousse</div>
              <!-- <span class="top-pill">Back to Tasky Brousse</span> -->
            </header>

            <h2>Password Reset Instructions</h2>
            <p>Click the link below to reset the password for your Tasky Brousse account:</p>
            <a class="reset-link" href="<?= $escape($url) ?>">Change My Password</a>
            <p>The link will expire at <?= $escape($expiration) ?>. If you didn’t request a password reset, you can ignore this message.</p>
            <p class="signoff">See you on the road,<br>Tasky Brousse</p>
          </div>
        </div>
      </div>
    </article>
  </main>
</body>
</html>
