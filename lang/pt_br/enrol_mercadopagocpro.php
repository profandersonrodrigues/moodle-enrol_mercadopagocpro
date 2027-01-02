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

Se o curso oferece o bloco “Meu acesso ao curso”, abra a gaveta de blocos para consultar o prazo ou solicitar um estorno. No celular, procure o botão “Abrir gaveta de blocos” à direita.

Identificador do pagamento no Mercado Pago — {$a->paymentid}';
$string['expirymessageenrolledsubject'] = 'Seu acesso ao curso está perto de vencer';
$string['expirymessageenrolledbody'] = 'Olá, {$a->user}!

Seu acesso ao curso “{$a->course}” termina em {$a->timeend}.

Em caso de dúvidas, entre em contato com {$a->enroller}.';
$string['messageprovider:payment_approved'] = 'Confirmação de pagamento';
$string['messageprovider:expiry_notification'] = 'Aviso de vencimento do acesso';
$string['accesstoken'] = 'Token de acesso';
$string['accesstoken_desc'] = 'Token usado no ambiente de produção para autenticar as chamadas à API. Para simular uma compra, use apenas a integração da conta de vendedor de teste. Confira a conta antes de prosseguir.';
$string['advancedpreference'] = 'Opções avançadas do Checkout Pro';
$string['allowinstancecredentials'] = 'Permitir credenciais por curso';
$string['allowinstancecredentials_desc'] = 'Cada instância de matrícula pode receber em uma conta diferente. As credenciais locais são criptografadas e ficam fora dos backups dos cursos.';
$string['allstatuses'] = 'Todos os estados';
$string['apimaxretries'] = 'Novas tentativas da API';
$string['apimaxretries_desc'] = 'Número de vezes que o SDK repete uma solicitação após uma falha.';
$string['apitimeout'] = 'Tempo limite de conexão com a API';
$string['apitimeout_desc'] = 'Tempo de espera em segundos para conectar a api.mercadopago.com.';
$string['assigngroup'] = 'Adicionar ao grupo';
$string['assigngroup_help'] = 'Após a aprovação do pagamento, o comprador entra neste grupo.';
$string['assignrole'] = 'Atribuir papel';
$string['autoreturn'] = 'Retorno automático';
$string['autoreturn_desc'] = 'Envia <code>auto_return=approved</code> para que o comprador volte ao Moodle após a aprovação.';
$string['binarymode'] = 'Modo binário';
$string['binarymode_desc'] = 'Permite apenas aprovação ou recusa do pagamento, sem estado pendente.';
$string['cachedef_ratelimit'] = 'Contadores de limite de requisições do webhook e do checkout';
$string['cachedef_webhookdedupe'] = 'Notificações recentes do webhook';
$string['categoryid'] = 'Categoria do item';
$string['categoryid_help'] = 'O campo <code>category_id</code> indica a categoria do item no Mercado Pago. Para cursos e treinamentos, use <code>learnings</code>.';
$string['checkoutratelimit'] = 'Limite de solicitações de pagamento';
$string['checkoutratelimit_desc'] = 'Número máximo de preferências de pagamento por usuário a cada minuto. Use 0 para desativar o limite.';
$string['cleanupafter'] = 'Prazo de retenção';
$string['cleanupafter_desc'] = 'Após esse prazo, o sistema exclui compras abandonadas e registros de webhooks processados. Transações que geraram pagamentos são mantidas.';
$string['connectseller'] = 'Conectar vendedor do Mercado Pago';
$string['cost'] = 'Valor da matrícula';
$string['cost_help'] = 'Preço do curso na moeda selecionada. Para habilitar o método, informe um valor maior que zero.';
$string['currency'] = 'Moeda';
$string['custommetadata'] = 'Metadados personalizados';
$string['custommetadata_desc'] = 'Informe um par <code>chave=valor</code> por linha. O campo <code>metadata</code> da preferência acompanha o pagamento e facilita a conciliação contábil. Não inclua dados pessoais.';
$string['custommetadata_help'] = 'Informe um par <code>chave=valor</code> por linha. As chaves passam para minúsculas e caracteres não alfanuméricos viram sublinhados. Os identificadores do site, curso, usuário e transação são enviados automaticamente.';
$string['debuglogging'] = 'Registro detalhado';
$string['debuglogging_desc'] = 'Registra cada chamada à API no log de erros do servidor, ocultando credenciais e dados pessoais. Mantenha desativado em produção devido ao volume de registros.';
$string['defaultinstallments'] = 'Parcelas pré-selecionadas';
$string['defaultinstallments_desc'] = 'Quantidade de parcelas selecionada inicialmente. Use 0 para deixar a escolha ao comprador.';
$string['defaultinstallments_help'] = 'Corresponde a <code>payment_methods.default_installments</code>. Não pode exceder o máximo de parcelas.';
$string['defaultpaymentmethodid'] = 'Meio de pagamento pré-selecionado';
$string['defaultpaymentmethodid_desc'] = 'Identificador do meio de pagamento selecionado inicialmente. Deixe em branco para não pré-selecionar.';
$string['defaultpaymentmethodid_help'] = 'Corresponde ao campo <code>payment_methods.default_payment_method_id</code> da preferência.';
$string['defaultrole'] = 'Papel padrão';
$string['defaultrole_desc'] = 'Papel atribuído a quem paga por este método.';
$string['deferwebhooks'] = 'Processar notificações em segundo plano';
$string['deferwebhooks_desc'] = 'Confirma o recebimento da notificação imediatamente e deixa a consulta ao Mercado Pago para uma tarefa em segundo plano.';
$string['deleteduser'] = 'Usuário excluído';
$string['enrolenddate'] = 'Data de término';
$string['enrolmentstate'] = 'Matrícula';
$string['enrolmentstate_active'] = 'Ativa';
$string['enrolmentstate_none'] = 'Sem matrícula';
$string['enrolmentstate_pending'] = 'Vaga reservada';
$string['enrolmentstate_suspended'] = 'Suspensa';
$string['enrolmentstate_unenrolled'] = 'Matrícula cancelada';
$string['enrolperiod'] = 'Duração da matrícula';
$string['enrolperiod_desc'] = 'Duração padrão do acesso adquirido. Use 0 para acesso sem prazo.';
$string['enrolperiod_help'] = 'A duração do acesso começa a contar a partir da aprovação do pagamento.';
$string['enrolstartdate'] = 'Data de início';
$string['environment'] = 'Ambiente';
$string['environment_desc'] = 'Seleciona o conjunto de credenciais. O checkout é o mesmo nos dois ambientes. Confira a conta à qual as credenciais pertencem antes de testar.';
$string['environment_production'] = 'Produção';
$string['environment_test'] = 'Teste';
$string['error:alreadyenrolled'] = 'Você já está matriculado neste curso por este método.';
$string['error:apicall'] = 'Falha na chamada ao Mercado Pago ({$a->operation}, HTTP {$a->status}).';
$string['error:costnotnumeric'] = 'Informe um número para o valor da matrícula.';
$string['error:costpositive'] = 'O valor da matrícula deve ser maior que zero.';
$string['error:coursefull'] = 'Todas as vagas deste método de matrícula foram preenchidas.';
$string['error:definstallmentsrange'] = 'A quantidade de parcelas pré-selecionada deve estar entre 0 e o máximo de parcelas.';
$string['error:enrolenddate'] = 'A data de término não pode ser anterior à data de início.';
$string['error:enrolmentclosed'] = 'As matrículas neste curso estão encerradas.';
$string['error:enrolmentnotopen'] = 'As matrículas neste curso ainda não começaram.';
$string['error:feenotnumeric'] = 'Informe um número para a comissão do marketplace.';
$string['error:feetoolarge'] = 'A comissão do marketplace deve ser menor que o valor da matrícula.';
$string['error:httpsrequired'] = 'O Mercado Pago exige HTTPS nos endereços de notificação e retorno.';
$string['error:installmentsrange'] = 'O máximo de parcelas deve estar entre 0 e 36.';
$string['error:instancedisabled'] = 'Este método de matrícula está desativado.';
$string['error:invalidmethodid'] = 'Use somente letras minúsculas, números e sublinhados nos identificadores dos meios de pagamento.';
$string['error:marketplacedisabled'] = 'A divisão de pagamentos está desativada neste site.';
$string['error:mustbeloggedin'] = 'Entre com sua conta de usuário para pagar pelo curso.';
$string['error:nocost'] = 'O valor deste método de matrícula ainda não foi definido.';
$string['error:nocredentials'] = 'Faltam as credenciais do Mercado Pago para este método de matrícula.';
$string['error:noinitpoint'] = 'O Mercado Pago não retornou o endereço para concluir o pagamento.';
$string['error:notavailable'] = 'Este método de matrícula está indisponível no momento. Entre em contato com a administração do curso.';
$string['error:oauthdenied'] = 'O vendedor do Mercado Pago não autorizou a conexão ({$a}).';
$string['error:oauthexchange'] = 'Não foi possível trocar o código de autorização pelo token do vendedor.';
$string['error:oauthincomplete'] = 'O Mercado Pago não retornou o código de autorização.';
$string['error:oauthstate'] = 'Não foi possível associar a resposta de autorização a uma solicitação válida. Reinicie a conexão.';
$string['error:preferencefailed'] = 'Não foi possível iniciar o pagamento no Mercado Pago. Tente novamente.';
$string['error:ratelimited'] = 'Houve muitas tentativas de pagamento em pouco tempo. Aguarde um minuto e tente novamente.';
$string['error:referencemismatch'] = 'A referência do pagamento não corresponde a esta transação.';
$string['error:sdkmissing'] = 'O SDK PHP do Mercado Pago está indisponível. Verifique a pasta vendor do plugin.';
$string['error:unknowntransaction'] = 'Esta transação não existe.';
$string['error:unsupportedcurrency'] = 'O Mercado Pago não aceita a moeda {$a} nos países atendidos por este plugin.';
$string['event:payment_approved'] = 'Pagamento aprovado';
$string['event:payment_reversed'] = 'Pagamento revertido';
$string['event:payment_updated'] = 'Estado do pagamento atualizado';
$string['event:preference_created'] = 'Preferência de pagamento criada';
$string['event:webhook_received'] = 'Notificação do Mercado Pago recebida';
$string['event:webhook_rejected'] = 'Notificação do Mercado Pago recusada';
$string['excludedpaymentmethods'] = 'Meios de pagamento excluídos';
$string['excludedpaymentmethods_desc'] = 'Separe por vírgulas os identificadores dos meios de pagamento que não serão oferecidos.';
$string['excludedpaymentmethods_help'] = 'Corresponde a <code>payment_methods.excluded_payment_methods</code>. Use os identificadores retornados por <code>GET /v1/payment_methods</code>.';
$string['excludedpaymenttypes'] = 'Tipos de pagamento excluídos';
$string['excludedpaymenttypes_desc'] = 'Selecione os tipos que não serão oferecidos. Consulte <code>GET /v1/payment_methods</code> para verificar os tipos da conta. Não é possível excluir o saldo do Mercado Pago.';
$string['excludedpaymenttypes_help'] = 'Corresponde ao campo <code>payment_methods.excluded_payment_types</code> da preferência.';
$string['expiredaction'] = 'Ação no vencimento da matrícula';
$string['expiredaction_desc'] = 'Escolha o que fazer quando o prazo de acesso pago terminar.';
$string['expirymessageenrollerbody'] = 'As matrículas pelo Mercado Pago no curso “{$a->course}” vencem em até {$a->threshold} para os seguintes usuários.

