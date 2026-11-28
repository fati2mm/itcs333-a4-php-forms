<?php
declare(strict_types=1);

/*
ITCS333 A4 starter — contact form.
Requirements (see README rubric):
- GET: render the form
- POST: validate name (required, 2-60 chars), email (valid), message (required, 10-1000 chars)
- invalid POST: re-render with inline errors + repopulated fields (200)
- valid POST: redirect (302/303) to a success page (PRG)
- escape all output with htmlspecialchars
*/

require_once __DIR__ . '/../src/validate.php';

if (!function_exists('e')) {
    function e(string $s): string
    {
        return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

function fallback_validate_contact(array $input): array
{
    $values = [
        'name' => is_string($input['name'] ?? null) ? trim($input['name']) : '',
        'email' => is_string($input['email'] ?? null) ? trim($input['email']) : '',
        'message' => is_string($input['message'] ?? null)
            ? trim(str_replace(["\r\n", "\r"], "\n", $input['message']))
            : '',
    ];

    $errors = [];

    $nameLen = mb_strlen($values['name'], 'UTF-8');
    if ($values['name'] === '') {
        $errors['name'] = 'Name is required.';
    } elseif ($nameLen < 2 || $nameLen > 60) {
        $errors['name'] = 'Name must be between 2 and 60 characters.';
    }

    if ($values['email'] === '') {
        $errors['email'] = 'Email is required.';
    } elseif (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    $msgLen = mb_strlen($values['message'], 'UTF-8');
    if ($values['message'] === '') {
        $errors['message'] = 'Message is required.';
    } elseif ($msgLen < 10 || $msgLen > 1000) {
        $errors['message'] = 'Message must be between 10 and 1000 characters.';
    }

    return ['values' => $values, 'errors' => $errors];
}

$values = ['name' => '', 'email' => '', 'message' => ''];
$errors = [];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $result = null;

    if (function_exists('validate_contact')) {
        $result = validate_contact($_POST);
    }

    // If validate_contact is missing or returns an unexpected shape, use the fallback
    if (!is_array($result) || !isset($result['errors']) || !is_array($result['errors'])) {
        $result = fallback_validate_contact($_POST);
    }

    $errors = $result['errors'];
    $values = array_merge($values, is_array($result['values'] ?? null) ? $result['values'] : []);

    if ($errors === []) {
        header('Location: success.php', true, 303);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Contact Us</title>
</head>
<body>
  <h1>Contact Us</h1>
  <form method="post" action="index.php" novalidate>
    <label>Name
      <input type="text" name="name" value="<?= e((string) $values['name']) ?>">
    </label>
    <?php if (isset($errors['name'])): ?>
      <span class="error"><?= e((string) $errors['name']) ?></span>
    <?php endif; ?>
    <br>

    <label>Email
      <input type="email" name="email" value="<?= e((string) $values['email']) ?>">
    </label>
    <?php if (isset($errors['email'])): ?>
      <span class="error"><?= e((string) $errors['email']) ?></span>
    <?php endif; ?>
    <br>

    <label>Message
      <textarea name="message"><?= e((string) $values['message']) ?></textarea>
    </label>
    <?php if (isset($errors['message'])): ?>
      <span class="error"><?= e((string) $errors['message']) ?></span>
    <?php endif; ?>
    <br>

    <button type="submit">Send</button>
  </form>
</body>
</html>