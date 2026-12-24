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


$string['accessperiod'] = 'Início do acesso — {$a->start}
Término — {$a->end}';
$string['accessunlimited'] = 'sem vencimento';
$string['accesslastday'] = 'Seu acesso termina em até 24 horas.';
$string['accessdaysleft'] = 'Faltam {$a} dias para o fim do acesso.';
$string['message_payment_approved_subject'] = 'Pagamento aprovado • {$a->coursename}';
$string['message_payment_approved_body'] = 'Olá, {$a->fullname}!

Seu pagamento de {$a->amount} foi aprovado. Sua matrícula no curso “{$a->coursename}” está ativa.

{$a->access}

Acesse o curso pelo link {$a->courseurl}

Identificador do pagamento no Mercado Pago — {$a->paymentid}';
$string['expirymessageenrolledsubject'] = 'Seu acesso ao curso está perto de vencer';
$string['expirymessageenrolledbody'] = 'Olá, {$a->user}!

Seu acesso ao curso “{$a->course}” termina em {$a->timeend}.

Em caso de dúvidas, entre em contato com {$a->enroller}.';
$string['messageprovider:payment_approved'] = 'Confirmação de pagamento';
$string['messageprovider:expiry_notification'] = 'Aviso de vencimento do acesso';
