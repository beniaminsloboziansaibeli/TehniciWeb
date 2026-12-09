<?php
$pageTitle = 'Contact | Noir & Gold Cafe';
$pageDescription = 'Contact and reservations for Noir & Gold Cafe.';
$currentPage = 'reserve';
$footerAddress = 'Address: 123 Luxury Avenue, Chisinau, Moldova';

require_once __DIR__ . '/helpers/ajax.php';

$errors = [];
$allowedAreas = ['main-lounge', 'window', 'private-corner', 'outdoor'];
$isAjaxRequest = is_ajax_request();

$formData = [
    'name' => '',
    'phone' => '',
    'email' => '',
    'date' => '',
    'time' => '',
    'guests' => '',
    'area' => '',
    'note' => '',
];

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function normalizeInput(string $value): string
{
    return trim(str_replace(["\r", "\n", "\t"], ' ', $value));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($formData) as $key) {
        $formData[$key] = isset($_POST[$key]) ? normalizeInput((string) $_POST[$key]) : '';
    }

    if (mb_strlen($formData['name']) < 2) {
        $errors['name'] = 'Name is required and must have at least 2 characters.';
    }

    if (!preg_match('/^[+\d\s\-()]{6,24}$/', $formData['phone'])) {
        $errors['phone'] = 'Phone is required and must contain only digits, spaces, +, -, or parentheses.';
    }

    if ($formData['email'] !== '' && filter_var($formData['email'], FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'Please provide a valid email address.';
    }

    $date = DateTime::createFromFormat('Y-m-d', $formData['date']);
    $dateIsValid = $date && $date->format('Y-m-d') === $formData['date'];
    if (!$dateIsValid) {
        $errors['date'] = 'Date is required and must be in YYYY-MM-DD format.';
    } else {
        $today = new DateTime('today');
        if ($date < $today) {
            $errors['date'] = 'Date cannot be in the past.';
        }
    }

    if (!preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $formData['time'])) {
        $errors['time'] = 'Time is required and must be in HH:MM format.';
    } else {
        $opening = DateTime::createFromFormat('H:i', '07:00');
        $closing = DateTime::createFromFormat('H:i', '22:00');
        $selectedTime = DateTime::createFromFormat('H:i', $formData['time']);
        if (!$selectedTime || $selectedTime < $opening || $selectedTime > $closing) {
            $errors['time'] = 'Reservation time must be between 07:00 and 22:00.';
        }
    }

    if (!filter_var($formData['guests'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 12]])) {
        $errors['guests'] = 'Guests must be a number between 1 and 12.';
    }

    if (!in_array($formData['area'], $allowedAreas, true)) {
        $errors['area'] = 'Please select a preferred area.';
    }

    if (mb_strlen($formData['note']) > 300) {
        $errors['note'] = 'Message can contain at most 300 characters.';
    }

    if (!$errors) {
        $dataDir = __DIR__ . '/data';
        $dataFile = $dataDir . '/reservations.json';

        if (!is_dir($dataDir)) {
            mkdir($dataDir, 0775, true);
        }

        if (!file_exists($dataFile)) {
          file_put_contents($dataFile, "[]\n", LOCK_EX);
        }

        $reservation = [
            'id' => bin2hex(random_bytes(8)),
            'created_at' => gmdate(DATE_ATOM),
            'name' => $formData['name'],
            'phone' => $formData['phone'],
            'email' => $formData['email'] !== '' ? $formData['email'] : null,
            'date' => $formData['date'],
            'time' => $formData['time'],
            'guests' => (int) $formData['guests'],
            'area' => $formData['area'],
            'note' => $formData['note'] !== '' ? $formData['note'] : null,
            'user_agent' => isset($_SERVER['HTTP_USER_AGENT']) ? substr((string) $_SERVER['HTTP_USER_AGENT'], 0, 255) : null,
            'ip' => isset($_SERVER['REMOTE_ADDR']) ? (string) $_SERVER['REMOTE_ADDR'] : null,
        ];

        $fileHandle = fopen($dataFile, 'c+');
        if ($fileHandle === false) {
          $errors['form'] = 'Could not open reservations storage. Please try again.';
        } else {
          try {
            if (!flock($fileHandle, LOCK_EX)) {
              $errors['form'] = 'Could not lock reservations storage. Please try again.';
            } else {
              rewind($fileHandle);
              $raw = stream_get_contents($fileHandle);
              $raw = is_string($raw) ? trim($raw) : '';

              if ($raw === '') {
                $reservations = [];
              } else {
                $decoded = json_decode($raw, true);
                if (!is_array($decoded)) {
                  $reservations = [];
                } elseif (array_is_list($decoded)) {
                  $reservations = $decoded;
                } else {
                  // If file contains a single object, normalize it as an array of one record.
                  $reservations = [$decoded];
                }
              }

              $reservations[] = $reservation;
              $encoded = json_encode($reservations, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

              if ($encoded === false) {
                $errors['form'] = 'Could not encode reservation data. Please try again.';
              } else {
                rewind($fileHandle);
                if (!ftruncate($fileHandle, 0) || fwrite($fileHandle, $encoded . PHP_EOL) === false) {
                  $errors['form'] = 'Could not save reservation. Please try again.';
                }
              }
            }
          } finally {
            flock($fileHandle, LOCK_UN);
            fclose($fileHandle);
          }
        }

        if (!isset($errors['form'])) {
          if ($isAjaxRequest) {
            json_response([
              'success' => true,
              'message' => 'Reservation submitted successfully. We will contact you soon.',
              'reloadRegion' => false,
            ]);
          }

          header('Location: reserve.php?success=1', true, 303);
          exit;
        }
    }

    if ($isAjaxRequest && !empty($errors)) {
      json_response([
        'success' => false,
        'message' => $errors['form'] ?? 'Please fix the highlighted fields and try again.',
        'errors' => $errors,
      ], 422);
    }
}