{$a->users}

Para ajustar o prazo, acesse {$a->extendurl}';
$string['expirymessageenrollersubject'] = 'Aviso de vencimento de matrículas pelo Mercado Pago';
$string['externalreference'] = 'Referência';
$string['installments'] = 'Máximo de parcelas';
$string['installments_desc'] = 'Maior quantidade de parcelas oferecida ao comprador. Use 0 para deixar a definição com o Mercado Pago.';
$string['installments_help'] = 'Corresponde ao campo <code>payment_methods.installments</code> da preferência.';
$string['installmentsavailable'] = 'Pagamento em até {$a} parcelas.';
$string['installmentsx'] = '({$a} parcelas)';
$string['instancecredentials'] = 'Credenciais deste curso';
$string['instancecredentials_desc'] = 'Deixe em branco para usar as credenciais do site. As credenciais informadas aqui são criptografadas e ficam fora dos backups do curso.';
$string['instancedescription'] = 'Descrição resumida';
$string['instancedescription_help'] = 'Aparece abaixo do nome do método na lista de métodos de matrícula para diferenciar as opções de preço.';
$string['integratorid'] = 'Identificador do integrador';
$string['integratorid_desc'] = 'Identificador opcional fornecido pelo Mercado Pago ao integrador.';
$string['itemdescription'] = 'Descrição do item';
$string['itemdescription_default'] = 'Matrícula em {$a}';
$string['itemdescription_help'] = 'O comprador verá esta descrição no Mercado Pago. Deixe em branco para usar o nome do curso.';
$string['keepcredentials'] = 'Manter as credenciais salvas';
$string['keepcredentials_help'] = 'Esta instância já possui credenciais próprias. Para removê-las e usar as do site, desmarque esta opção e salve com os campos vazios.';
$string['keepthisreference'] = 'Guarde a referência acima para informar ao suporte se precisar de ajuda.';
$string['lastupdate'] = 'Última atualização';
$string['marketplaceclientid'] = 'Identificador do cliente da aplicação';
$string['marketplaceclientid_desc'] = 'Número da aplicação do marketplace no Mercado Pago.';
$string['marketplaceclientsecret'] = 'Segredo do cliente da aplicação';
$string['marketplaceclientsecret_desc'] = 'Chave secreta do cliente da aplicação do marketplace no Mercado Pago.';
$string['marketplaceenabled'] = 'Habilitar divisão de pagamentos';
$string['marketplaceenabled_desc'] = 'Permite receber em uma conta de vendedor conectada e reservar uma comissão para o marketplace.';
$string['marketplacefee'] = 'Comissão do marketplace';
$string['marketplacefee_help'] = 'Valor da venda que fica com o marketplace, na moeda do curso. Deve ser menor que o preço da matrícula.';
$string['marketplacename'] = 'Identificador do marketplace';
$string['marketplacename_desc'] = 'Valor opcional enviado no campo <code>marketplace</code> da preferência.';
$string['maxenrolled'] = 'Máximo de participantes';
$string['maxenrolled_help'] = 'Quando o número de matrículas ativas por este método atingir o limite, novos pagamentos serão bloqueados. Use 0 para não limitar.';
$string['mercadopagocpro:config'] = 'Configurar instâncias de matrícula do Mercado Pago Checkout Pro';
$string['mercadopagocpro:manage'] = 'Gerenciar participantes matriculados';
$string['mercadopagocpro:reconcile'] = 'Conferir um pagamento na API do Mercado Pago';
$string['mercadopagocpro:unenrol'] = 'Cancelar matrículas no curso';
$string['mercadopagocpro:unenrolself'] = 'Cancelar a própria matrícula no curso';
$string['mercadopagocpro:viewtransactions'] = 'Consultar transações do Mercado Pago';
$string['message_payment_failed_body'] = 'Olá, {$a->fullname}!

