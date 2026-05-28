<?php
declare(strict_types=1);

class HostMailer
{
    private const SMTP_HOST       = 'smtp.gmail.com';
    private const SMTP_PORT       = 587;
    private const SMTP_USERNAME   = 'pb035242@gmail.com';
    private const SMTP_PASSWORD   = 'odsvtfbttgvwwvpc';
    private const SMTP_ENCRYPTION = 'tls';
    private const FROM_EMAIL      = 'pb035242@gmail.com';
    private const FROM_NAME       = 'RealSpaces No-Reply';

    public function sendWelcomeMail(string $email, string $name, bool $isHostFlow = false): bool
    {
        if ($email === '') return false;

        $subject = $isHostFlow
            ? 'Welcome to RealSpaces Host Journey'
            : 'Welcome to RealSpaces';

        $message = $isHostFlow
            ? "Hello {$name},\n\nWelcome to RealSpaces.\n\nYour account has been created successfully and you started the host onboarding journey with us. After logging in, you can continue your host request and complete the next steps.\n\nThis is an automated no-reply email, so please do not reply to this message.\n\nRegards,\nRealSpaces Team"
            : "Hello {$name},\n\nWelcome to RealSpaces.\n\nYour account has been created successfully. You can now log in, explore properties, manage bookings, and update your profile anytime.\n\nThis is an automated no-reply email, so please do not reply to this message.\n\nRegards,\nRealSpaces Team";

        return $this->sendWithPhpMailer($email, $name, $subject, $message);
    }

    public function sendHostRequestReceivedMail(string $email, string $name): bool
    {
        if ($email === '') return false;

        $subject = 'Your host request has been received';
        $message = "Hello {$name},\n\nThank you for applying to become a host on RealSpaces.\n\nWe have received your host request successfully. Our team will review it and notify you once the review is complete.\n\nThis is an automated no-reply email, so please do not reply to this message.\n\nRegards,\nRealSpaces Team";

        return $this->sendWithPhpMailer($email, $name, $subject, $message);
    }

    // ── Email to ADMIN: contact form submission ───
    public function sendContactFormMail(string $adminEmail, string $senderName, string $senderEmail, string $subject, string $message): bool
    {
        if ($adminEmail === '') return false;

        $emailSubject = "[RealSpaces Contact] {$subject}";

        $body = "Hello Admin,\n\n"
            . "You have received a new message via the Contact page.\n\n"
            . "--- Sender Details ---\n"
            . "Name    : {$senderName}\n"
            . "Email   : {$senderEmail}\n\n"
            . "--- Subject ---\n"
            . "{$subject}\n\n"
            . "--- Message ---\n"
            . "{$message}\n\n"
            . "You can reply directly to: {$senderEmail}\n\n"
            . "Regards,\nReal Spaces System";

        return $this->sendWithPhpMailer($adminEmail, 'Admin', $emailSubject, $body);
    }

    // ── Email to HOST: approved / rejected ────────
    public function sendStatusMail(array $host, string $status): bool
    {
        $to   = (string)($host['email'] ?? '');
        if ($to === '') return false;

        $name     = (string)($host['name'] ?? 'Host');
        $approved = $status === 'approved';

        $subject = $approved
            ? 'Your Real Spaces host account is approved'
            : 'Your Real Spaces host account update';

        $message = $approved
            ? "Hello {$name},\n\nGreat news! Your host account has been approved by the Real Spaces admin team.\nYou can now log in and submit your properties from the host dashboard.\n\nRegards,\nReal Spaces Admin"
            : "Hello {$name},\n\nYour host account request was reviewed by the Real Spaces admin team and was not approved at this time.\nPlease contact support if you have any questions.\n\nRegards,\nReal Spaces Admin";

        return $this->sendWithPhpMailer($to, $name, $subject, $message);
    }

    // ── Email to ADMIN: new property submitted ────
    public function sendPropertySubmittedMail(string $adminEmail, array $host, array $property): bool
    {
        if ($adminEmail === '') return false;

        $hostName     = (string)($host['name']  ?? 'Unknown');
        $hostEmail    = (string)($host['email'] ?? '');
        $propTitle    = (string)($property['title'] ?? 'Untitled');
        $propCity     = (string)($property['city']  ?? '');
        $propPrice    = (string)($property['price'] ?? '');

        $subject = "New Property Submitted — Action Required";

        $message = "Hello Admin,\n\n"
            . "A new property has been submitted and is awaiting your approval.\n\n"
            . "--- Property Details ---\n"
            . "Title   : {$propTitle}\n"
            . "City    : {$propCity}\n"
            . "Price   : \${$propPrice} / night\n\n"
            . "--- Submitted By ---\n"
            . "Name    : {$hostName}\n"
            . "Email   : {$hostEmail}\n\n"
            . "Please log in to the admin panel and review the property under the Properties tab.\n"
            . "Set 'is_active = Yes' to publish it on the site.\n\n"
            . "Regards,\nReal Spaces System";

        return $this->sendWithPhpMailer($adminEmail, 'Admin', $subject, $message);
    }

