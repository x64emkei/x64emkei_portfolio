<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Message;
use App\Models\ActivityLog;
use App\Services\RateLimiter;

class ContactController
{
    public function submit(): void
    {
        $limiter = new RateLimiter();
        $ip = client_ip();
        $rateKey = 'contact_submit_' . $ip;

        if ($limiter->tooManyAttempts($rateKey, 4, 3600)) {
            $wait = $limiter->availableIn($rateKey);
            $msg = "Rate limit exceeded. Please wait " . ceil($wait / 60) . " minute(s) before sending another message.";
            if ($this->isAjax()) {
                json_response(['success' => false, 'error' => $msg], 429);
            }
            flash('error', $msg);
            redirect('contact');
        }

        if (!empty($_POST['contact_botcheck'])) {
            if ($this->isAjax()) {
                json_response(['success' => true, 'message' => 'Message received.']);
            }
            flash('success', 'Message received.');
            redirect('contact');
        }

        $name = trim((string)($_POST['name'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $subject = trim((string)($_POST['subject'] ?? 'General Inquiry'));
        if ($subject === '') {
            $subject = 'General Inquiry';
        }
        $messageBody = trim((string)($_POST['message'] ?? ''));

        $errors = [];
        if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
            $errors[] = 'Please provide a valid name (2–100 characters).';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please provide a valid email address.';
        }
        if (mb_strlen($messageBody) < 5 || mb_strlen($messageBody) > 5000) {
            $errors[] = 'Message must be between 5 and 5000 characters.';
        }

        if (!empty($errors)) {
            if ($this->isAjax()) {
                json_response(['success' => false, 'error' => implode(' ', $errors)], 422);
            }
            flash('error', implode(' ', $errors));
            set_old_input($_POST);
            redirect('contact');
        }

        $limiter->hit($rateKey, 3600);

        Message::create([
            'sender_name' => $name,
            'sender_email' => $email,
            'subject' => $subject,
            'message_body' => $messageBody,
            'sender_ip' => $ip,
        ]);

        ActivityLog::record(null, 'CONTACT_SUBMISSION', "New message received from {$name} ({$email}).");
        clear_old_input();

        if ($this->isAjax()) {
            json_response(['success' => true, 'message' => 'Your message has been sent. Thank you for reaching out.']);
        }

        flash('success', 'Your message has been sent. Thank you for reaching out.');
        redirect('contact');
    }

    private function isAjax(): bool
    {
        return (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower((string)$_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
            || (isset($_SERVER['HTTP_ACCEPT']) && str_contains((string)$_SERVER['HTTP_ACCEPT'], 'application/json'));
    }
}
