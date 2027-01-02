<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace enrol_mercadopagocpro\local;

use core\message\message;

/**
 * Sends the payment related notifications to buyers and to course staff.
 *
 * @package   enrol_mercadopagocpro
 * @copyright 2026 Julio Tentor & Associates <https://juliotentor.com>
 * @author    Julio Tentor <jtentor@juliotentor.com>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class payment_notifier
{
    /**
     * @var string Payment approved and enrolment active.
     */
    public const EVENT_APPROVED = 'approved';
    /**
     * @var string Payment pending / in process.
     */
    public const EVENT_PENDING = 'pending';
    /**
     * @var string Payment rejected or cancelled before approval.
     */
    public const EVENT_FAILED = 'failed';
    /**
     * @var string Payment refunded or charged back.
     */
    public const EVENT_REVERSED = 'reversed';
    public const EVENT_REVIEW = 'review';

    /** A retry targets one recipient only, with fresh Moodle permissions. */
    public function __construct(private ?int $retryrecipient = null) {
    }

    /**
     * @var array<string,string> Event to message provider mapping.
     */
    private const PROVIDERS = [
        self::EVENT_APPROVED => 'payment_approved',
        self::EVENT_PENDING => 'payment_pending',
        self::EVENT_FAILED => 'payment_failed',
        self::EVENT_REVIEW => 'payment_failed',
        self::EVENT_REVERSED => 'payment_reversed',
    ];

    /**
     * @var string[] Events that also notify course staff.
     */
    private const STAFF_EVENTS = [self::EVENT_APPROVED, self::EVENT_REVERSED, self::EVENT_REVIEW];

    /**
     * Send the notifications for one event.
     *
     * @param  string    $event       one of the EVENT_* constants
     * @param  \stdClass $instance    enrol instance
     * @param  \stdClass $transaction transaction record
     * @return void
     */
    public function send(string $event, \stdClass $instance, \stdClass $transaction): void {
        global $DB;

        if (!isset(self::PROVIDERS[$event])) {
            return;
        }

        $user = \core_user::get_user((int)$transaction->userid);
        $course = $DB->get_record('course', ['id' => $instance->courseid]);
        if (!$user || !$course || !empty($user->deleted)) {
            return;
        }

        $context = \context_course::instance($course->id);
        $a = (object)[
            'coursename' => format_string($course->fullname, true, ['context' => $context]),
            'courseurl' => (new \moodle_url('/course/view.php', ['id' => $course->id]))->out(false),
            'amount' => $this->format_amount($transaction),
            'paymentid' => (string)($transaction->paymentid ?? ''),
            'status' => status::label($transaction->status),
            'statusdetail' => (string)($transaction->statusdetail ?? ''),
            'fullname' => fullname($user),
            'date' => userdate($transaction->timemodified),
        ];

        // Webhooks and cron may run in a different language from the buyer.
        $previous = force_current_language($user->lang);
        try {
            $a->access = '';
            if ($event === self::EVENT_APPROVED) {
                $ue = $DB->get_record('user_enrolments', ['enrolid' => $instance->id, 'userid' => $user->id]);
                if ($ue && $ue->status == ENROL_USER_ACTIVE) {
                    $period = (object)[
                        'start' => userdate($ue->timestart ?: $ue->timecreated, '', $user->timezone),
                        'end' => $ue->timeend ? userdate($ue->timeend, '', $user->timezone)
                            : get_string('accessunlimited', 'enrol_mercadopagocpro'),
                    ];
                    $a->access = get_string('accessperiod', 'enrol_mercadopagocpro', $period);
                }
            }
            $buyerdata = clone $a;
            $buyerdata->amount = $this->format_amount($transaction);
            if ($this->retryrecipient === null || $this->retryrecipient === (int)$user->id) {
                $this->send_to_user($event, $user, $course, $buyerdata, $transaction);
            }
        } finally {
            force_current_language($previous);
        }

        if (in_array($event, self::STAFF_EVENTS, true)) {
            $this->send_to_staff($event, $context, $course, $user, $a, $transaction);
        }
    }

    /**
     * Message the buyer.
     *
     * @param  string    $event
     * @param  \stdClass $user
     * @param  \stdClass $course
     * @param  \stdClass $a      placeholders
     * @param  \stdClass $transaction Payment used for retry validation.
     * @return void
     */
    protected function send_to_user(string $event, \stdClass $user, \stdClass $course, \stdClass $a,
            \stdClass $transaction): void {
        $provider = self::PROVIDERS[$event];
        $key = $event === self::EVENT_REVIEW ? 'payment_review' : $provider;

        $message = new message();
        $message->component = 'enrol_mercadopagocpro';
        $message->name = $provider;
        $message->userfrom = \core_user::get_noreply_user();
        $message->userto = $user;
        $message->subject = get_string('message_' . $key . '_subject', 'enrol_mercadopagocpro', $a);
        $message->fullmessage = get_string('message_' . $key . '_body', 'enrol_mercadopagocpro', $a);
        $message->fullmessageformat = FORMAT_PLAIN;
        $message->fullmessagehtml = text_to_html($message->fullmessage, false, false, true);
        $message->smallmessage = $message->subject;
        $message->notification = 1;
        $message->contexturl = $a->courseurl;
        $message->contexturlname = $a->coursename;
        $message->courseid = $course->id;

        $this->deliver($message, $event, $transaction);
    }

    /**
     * Message the course staff who can see payment transactions.
     *
     * @param  string          $event
     * @param  \context_course $context
     * @param  \stdClass       $course
     * @param  \stdClass       $buyer
     * @param  \stdClass       $a
     * @param  \stdClass       $transaction Payment used for retry validation.
     * @return void
     */
    protected function send_to_staff(
        string $event,
        \context_course $context,
        \stdClass $course,
        \stdClass $buyer,
        \stdClass $a,
        \stdClass $transaction,
    ): void {
        $recipients = get_users_by_capability($context, 'enrol/mercadopagocpro:viewtransactions', 'u.*');
        if (!$recipients) {
            return;
        }

        $stringkey = match ($event) {
            self::EVENT_APPROVED => 'staffapproved',
            self::EVENT_REVIEW => 'payment_review',
            default => 'staffreversed',
        };
        $subject = get_string('message_' . $stringkey . '_subject', 'enrol_mercadopagocpro', $a);
        $body = get_string('message_' . $stringkey . '_body', 'enrol_mercadopagocpro', $a);
        $reporturl = util::plugin_url('transactions.php', ['courseid' => $course->id])->out(false);

        foreach ($recipients as $recipient) {
            if ($this->retryrecipient !== null && $this->retryrecipient !== (int)$recipient->id) {
                continue;
            }
            if ((int)$recipient->id === (int)$buyer->id || !empty($recipient->deleted)) {
                continue;
            }
            $message = new message();
            $message->component = 'enrol_mercadopagocpro';
            $message->name = 'teacher_notification';
            $message->userfrom = \core_user::get_noreply_user();
            $message->userto = $recipient;
            $message->subject = $subject;
            $message->fullmessage = $body;
            $message->fullmessageformat = FORMAT_PLAIN;
            $message->fullmessagehtml = text_to_html($body, false, false, true);
            $message->smallmessage = $subject;
            $message->notification = 1;
            $message->contexturl = $reporturl;
            $message->contexturlname = get_string('transactions', 'enrol_mercadopagocpro');
            $message->courseid = $course->id;

            $this->deliver($message, $event, $transaction);
        }
    }

    /** Retry only failures signalled by Moodle, never a successful handoff. */
    protected function deliver(message $message, string $event, \stdClass $transaction): void {
        $preferences = get_message_output_default_preferences();
        if (!empty($preferences->{$message->component . '_' . $message->name . '_disable'})
                || !empty($message->userto->suspended)) {
            return;
        }
        try {
            if ($this->submit($message) !== false) {
                return;
            }
        } catch (\Throwable $e) {
            // Do not persist exception text, message bodies or SMTP details.
        }
        if ($this->retryrecipient !== null) {
            throw new \RuntimeException('Payment notification not accepted.');
        }
        $task = new \enrol_mercadopagocpro\task\retry_notification();
        $task->set_component('enrol_mercadopagocpro');
        $task->set_custom_data([
            'txn' => (int)$transaction->id,
            'payment' => (string)$transaction->paymentid,
            'event' => $event,
            'recipient' => (int)$message->userto->id,
        ]);
        $task->set_attempts_available(3);
        $task->set_next_run_time(time() + MINSECS);
        \core\task\manager::queue_adhoc_task($task, true);
    }

    /** Moodle messaging boundary. */
    protected function submit(message $message) {
        return message_send($message);
    }

    /**
     * Format the transaction amount for display in a message.
     *
     * @param  \stdClass $transaction
     * @return string
     */
    protected function format_amount(\stdClass $transaction): string {
        $amount = (float)$transaction->amount;
        $currency = (string)$transaction->currency;
        $locale = get_string('localecldr', 'langconfig');
        if (class_exists('\NumberFormatter')) {
            $formatter = new \NumberFormatter($locale, \NumberFormatter::CURRENCY);
            $formatted = $formatter->formatCurrency($amount, $currency);
            if ($formatted !== false) {
                return $formatted;
            }
        }
        return $currency . ' ' . number_format($amount, 2);
    }
}
