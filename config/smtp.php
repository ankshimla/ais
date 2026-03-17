<?php
/**
 * SMTP Configuration for PHPMailer
 * Update these settings with your email provider details
 */

define('SMTP_HOST', 'smtp.gmail.com');          // SMTP server (e.g. smtp.gmail.com, smtp.office365.com)
define('SMTP_PORT', 587);                        // SMTP port (587 for TLS, 465 for SSL)
define('SMTP_USERNAME', '');                      // Your email address
define('SMTP_PASSWORD', '');                      // Your email password or app password
define('SMTP_ENCRYPTION', 'tls');                // 'tls' or 'ssl'
define('SMTP_FROM_EMAIL', 'info@garystechhub.ie');
define('SMTP_FROM_NAME', "Gary's Tech Hub");
define('SMTP_REPLY_TO', 'info@garystechhub.ie');

// Notification recipient(s)
define('NOTIFY_EMAIL', 'info@garystechhub.ie');   // Where form submissions get sent
