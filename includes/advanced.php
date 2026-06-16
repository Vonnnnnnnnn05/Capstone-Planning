<?php
declare(strict_types=1);

require_once __DIR__ . '/module.php';

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\ErrorCorrectionLevel;
use PHPMailer\PHPMailer\PHPMailer;

function qr_data_uri(string $payload, int $size = 260): string
{
    $result = (new Builder())->build(
        data: $payload,
        errorCorrectionLevel: ErrorCorrectionLevel::High,
        size: $size,
        margin: 12
    );

    return $result->getDataUri();
}

function fine_daily_rate(): float
{
    $rate = env_value('FINE_DAILY_RATE');
    return is_numeric($rate) ? (float) $rate : 5.00;
}

function send_notification_email(string $recipient, string $subject, string $message): void
{
    if ($recipient === '') {
        return;
    }

    $smtpHost = env_value('SMTP_HOST');
    $notificationId = insert_row('notifications', [
        'recipient' => $recipient,
        'subject' => $subject,
        'message' => $message,
        'channel' => $smtpHost ? 'smtp-email' : 'email-placeholder',
        'status' => $smtpHost ? 'Queued' : 'Logged',
    ]);

    if (!$smtpHost) {
        return;
    }

    try {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = $smtpHost;
        $mail->Port = (int) env_value('SMTP_PORT', '587');
        $mail->SMTPAuth = (bool) env_value('SMTP_USERNAME');
        $mail->Username = (string) env_value('SMTP_USERNAME', '');
        $mail->Password = (string) env_value('SMTP_PASSWORD', '');
        $mail->SMTPSecure = (string) env_value('SMTP_SECURE', PHPMailer::ENCRYPTION_STARTTLS);
        $mail->setFrom((string) env_value('MAIL_FROM_ADDRESS', 'noreply@libmusetrack.local'), (string) env_value('MAIL_FROM_NAME', APP_NAME));
        $mail->addAddress($recipient);
        $mail->Subject = $subject;
        $mail->Body = $message;
        $mail->send();

        update_row('notifications', $notificationId, ['status' => 'Sent']);
    } catch (Throwable $exception) {
        update_row('notifications', $notificationId, [
            'status' => 'Failed',
            'message' => $message . "\n\nMailer error: " . $exception->getMessage(),
        ]);
    }
}

function notify_appointment(array $appointment): void
{
    $email = trim((string) ($appointment['email'] ?? ''));
    if ($email === '') {
        return;
    }

    $status = (string) ($appointment['status'] ?? 'Pending');
    $code = (string) ($appointment['appointment_code'] ?? '');
    $message = "Hello {$appointment['full_name']},\n\n"
        . "Your {$appointment['service_type']} appointment is {$status}.\n"
        . "Code: {$code}\n"
        . "Schedule: {$appointment['visit_date']} {$appointment['visit_time']}\n\n"
        . "Please present this code during verification.";

    send_notification_email($email, APP_NAME . ' Appointment ' . $status, $message);
}

function active_borrow_status(string $status): bool
{
    return in_array($status, ['Borrowed', 'Overdue'], true);
}

function create_or_update_overdue_fine(array $transaction): void
{
    if (empty($transaction['due_at'])) {
        return;
    }

    $endDate = !empty($transaction['returned_at']) ? (string) $transaction['returned_at'] : date('Y-m-d');
    $daysLate = max(0, (int) ((strtotime($endDate) - strtotime((string) $transaction['due_at'])) / 86400));
    if ($daysLate < 1) {
        return;
    }

    $amount = number_format($daysLate * fine_daily_rate(), 2, '.', '');
    $existing = db()->prepare('SELECT id FROM fines WHERE transaction_code = :transaction_code LIMIT 1');
    $existing->execute(['transaction_code' => $transaction['transaction_code']]);
    $fineId = $existing->fetchColumn();

    $fields = [
        'transaction_code' => $transaction['transaction_code'],
        'member_code' => $transaction['member_code'],
        'amount' => $amount,
        'reason' => "Overdue book return ({$daysLate} day/s late)",
        'payment_status' => 'Unpaid',
        'paid_at' => null,
    ];

    if ($fineId) {
        update_row('fines', (int) $fineId, $fields);
    } else {
        insert_row('fines', $fields);
    }
}