O pagamento de {$a->amount} pelo curso “{$a->coursename}” não foi concluído ({$a->status}).

Confira o extrato antes de tentar novamente. Se houver cobrança, procure o suporte. Página do curso: {$a->courseurl}';
$string['message_payment_failed_subject'] = 'Pagamento não concluído • {$a->coursename}';
$string['message_payment_pending_body'] = 'Olá, {$a->fullname}!

O pagamento de {$a->amount} pelo curso “{$a->coursename}” ainda não foi creditado ({$a->status}). A matrícula será feita automaticamente quando o Mercado Pago confirmar o crédito.

Identificador do pagamento — {$a->paymentid}';
$string['message_payment_pending_subject'] = 'Pagamento pendente • {$a->coursename}';
$string['message_payment_reversed_body'] = 'Olá, {$a->fullname}!

O pagamento de {$a->amount} pelo curso “{$a->coursename}” foi revertido em {$a->date} ({$a->status}). Confira a situação do seu acesso no Moodle.

Em caso de dúvida, informe à administração do curso o identificador do pagamento {$a->paymentid}.';
$string['message_payment_reversed_subject'] = 'Pagamento revertido • {$a->coursename}';
$string['message_staffapproved_body'] = '{$a->fullname} pagou {$a->amount} pelo curso “{$a->coursename}” e recebeu a matrícula.

