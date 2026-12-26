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

$string['pluginname'] = 'Meu acesso ao curso';
$string['mpaccess:addinstance'] = 'Adicionar o bloco de acesso ao curso';
$string['start'] = 'Início';
$string['end'] = 'Término';
$string['unlimited'] = 'Sem vencimento';
$string['lastday'] = 'Seu acesso termina em até 24 horas.';
$string['daysleft'] = 'Faltam {$a} dias para o fim do acesso.';
$string['refundemail'] = 'E-mail para pedidos de estorno';
$string['refundemailhelp'] = 'Deixe em branco para ocultar a opção. Use uma caixa de suporte monitorada pela equipe do curso.';
$string['refundlink'] = 'Pedir ajuda com um estorno';
$string['refundsubject'] = 'Solicitação de análise de estorno';
$string['refundbody'] = 'Olá! Gostaria de solicitar a análise de um estorno para o curso de número {$a} no Moodle. Como devo proceder?';
$string['refundnotice'] = 'Revise e envie o pedido no seu aplicativo de e-mail. O envio não cancela a matrícula nem confirma a devolução. Não inclua senhas ou dados do cartão.';
$string['mpaccess:managerefunds'] = 'Gerenciar solicitações de estorno do curso';
$string['queue'] = 'Atender solicitações de estorno';
$string['myrequests'] = 'Solicitar ou acompanhar estorno';
$string['explain'] = 'Cada pagamento aceita um protocolo. O atendimento não altera a matrícula nem devolve valores. Confira o estado do pagamento separadamente.';
$string['emptyqueue'] = 'Nenhum pagamento elegível ou pedido disponível.';
$string['startrequest'] = 'Solicitar análise de estorno';
$string['protocol'] = 'Protocolo';
$string['bookmark'] = 'Salve o link desta página para consultar o histórico com sua conta Moodle mesmo após o término do acesso ao curso.';
$string['student'] = 'Estudante';
$string['team'] = 'Atendimento';
$string['opened'] = 'Solicitação recebida';
$string['review'] = 'Em análise';
$string['declined'] = 'Pedido indeferido';
$string['forwarded'] = 'Encaminhado para processamento';
$string['closed'] = 'Atendimento encerrado';
$string['nextstage'] = 'Novo estado do atendimento';
$string['reply'] = 'Resposta visível ao estudante';
$string['reason'] = 'Por que você solicita o estorno?';
$string['safe'] = 'Até 1.000 caracteres. Não informe dados bancários, documentos, senhas ou dados de cartão.';
$string['update'] = 'Registrar resposta';
$string['saved'] = 'Registro salvo no histórico.';
$string['badnote'] = 'Informe uma mensagem de 1 a 1.000 caracteres.';
$string['refreshrequest'] = 'O estado solicitado não está disponível. Atualize o histórico antes de continuar.';
$string['noteligible'] = 'Pagamento não disponível para esta operação.';
$string['privacy:history'] = 'Histórico de atendimento de estornos por curso.';
$string['privacy:owner'] = 'Estudante que solicitou o estorno.';
$string['privacy:payment'] = 'Identificador interno da transação.';
$string['privacy:note'] = 'Motivo do pedido ou resposta da equipe.';
$string['privacy:stage'] = 'Etapa do atendimento.';
$string['privacy:date'] = 'Data do registro.';
$string['paymentlabel'] = 'Pagamento';
$string['confirmrefunds'] = 'Verificar devoluções confirmadas em protocolos de estorno';
$string['messageprovider:case_student'] = 'Atualizações dos meus pedidos de estorno';
$string['messageprovider:case_team'] = 'Atualizações de estornos da equipe de atendimento';
$string['casesubject'] = 'Estorno {$a->protocol} • {$a->stage}';
$string['casebody'] = 'Protocolo {$a->protocol} • Atualização {$a->revision}

{$a->stage}

Esta mensagem informa o andamento do atendimento. O encerramento do pedido não comprova a devolução do pagamento.

Entre no Moodle para consultar o histórico e as respostas.
{$a->url}';
$string['moneyreturned'] = 'Devolução confirmada pelo Mercado Pago';
$string['moneybody'] = 'O Mercado Pago confirmou o estorno do pagamento associado ao protocolo {$a->protocol}. A data de crédito depende do meio de pagamento.

Consulte o protocolo no Moodle.
{$a->url}';
$string['viewcase'] = 'Consultar protocolo';
$string['noticefailed'] = 'Falha ao registrar a notificação de estorno.';
$string['backtolist'] = 'Voltar à lista de pagamentos';