function mark_overdue_transactions(): void
{
    try {
        $rows = db()->query("SELECT * FROM borrowing_transactions WHERE status = 'Borrowed' AND due_at < CURDATE()")->fetchAll();
        foreach ($rows as $row) {
            update_row('borrowing_transactions', (int) $row['id'], ['status' => 'Overdue']);
            $row['status'] = 'Overdue';
            create_or_update_overdue_fine($row);
        }
    } catch (Throwable) {
        return;
    }
}

function create_borrowing(array $data): void
{
    db()->beginTransaction();
    try {
        ensure_member_exists($data['member_code']);
        $book = get_book_for_update($data['accession_no']);

        if (active_borrow_status((string) $data['status']) && (int) $book['available_copies'] < 1) {
            throw new RuntimeException('No available copies for this book.');
        }

        if ($data['status'] === 'Returned' && empty($data['returned_at'])) {
            $data['returned_at'] = date('Y-m-d');
        }

        insert_row('borrowing_transactions', $data);
        if (active_borrow_status((string) $data['status'])) {
            adjust_book_copies($data['accession_no'], -1);
        }
        if ($data['status'] === 'Returned') {
            create_or_update_overdue_fine($data);
        }

        db()->commit();
    } catch (Throwable $exception) {
        db()->rollBack();
        throw $exception;
    }
}

function update_borrowing(int $id, array $data): void
{
    db()->beginTransaction();
    try {
        $previous = db()->prepare('SELECT * FROM borrowing_transactions WHERE id = :id LIMIT 1');
        $previous->execute(['id' => $id]);
        $old = $previous->fetch();
        if (!$old) {
            throw new RuntimeException('Borrowing transaction not found.');
        }

        ensure_member_exists($data['member_code']);
        get_book_for_update($data['accession_no']);

        if ($data['status'] === 'Returned' && empty($data['returned_at'])) {
            $data['returned_at'] = date('Y-m-d');
        }

        $oldActive = active_borrow_status((string) $old['status']);
        $newActive = active_borrow_status((string) $data['status']);

        if ($old['accession_no'] !== $data['accession_no'] && $oldActive) {
            adjust_book_copies((string) $old['accession_no'], 1);
            $oldActive = false;
        }

        if (!$oldActive && $newActive) {
            $book = get_book_for_update($data['accession_no']);
            if ((int) $book['available_copies'] < 1) {
                throw new RuntimeException('No available copies for this book.');
            }
            adjust_book_copies($data['accession_no'], -1);
        }

        if ($oldActive && !$newActive) {
            adjust_book_copies((string) $old['accession_no'], 1);
        }

        update_row('borrowing_transactions', $id, $data);
        if ($data['status'] === 'Returned' || $data['status'] === 'Overdue') {
            create_or_update_overdue_fine($data);
        }

        db()->commit();
    } catch (Throwable $exception) {
        db()->rollBack();
        throw $exception;
    }
}

function ensure_member_exists(string $memberCode): void
{
    $statement = db()->prepare('SELECT id FROM members WHERE member_code = :member_code LIMIT 1');
    $statement->execute(['member_code' => $memberCode]);
    if (!$statement->fetchColumn()) {
        throw new RuntimeException('Member code does not exist.');
    }
}

function get_book_for_update(string $accessionNo): array
{
    $statement = db()->prepare('SELECT * FROM books WHERE accession_no = :accession_no LIMIT 1 FOR UPDATE');
    $statement->execute(['accession_no' => $accessionNo]);
    $book = $statement->fetch();
    if (!$book) {
        throw new RuntimeException('Book accession number does not exist.');
    }

    return $book;
}

function adjust_book_copies(string $accessionNo, int $delta): void
{
    $statement = db()->prepare(
        'UPDATE books
         SET available_copies = GREATEST(0, available_copies + :delta),
             status = CASE WHEN GREATEST(0, available_copies + :delta) > 0 THEN "Available" ELSE "Unavailable" END
         WHERE accession_no = :accession_no'
    );
    $statement->execute(['delta' => $delta, 'accession_no' => $accessionNo]);
}