Identificador do pagamento — {$a->paymentid}
Data — {$a->date}';
$string['message_staffapproved_subject'] = 'Nova matrícula paga • {$a->coursename}';
$string['message_staffreversed_body'] = 'O pagamento de {$a->amount} feito por {$a->fullname} pelo curso “{$a->coursename}” foi revertido ({$a->status}).

Identificador do pagamento — {$a->paymentid}
Data — {$a->date}';
$string['message_staffreversed_subject'] = 'Pagamento revertido • {$a->coursename}';
$string['messageprovider:payment_failed'] = 'Pagamento não concluído no Mercado Pago';
$string['messageprovider:payment_pending'] = 'Pagamento pendente no Mercado Pago';
$string['messageprovider:payment_reversed'] = 'Pagamento revertido no Mercado Pago';
$string['messageprovider:teacher_notification'] = 'Atividade de pagamentos pelo Mercado Pago nos seus cursos';
$string['notifications'] = 'Enviar notificações';
$string['notifications_desc'] = 'Informa ao comprador o resultado do pagamento e avisa a equipe do curso sobre aprovações e reversões.';
$string['notifications_help'] = 'Cada pessoa pode desativar notificações específicas em suas preferências.';
$string['paybutton'] = 'Pagar com Mercado Pago';
$string['paymentbehaviour'] = 'Configuração do pagamento';
$string['paymentid'] = 'Identificador do pagamento';
$string['paymentmethod'] = 'Meio de pagamento';
$string['paymentresult'] = 'Resultado do pagamento';
$string['paymentstatus'] = 'Estado do pagamento';
$string['paymenttype_atm'] = 'Caixa eletrônico';
$string['paymenttype_bank_transfer'] = 'Transferência bancária';
$string['paymenttype_credit_card'] = 'Cartão de crédito';
$string['paymenttype_debit_card'] = 'Cartão de débito';
$string['paymenttype_prepaid_card'] = 'Cartão pré-pago';
$string['paymenttype_ticket'] = 'Boleto ou pagamento em dinheiro';
$string['pendingholding'] = 'Reservar vaga para pagamentos pendentes';
$string['pendingholding_desc'] = 'Cria uma matrícula suspensa quando o comprador gera um boleto ou inicia uma transferência e a ativa quando o pagamento é creditado.';
$string['pendingholding_help'] = 'A matrícula suspensa aparece na lista de participantes para acompanhamento pela equipe, mas não dá acesso ao curso.';
$string['pendingpaymentnotice'] = 'Você já tem um pagamento em processamento ({$a}). Sua matrícula será feita automaticamente após a confirmação do crédito.';
$string['platformid'] = 'Identificador da plataforma';
$string['platformid_desc'] = 'Identificador opcional fornecido pelo Mercado Pago à plataforma.';
$string['pluginname'] = 'Mercado Pago Checkout Pro (Tentor & Associates)';
$string['pluginname_desc'] = 'O estudante paga pelo curso no Mercado Pago e recebe a matrícula automaticamente após a confirmação do crédito.';
$string['preferenceexpiry'] = 'Validade da preferência de pagamento';
$string['preferenceexpiry_desc'] = 'Prazo de validade do link de pagamento. Use 0 para não enviar uma data de vencimento.';
$string['privacy:metadata:mercadopago'] = 'O processamento do pagamento exige o envio de alguns dados ao Mercado Pago.';
$string['privacy:metadata:mercadopago:email'] = 'E-mail usado pelo Mercado Pago para identificar o comprador.';
$string['privacy:metadata:mercadopago:external_reference'] = 'Referência interna que identifica a compra neste site.';
$string['privacy:metadata:mercadopago:firstname'] = 'Nome do comprador.';
$string['privacy:metadata:mercadopago:item'] = 'Nome e preço do curso adquirido.';
$string['privacy:metadata:mercadopago:lastname'] = 'Sobrenome do comprador.';
$string['privacy:metadata:mercadopago:metadata'] = 'Identificadores internos do site Moodle, curso, usuário e transação.';
$string['privacy:metadata:txn'] = 'Informações sobre pagamentos feitos pelo Mercado Pago Checkout Pro.';
$string['privacy:metadata:txn:amount'] = 'Valor pago.';
$string['privacy:metadata:txn:courseid'] = 'Identificador do curso adquirido.';
$string['privacy:metadata:txn:currency'] = 'Moeda do pagamento.';
$string['privacy:metadata:txn:enrolmentstate'] = 'Situação da matrícula gerada pelo pagamento.';
$string['privacy:metadata:txn:externalreference'] = 'Referência enviada pelo site ao Mercado Pago para identificar a compra.';
$string['privacy:metadata:txn:installments'] = 'Quantidade de parcelas escolhida.';
$string['privacy:metadata:txn:paymentid'] = 'Identificador do pagamento no Mercado Pago.';
$string['privacy:metadata:txn:paymentmethodid'] = 'Meio de pagamento utilizado.';
$string['privacy:metadata:txn:paymenttypeid'] = 'Tipo de pagamento, como cartão de crédito.';
$string['privacy:metadata:txn:preferenceid'] = 'Identificador da preferência de pagamento no Mercado Pago.';
$string['privacy:metadata:txn:status'] = 'Estado do pagamento.';
$string['privacy:metadata:txn:statusdetail'] = 'Motivo detalhado informado pelo Mercado Pago para o estado do pagamento.';
$string['privacy:metadata:txn:timeapproved'] = 'Data e hora da aprovação do pagamento.';
$string['privacy:metadata:txn:timecreated'] = 'Data e hora de início da compra.';
$string['privacy:metadata:txn:userid'] = 'Identificador do usuário que fez o pagamento.';
$string['privacy:metadata:wh'] = 'Registro de auditoria das notificações enviadas pelo Mercado Pago.';
$string['privacy:metadata:wh:action'] = 'Ação informada na notificação, como a atualização de um pagamento.';
$string['privacy:metadata:wh:dataid'] = 'Identificador do recurso do Mercado Pago associado à notificação.';
$string['privacy:metadata:wh:errormessage'] = 'Erro registrado quando não foi possível processar a notificação.';
$string['privacy:metadata:wh:notificationid'] = 'Identificador atribuído pelo Mercado Pago à notificação.';
$string['privacy:metadata:wh:payload'] = 'Conteúdo da notificação com os dados de contato e de cartão do pagador ocultados.';
$string['privacy:metadata:wh:requestid'] = 'Identificador da requisição enviado pelo Mercado Pago com a notificação.';
$string['privacy:metadata:wh:signaturestatus'] = 'Resultado da verificação da assinatura da notificação.';
$string['privacy:metadata:wh:timecreated'] = 'Data e hora de recebimento da notificação.';
$string['privacy:metadata:wh:txnid'] = 'Pagamento associado à notificação.';
$string['privacy:metadata:wh:type'] = 'Tipo de notificação, como pagamento.';
$string['publickey'] = 'Chave pública';
$string['publickey_desc'] = 'Chave pública usada no ambiente de produção.';
$string['reconcilemaxage'] = 'Prazo máximo de conciliação';
$string['reconcilemaxage_desc'] = 'Interrompe a conferência de transações mais antigas que este prazo.';
$string['reconcilemaxattempts'] = 'Limite de tentativas de conciliação';
$string['reconcilemaxattempts_desc'] = 'Interrompe as consultas à API após este número de tentativas por transação.';
$string['reconcilenow'] = 'Conferir novamente no Mercado Pago';
$string['reconcileresult'] = 'Conferência concluída — {$a}';
$string['reconnectseller'] = 'Reconectar vendedor do Mercado Pago';
$string['redirectnotice'] = 'Você será direcionado ao Mercado Pago para concluir o pagamento e depois voltará ao Moodle.';
$string['requiresignature'] = 'Exigir assinatura válida';
$string['requiresignature_desc'] = 'Recusa notificações cujo cabeçalho <code>x-signature</code> não possa ser validado. Mantenha a verificação ativa em produção.';
$string['result_approved_body'] = 'Seu pagamento foi confirmado e você já pode acessar o curso.';
$string['result_approved_title'] = 'Pagamento aprovado';
$string['result_pending_body'] = 'O Mercado Pago ainda não confirmou o crédito. Sua matrícula será feita automaticamente após a confirmação.';
$string['result_pending_title'] = 'Pagamento pendente';
$string['result_rejected_body'] = 'O pagamento não foi concluído e a matrícula não foi criada. Você pode tentar novamente na página de matrícula.';
$string['result_rejected_title'] = 'Pagamento não concluído';
$string['result_review_body'] = 'A matrícula depende da confirmação do pagamento. Confira o estado abaixo e procure a equipe do curso se precisar de ajuda.';
$string['result_review_title'] = 'Pagamento em análise';
$string['result_unknown_body'] = 'O Mercado Pago ainda não informou um pagamento para esta compra. Confira o estado antes de tentar novamente.';
$string['result_unknown_title'] = 'Pagamento não iniciado';
$string['reversalaction'] = 'Ação em caso de estorno ou contestação';
$string['reversalaction_desc'] = 'Escolha o que fazer com a matrícula em caso de devolução, cancelamento ou contestação do pagamento.';
$string['reversalaction_help'] = 'A matrícula só é alterada se não houver outro pagamento aprovado que garanta o acesso do mesmo usuário ao curso.';
$string['reversalkeep'] = 'Manter a matrícula';
$string['reversalsuspend'] = 'Suspender a matrícula e remover o papel';
$string['reversalunenrol'] = 'Cancelar a matrícula';
$string['sdkversion'] = 'SDK PHP do Mercado Pago detectado na versão {$a}.';
$string['sellerconnected'] = 'O vendedor {$a} do Mercado Pago foi conectado a este método de matrícula.';
$string['sellerconnection'] = 'Conta do vendedor';
$string['sellerid'] = 'Identificador do vendedor';
$string['sellerid_help'] = 'Identificador do usuário do Mercado Pago que recebe os pagamentos deste curso.';
$string['sendcoursewelcomemessage'] = 'Enviar mensagem de boas-vindas ao curso';
$string['sendcoursewelcomemessage_desc'] = 'Define se novas instâncias de matrícula enviam uma mensagem de boas-vindas.';
$string['sendcoursewelcomemessage_help'] = 'A mensagem é enviada uma única vez, quando o pagamento é aprovado e a matrícula fica ativa. Não é enviada para pagamentos pendentes nem repetida após o restabelecimento de um pagamento revertido. Matrículas pagas não usam responsável por chave de inscrição.';
$string['settings_behaviour'] = 'Configurações de matrícula';
$string['settings_credentials'] = 'Credenciais do Mercado Pago';
$string['settings_credentials_desc'] = 'Consulte <em>Suas integrações</em> no painel de desenvolvedores. Credenciais definidas em config.php por <code>$CFG->enrol_mercadopagocpro</code> ou nas variáveis <code>MERCADOPAGOCPRO_ACCESS_TOKEN</code>, <code>MERCADOPAGOCPRO_PUBLIC_KEY</code> e <code>MERCADOPAGOCPRO_WEBHOOK_SECRET</code> têm prioridade sobre os valores salvos aqui.<br><br><strong>Para testar sem dinheiro real</strong>, use uma integração criada na conta de vendedor de teste. Entre como comprador de teste com outra conta e use um cartão de teste. Confira ambas as contas antes de prosseguir. Selecionar o ambiente de teste, por si só, não garante que a compra seja fictícia.';
$string['settings_diagnostics'] = 'Diagnóstico e desempenho';
$string['settings_marketplace'] = 'Divisão de pagamentos (marketplace)';
$string['settings_marketplace_desc'] = 'O marketplace pode receber uma comissão por venda. Antes de conectar vendedores, registre <code>{$a->redirecturi}</code> como endereço de redirecionamento da aplicação no Mercado Pago.';
$string['settings_preference'] = 'Preferência do Checkout Pro';
$string['settings_preference_desc'] = 'Valores padrão de cada preferência de pagamento criada pelo plugin. Alguns podem ser ajustados por curso.';
$string['settings_webhooks'] = 'Webhooks';
$string['settings_webhooks_desc'] = 'O Mercado Pago assina as notificações com a chave secreta da aplicação. Mantenha a verificação ativa em produção.';
$string['signaturetolerance'] = 'Tolerância de horário da assinatura';
$string['signaturetolerance_desc'] = 'Diferença máxima em segundos entre a hora da assinatura e o relógio do servidor. Use 0 para ignorar esta verificação de horário.';
$string['splitenabled'] = 'Dividir pagamentos deste curso';
$string['splitenabled_help'] = 'A preferência usa o token de acesso do vendedor conectado e inclui a comissão no campo <code>marketplace_fee</code>.';
$string['splitpayments'] = 'Divisão de pagamentos (marketplace)';
$string['statementdescriptor'] = 'Identificação na fatura';
$string['statementdescriptor_desc'] = 'Texto exibido na fatura do cartão do comprador. Use até 22 caracteres, apenas letras, números e espaços.';
$string['status'] = 'Permitir matrículas pelo Mercado Pago';
$string['status_approved'] = 'Aprovado';
$string['status_authorized'] = 'Autorizado';
$string['status_cancelled'] = 'Cancelado';
$string['status_charged_back'] = 'Pagamento contestado e revertido';
$string['status_created'] = 'Compra iniciada';
$string['status_desc'] = 'Define se novas instâncias ficam habilitadas por padrão.';
$string['status_help'] = 'Ao desativar o método, novos pagamentos deixam de ser aceitos. As matrículas existentes são mantidas.';
$string['status_in_mediation'] = 'Em mediação';
$string['status_in_process'] = 'Em processamento';
$string['status_pending'] = 'Pendente';
$string['status_refunded'] = 'Estornado';
$string['status_rejected'] = 'Recusado';
$string['status_unknown'] = 'Desconhecido ({$a})';
$string['task:cleanup_records'] = 'Limpar registros do Mercado Pago';
$string['task:process_expirations'] = 'Processar vencimentos de matrículas pelo Mercado Pago';
$string['task:reconcile_payments'] = 'Conciliar pagamentos do Mercado Pago';
$string['task:retry_webhooks'] = 'Reprocessar notificações do Mercado Pago';
$string['testaccesstoken'] = 'Token de acesso de teste';
$string['testaccesstoken_desc'] = 'Token usado no ambiente de teste. Para testar a compra completa, use uma integração criada na conta do vendedor de teste e um comprador de teste distinto.';
$string['testmode'] = 'Teste';
$string['testmodenotice'] = 'Este site usa credenciais de teste. Para simular uma compra sem movimentar dinheiro real, confirme que a conta do vendedor também é de teste.';
$string['testpublickey'] = 'Chave pública de teste';
$string['testwebhooksecret'] = 'Chave secreta do webhook de teste';
$string['transactions'] = 'Transações do Mercado Pago';
$string['usesitedefault'] = 'Usar o padrão do site';
$string['walletpurchase'] = 'Exigir conta no Mercado Pago';
$string['walletpurchase_desc'] = 'Envia <code>purpose=wallet_purchase</code>. O comprador deve entrar na conta do Mercado Pago para usar o saldo ou cartões salvos. Essa opção exclui pagamentos sem conta, boletos e transferências. Desative para aceitar cartão sem login no Mercado Pago.';
$string['webhookratelimit'] = 'Limite de notificações do webhook';
$string['webhookratelimit_desc'] = 'Quantidade máxima de notificações por minuto de cada endereço remoto. Use 0 para desativar o limite.';
$string['webhooksecret'] = 'Chave secreta do webhook';
$string['webhooksecret_desc'] = 'Chave de assinatura exibida na configuração do webhook em <em>Suas integrações</em>. Sem ela, não é possível validar as notificações recebidas.';
$string['webhookurl_desc'] = 'Configure este endereço como destino do webhook na aplicação do Mercado Pago — <code>{$a}</code>';
$string['salesenabled'] = 'Permitir novas vendas';
$string['salesenabled_desc'] = 'Desmarque para impedir novos pagamentos e a retomada de checkouts pelo Moodle em todos os cursos. Links já emitidos pelo Mercado Pago podem continuar válidos. Mantenha o método ativo para processar pagamentos anteriores e preservar o acesso.';
$string['error:salespaused'] = 'As vendas estão pausadas. Se já pagou, não refaça o pagamento.';

$string['message_payment_review_subject'] = 'Pagamento aprovado, matrícula em análise';
$string['message_payment_review_body'] = 'O pagamento {$a->paymentid} pelo curso {$a->coursename} foi aprovado. A matrícula precisa de análise. Não pague novamente. Procure o suporte do curso.';