    // ── Email to HOST: property approved / rejected ──
    public function sendPropertyStatusMail(string $hostEmail, string $hostName, string $propTitle, bool $approved): bool
    {
        if ($hostEmail === '') return false;

        $subject = $approved
            ? "Your property listing is now live — {$propTitle}"
            : "Update on your property listing — {$propTitle}";

        $message = $approved
            ? "Hello {$hostName},\n\nYour property \"{$propTitle}\" has been approved and is now live on Real Spaces.\nVisitors can now view and book it.\n\nRegards,\nReal Spaces Admin"
            : "Hello {$hostName},\n\nYour property \"{$propTitle}\" was reviewed and could not be approved at this time.\nPlease contact support for more information.\n\nRegards,\nReal Spaces Admin";

        return $this->sendWithPhpMailer($hostEmail, $hostName, $subject, $message);
    }

    // ── Email to USER: booking approved by host ───
    public function sendBookingApprovedMail(string $guestEmail, string $guestName, array $booking): bool
    {
        if ($guestEmail === '') return false;

        $property  = (string)($booking['property_title'] ?? 'the property');
        $checkIn   = date('d M Y', strtotime($booking['check_in']));
        $checkOut  = date('d M Y', strtotime($booking['check_out']));
        $amount    = number_format((float)($booking['total_amount'] ?? 0), 2);
        $bookingId = (int)($booking['booking_id'] ?? 0);

        $subject = "Your booking is confirmed — {$property}";

        $message = "Hello {$guestName},\n\n"
            . "Great news! Your booking has been approved by the host.\n\n"
            . "--- Booking Details ---\n"
            . "Booking ID  : #{$bookingId}\n"
            . "Property    : {$property}\n"
            . "Check-in    : {$checkIn}\n"
            . "Check-out   : {$checkOut}\n"
            . "Amount Paid : ₹{$amount}\n\n"
            . "Your stay is confirmed. We hope you have a wonderful experience!\n\n"
            . "Regards,\nReal Spaces";

        return $this->sendWithPhpMailer($guestEmail, $guestName, $subject, $message);
    }

    // ── Email to USER: booking cancelled by host ──
    public function sendBookingCancelledMail(string $guestEmail, string $guestName, array $booking): bool
    {
        if ($guestEmail === '') return false;

        $property  = (string)($booking['property_title'] ?? 'the property');
        $checkIn   = date('d M Y', strtotime($booking['check_in']));
        $checkOut  = date('d M Y', strtotime($booking['check_out']));
        $amount    = number_format((float)($booking['total_amount'] ?? 0), 2);
        $bookingId = (int)($booking['booking_id'] ?? 0);

        $subject = "Your booking has been cancelled — {$property}";

        $message = "Hello {$guestName},\n\n"
            . "We regret to inform you that your booking has been cancelled by the host.\n\n"
            . "--- Booking Details ---\n"
            . "Booking ID  : #{$bookingId}\n"
            . "Property    : {$property}\n"
            . "Check-in    : {$checkIn}\n"
            . "Check-out   : {$checkOut}\n"
            . "Amount      : ₹{$amount}\n\n"
            . "Your refund will be processed shortly by the host.\n"
            . "Please contact support if you have any questions.\n\n"
            . "Regards,\nReal Spaces";

        return $this->sendWithPhpMailer($guestEmail, $guestName, $subject, $message);
    }

    // ── Password reset ─────────────────────────────
    public function sendPasswordResetMail(array $admin, string $resetLink): bool
    {
        $to   = (string)($admin['email'] ?? '');
        if ($to === '') return false;

        $name    = (string)($admin['name'] ?? 'Admin');
        $subject = 'Reset your Real Spaces admin password';
        $message = "Hello {$name},\n\nWe received a request to reset your Real Spaces admin password.\n\nOpen this link to create a new password:\n{$resetLink}\n\nThis link will expire in 30 minutes. If you did not request this, you can ignore this email.\n\nRegards,\nReal Spaces Admin";

        return $this->sendWithPhpMailer($to, $name, $subject, $message);
    }

    private function sendWithPhpMailer(string $to, string $name, string $subject, string $message): bool
    {
        $autoload = __DIR__ . '/../../vendor/autoload.php';
        if (!file_exists($autoload)) {
            error_log('[HostMailer] vendor/autoload.php not found.');
            return false;
        }

        require_once $autoload;

        if (!class_exists('\\PHPMailer\\PHPMailer\\PHPMailer')) {
            error_log('[HostMailer] PHPMailer class not found after autoload.');
            return false;
        }

        try {
            $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
            $mail->isSMTP();
            $mail->Host       = self::SMTP_HOST;
            $mail->SMTPAuth   = true;
            $mail->Username   = self::SMTP_USERNAME;
            $mail->Password   = self::SMTP_PASSWORD;
            $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = self::SMTP_PORT;

            $mail->setFrom(self::FROM_EMAIL, self::FROM_NAME);
            $mail->addAddress($to, $name);
            $mail->addReplyTo(self::FROM_EMAIL, 'No Reply');
            $mail->Subject = $subject;
            $mail->Body    = $message;

            $mail->send();
            return true;
        } catch (\Throwable $e) {
            error_log('[HostMailer] Mail error: ' . $e->getMessage());
            return false;
        }
    }
}