include __DIR__ . '/partials/header.php';
?>
    <section class="page-hero page-hero--contact" aria-labelledby="contact-hero-title">
      <div class="container page-hero__content">
        <h1 class="page-hero__title" id="contact-hero-title">Reserve &amp; Contact</h1>
        <p class="page-hero__subtitle">Book your table and let us craft your next Noir &amp; Gold moment.</p>
      </div>
    </section>

    <section class="contact-reservation" aria-labelledby="reservation-title">
      <div class="contact-reservation__inner container">
        <h2 class="contact-reservation__title" id="reservation-title">Reservation Form</h2>
        <div class="reservation-form__message" data-form-message>
          <?php if (isset($errors['form'])): ?>
            <div class="error" role="alert"><?= h($errors['form']) ?></div>
          <?php endif; ?>
          <?php if (isset($_GET['success']) && $_GET['success'] === '1'): ?>
            <div class="reservation-form__success" role="status" aria-live="polite">Reservation submitted successfully. We will contact you soon.</div>
          <?php endif; ?>
        </div>
        <form class="reservation-form" action="reserve.php" method="post" novalidate data-ajax-form data-ajax-reset-on-success>
          <div class="reservation-form__grid">
            <div class="reservation-form__field">
              <label class="reservation-form__label" for="name">Full Name</label>
              <input class="reservation-form__input" type="text" id="name" name="name" required value="<?= h($formData['name']) ?>">
              <div class="error" data-field-error-for="name" <?= isset($errors['name']) ? '' : 'hidden' ?>><?= isset($errors['name']) ? h($errors['name']) : '' ?></div>
            </div>
            <div class="reservation-form__field">
              <label class="reservation-form__label" for="phone">Phone</label>
              <input class="reservation-form__input" type="text" id="phone" name="phone" required value="<?= h($formData['phone']) ?>">
              <div class="error" data-field-error-for="phone" <?= isset($errors['phone']) ? '' : 'hidden' ?>><?= isset($errors['phone']) ? h($errors['phone']) : '' ?></div>
            </div>
            <div class="reservation-form__field">
              <label class="reservation-form__label" for="email">Email (optional)</label>
              <input class="reservation-form__input" type="email" id="email" name="email" value="<?= h($formData['email']) ?>">
              <div class="error" data-field-error-for="email" <?= isset($errors['email']) ? '' : 'hidden' ?>><?= isset($errors['email']) ? h($errors['email']) : '' ?></div>
            </div>
            <div class="reservation-form__field">
              <label class="reservation-form__label" for="date">Date</label>
              <input class="reservation-form__input" type="date" id="date" name="date" required value="<?= h($formData['date']) ?>">
              <div class="error" data-field-error-for="date" <?= isset($errors['date']) ? '' : 'hidden' ?>><?= isset($errors['date']) ? h($errors['date']) : '' ?></div>
            </div>
            <div class="reservation-form__field">
              <label class="reservation-form__label" for="time">Time</label>
              <input class="reservation-form__input" type="time" id="time" name="time" required value="<?= h($formData['time']) ?>">
              <div class="error" data-field-error-for="time" <?= isset($errors['time']) ? '' : 'hidden' ?>><?= isset($errors['time']) ? h($errors['time']) : '' ?></div>
            </div>
            <div class="reservation-form__field">
              <label class="reservation-form__label" for="guests">Guests</label>
              <input class="reservation-form__input" type="number" id="guests" name="guests" min="1" max="12" required value="<?= h($formData['guests']) ?>">
              <div class="error" data-field-error-for="guests" <?= isset($errors['guests']) ? '' : 'hidden' ?>><?= isset($errors['guests']) ? h($errors['guests']) : '' ?></div>
            </div>
            <div class="reservation-form__field">
              <label class="reservation-form__label" for="area">Preferred Area</label>
              <select class="reservation-form__input" id="area" name="area" required>
                <option value="" <?= $formData['area'] === '' ? 'selected' : '' ?> disabled>Select area</option>
                <option value="main-lounge" <?= $formData['area'] === 'main-lounge' ? 'selected' : '' ?>>Main Lounge</option>
                <option value="window" <?= $formData['area'] === 'window' ? 'selected' : '' ?>>Window Seating</option>
                <option value="private-corner" <?= $formData['area'] === 'private-corner' ? 'selected' : '' ?>>Private Corner</option>
                <option value="outdoor" <?= $formData['area'] === 'outdoor' ? 'selected' : '' ?>>Outdoor Terrace</option>
              </select>
              <div class="error" data-field-error-for="area" <?= isset($errors['area']) ? '' : 'hidden' ?>><?= isset($errors['area']) ? h($errors['area']) : '' ?></div>
            </div>
          </div>
          <div class="reservation-form__field reservation-form__field--full">
            <label class="reservation-form__label" for="note">Message</label>
            <textarea class="reservation-form__input reservation-form__textarea" id="note" name="note" rows="5" placeholder="Special requests or notes"><?= h($formData['note']) ?></textarea>
            <div class="error" data-field-error-for="note" <?= isset($errors['note']) ? '' : 'hidden' ?>><?= isset($errors['note']) ? h($errors['note']) : '' ?></div>
          </div>
          <button class="btn btn--primary reservation-form__submit" type="submit">Submit Reservation</button>
        </form>
      </div>
    </section>

    <section class="contact-info" aria-labelledby="contact-info-title">
      <div class="contact-info__inner container">
        <h2 class="contact-info__title" id="contact-info-title">Contact Info</h2>
        <div class="contact-info__grid">
          <article class="contact-info__card">
            <h3 class="contact-info__card-title">Call</h3>
            <p class="contact-info__card-text">+00 123 456 789</p>
          </article>
          <article class="contact-info__card">
            <h3 class="contact-info__card-title">Email</h3>
            <p class="contact-info__card-text">hello@noirgoldcafe.com</p>
          </article>
          <article class="contact-info__card">
            <h3 class="contact-info__card-title">Visit</h3>
            <p class="contact-info__card-text">123 Luxury Avenue, City, Country</p>
          </article>
        </div>
      </div>
    </section>

    <section class="contact-map" aria-labelledby="contact-map-title">
      <div class="contact-map__inner container">
        <div class="contact-map__header">
          <h2 class="contact-map__title" id="contact-map-title">Find Us</h2>
          <a class="contact-map__link" href="https://share.google/BTKUhqY5dVCspcnUY" target="_blank" rel="noopener noreferrer">Open in Google Maps</a>
        </div>
        <p class="contact-map__location">123 Luxury Avenue, Chisinau, Moldova</p>
        <div class="contact-map__frame-wrap">
          <iframe class="contact-map__frame" title="Google Maps location for Noir &amp; Gold Cafe" src="https://www.google.com/maps?q=123%20Luxury%20Avenue%2C%20Chisinau%2C%20Moldova&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
        </div>
      </div>
    </section>
  <?php
  $pageScripts = [
    ['src' => 'js/ajax-form-handler.js', 'defer' => true],
  ];
  include __DIR__ . '/partials/footer.php';
  ?>
