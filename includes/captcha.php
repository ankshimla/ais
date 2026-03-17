<?php
/**
 * PHP Captcha & Honeypot Form Security
 *
 * Usage in forms:
 *   <?= renderFormSecurity() ?>
 *
 * Validation on submit:
 *   if (!validateFormSecurity()) { die('Security check failed.'); }
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Generate a simple math captcha question
 */
function generateCaptcha() {
    $a = random_int(1, 12);
    $b = random_int(1, 12);

    // Randomly pick addition or subtraction (keep result positive)
    if ($a >= $b && random_int(0, 1) === 1) {
        $op = '-';
        $answer = $a - $b;
    } else {
        $op = '+';
        $answer = $a + $b;
    }

    $_SESSION['captcha_answer'] = $answer;
    $_SESSION['captcha_time'] = time();

    return "{$a} {$op} {$b}";
}

/**
 * Render the honeypot + captcha HTML fields for a form
 */
function renderFormSecurity() {
    $question = generateCaptcha();
    $token = bin2hex(random_bytes(16));
    $_SESSION['form_token'] = $token;

    $html = '';

    // Honeypot — hidden field that bots fill in
    $html .= '<div style="position:absolute;left:-9999px;top:-9999px;" aria-hidden="true">';
    $html .= '<label for="website_url">Leave this empty</label>';
    $html .= '<input type="text" name="website_url" id="website_url" value="" tabindex="-1" autocomplete="off">';
    $html .= '</div>';

    // CSRF token
    $html .= '<input type="hidden" name="_form_token" value="' . e($token) . '">';

    // Math captcha
    $html .= '<div class="mt-2">';
    $html .= '<label class="block text-sm font-medium text-gray-400 mb-2">Security Check: What is ' . e($question) . '?</label>';
    $html .= '<input type="number" name="_captcha_answer" required class="w-full px-4 py-3 bg-black/50 border border-gray-700 rounded-lg focus:border-brand-cyan focus:outline-none text-white" placeholder="Enter your answer" autocomplete="off">';
    $html .= '</div>';

    return $html;
}

/**
 * Validate the honeypot, CSRF token, captcha answer, and submission timing
 * Returns true if all checks pass, false otherwise
 */
function validateFormSecurity() {
    // Honeypot check — if filled in, it's a bot
    if (!empty($_POST['website_url'])) {
        return false;
    }

    // CSRF token check
    if (empty($_POST['_form_token']) || empty($_SESSION['form_token'])) {
        return false;
    }
    if (!hash_equals($_SESSION['form_token'], $_POST['_form_token'])) {
        return false;
    }

    // Captcha check
    if (!isset($_POST['_captcha_answer']) || !isset($_SESSION['captcha_answer'])) {
        return false;
    }
    if ((int) $_POST['_captcha_answer'] !== (int) $_SESSION['captcha_answer']) {
        return false;
    }

    // Timing check — form submitted too fast (under 2 seconds) is likely a bot
    if (isset($_SESSION['captcha_time']) && (time() - $_SESSION['captcha_time']) < 2) {
        return false;
    }

    // Clean up used tokens
    unset($_SESSION['form_token'], $_SESSION['captcha_answer'], $_SESSION['captcha_time']);

    return true;
}
