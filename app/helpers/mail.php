<?php
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;


//send-mail
if (!function_exists('send_mail')) {
    function send_mail($to, $cc = [], $subject, $message, $from = null, $name = null, $mail_name, $attachmentPath = null)
    {
        try {
            Mail::send([], [], function ($mail) use ($to, $cc, $subject, $message, $from, $name, $attachmentPath) {
                $fromAddress = $from ?? config('mail.from.address');
                $fromName    = $name ?? config('mail.from.name');

                $mail->from($fromAddress, $fromName)
                     ->to($to)
                     ->subject($subject)
                     ->html($message); // use html()

                if (!empty($cc)) {
                    if (is_string($cc)) {
                        $cc = array_map('trim', explode(',', $cc));
                    }
                    $mail->cc(array_filter($cc));
                }
                if (!empty($attachmentPath) && file_exists($attachmentPath)) {
                    $mail->attach($attachmentPath);
                }
                
            });

            return true;
        } catch (\Exception $e) {
            Log::error("$mail_name send failed: " . $e->getMessage());
            return false;
        }
    }
}
