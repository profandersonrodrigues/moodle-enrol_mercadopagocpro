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

$string['pluginname'] = 'My course access';
$string['mpaccess:addinstance'] = 'Add the course access block';
$string['start'] = 'Start';
$string['end'] = 'End';
$string['unlimited'] = 'No expiry date';
$string['lastday'] = 'Access ends within 24 hours.';
$string['daysleft'] = 'Access ends in {$a} days.';
$string['refundemail'] = 'Refund support email';
$string['refundemailhelp'] = 'Leave blank to hide this option. Use a mailbox monitored by course staff.';
$string['refundlink'] = 'Ask about a refund';
$string['refundsubject'] = 'Refund review request';
$string['refundbody'] = 'Hello, I would like to request a refund review for Moodle course number {$a}. What are the next steps?';
$string['refundnotice'] = 'Review and send the request in your email app. Sending it does not cancel enrolment or confirm a refund. Do not include passwords or card details.';
$string['mpaccess:managerefunds'] = 'Manage course refund requests';
$string['queue'] = 'Manage refund requests';
$string['myrequests'] = 'Request or track a refund';
$string['explain'] = 'Each payment has one case. Support actions do not change enrolment or refund money. Check the payment status separately.';
$string['emptyqueue'] = 'No eligible payments or requests found.';
$string['startrequest'] = 'Request a refund review';
$string['protocol'] = 'Case';
$string['bookmark'] = 'Bookmark this page to view your history with your Moodle account after course access ends.';
$string['student'] = 'Student';
$string['team'] = 'Support team';
$string['opened'] = 'Received';
$string['review'] = 'Under review';
$string['declined'] = 'Declined';
$string['forwarded'] = 'Forwarded for processing';
$string['closed'] = 'Case closed';
$string['nextstage'] = 'New case status';
$string['reply'] = 'Reply visible to the student';
$string['reason'] = 'Why are you requesting a refund?';
$string['safe'] = 'Up to 1,000 characters. Do not include banking information, identification documents, passwords or card details.';
$string['update'] = 'Record reply';
$string['saved'] = 'History updated.';
$string['badnote'] = 'Enter a message of 1 to 1,000 characters.';
$string['refreshrequest'] = 'This action is unavailable. Refresh the case before continuing.';
$string['noteligible'] = 'Payment unavailable for this action.';
$string['privacy:history'] = 'Course refund case history.';
$string['privacy:owner'] = 'Student requesting a refund.';
$string['privacy:payment'] = 'Internal transaction identifier.';
$string['privacy:note'] = 'Reason or staff reply.';
$string['privacy:stage'] = 'Case status.';
$string['privacy:date'] = 'Entry date.';
$string['paymentlabel'] = 'Payment';
$string['confirmrefunds'] = 'Check for confirmed refunds on support cases';
$string['messageprovider:case_student'] = 'Updates on my refund requests';
$string['messageprovider:case_team'] = 'Refund updates for the support team';
$string['casesubject'] = 'Refund case {$a->protocol} • {$a->stage}';
$string['casebody'] = 'Case {$a->protocol} • Update {$a->revision}

{$a->stage}

This is a support update. Closing the case does not confirm a payment refund.

Sign in to Moodle to read the history and replies.
{$a->url}';
$string['moneyreturned'] = 'Refund confirmed by Mercado Pago';
$string['moneybody'] = 'Mercado Pago confirmed the refund for case {$a->protocol}. The credit date depends on the payment method.

View the case in Moodle.
{$a->url}';
$string['viewcase'] = 'View case';
$string['noticefailed'] = 'Failed to queue the refund notification.';
$string['backtolist'] = 'Back to the payment list';
