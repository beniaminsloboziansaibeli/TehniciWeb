<?php
$pageTitle = 'Contact | Noir & Gold Cafe';
$pageDescription = 'Contact and reservations for Noir & Gold Cafe.';
$currentPage = 'reserve';
$footerAddress = 'Address: 123 Luxury Avenue, Chisinau, Moldova';

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers/ajax.php';
require_once __DIR__ . '/helpers/admin-auth.php';
require_once __DIR__ . '/helpers/csrf.php';
require_once __DIR__ . '/helpers/rate-limit.php';
require_once __DIR__ . '/helpers/reservations-handler.php';

// Session is needed for the CSRF token (same secure cookie settings as the admin).
start_admin_session();

$errors = [];
$isAjaxRequest = is_ajax_request();

// Anti-spam: at most 5 reservations per visitor (IP) per hour.
const RESERVATION_RATE_MAX = 5;
const RESERVATION_RATE_WINDOW = 3600;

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

    // Honeypot: the "website" field is hidden from people; bots tend to fill it in.
    // Pretend success so the bot learns nothing, but save nothing.
    $isBot = trim((string) ($_POST['website'] ?? '')) !== '';

    if (!validate_csrf_token()) {
        $errors['form'] = 'Your session has expired. Please reload the page and try again.';
    } elseif (!$isBot && rate_limit_exceeded('reservation', RESERVATION_RATE_MAX, RESERVATION_RATE_WINDOW)) {
        $errors['form'] = 'Too many reservations from this connection. Please try again later or call us.';
    }

    if (!$errors && !$isBot) {
        if (mb_strlen($formData['name']) < 2 || mb_strlen($formData['name']) > 80) {
            $errors['name'] = 'Name is required and must have 2 to 80 characters.';
        }

        if (!preg_match('/^[+\d\s\-()]{6,24}$/', $formData['phone'])) {
            $errors['phone'] = 'Phone is required and must contain only digits, spaces, +, -, or parentheses.';
        }

        if ($formData['email'] !== '' && filter_var($formData['email'], FILTER_VALIDATE_EMAIL) === false) {
            $errors['email'] = 'Please provide a valid email address.';
        }

        $date = DateTime::createFromFormat('!Y-m-d', $formData['date']);
        if (!$date || $date->format('Y-m-d') !== $formData['date']) {
            $errors['date'] = 'Date is required and must be in YYYY-MM-DD format.';
        } elseif ($date < new DateTime('today')) {
            $errors['date'] = 'Date cannot be in the past.';
        }

        if (!preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $formData['time'])) {
            $errors['time'] = 'Time is required and must be in HH:MM format.';
        } elseif ($formData['time'] < OPENING_HOURS_START || $formData['time'] > OPENING_HOURS_END) {
            $errors['time'] = sprintf('Reservation time must be between %s and %s.', OPENING_HOURS_START, OPENING_HOURS_END);
        }

        if (!filter_var($formData['guests'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 12]])) {
            $errors['guests'] = 'Guests must be a number between 1 and 12.';
        }

        if (!array_key_exists($formData['area'], RESERVATION_AREAS)) {
            $errors['area'] = 'Please select a preferred area.';
        }

        if (mb_strlen($formData['note']) > 300) {
            $errors['note'] = 'Message can contain at most 300 characters.';
        }
    }

    if (!$errors) {
        if (!$isBot) {
            $saved = append_reservation([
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
                'status' => 'new',
            ]);

            if ($saved) {
                rate_limit_hit('reservation', RESERVATION_RATE_WINDOW);
            } else {
                $errors['form'] = 'Could not save reservation. Please try again.';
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
          <?= csrf_field() ?>
          <div class="reservation-form__hp" aria-hidden="true">
            <label for="website">Leave this field empty</label>
            <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
          </div>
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
              <input class="reservation-form__input" type="time" id="time" name="time" min="<?= h(OPENING_HOURS_START) ?>" max="<?= h(OPENING_HOURS_END) ?>" required value="<?= h($formData['time']) ?>">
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
                <?php foreach (RESERVATION_AREAS as $areaValue => $areaLabel): ?>
                <option value="<?= h($areaValue) ?>" <?= $formData['area'] === $areaValue ? 'selected' : '' ?>><?= h($areaLabel) ?></option>
                <?php endforeach; ?>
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
