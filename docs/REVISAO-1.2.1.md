# Revisão de segurança e regressão de 02/01/2027

Versões estáveis. A publicação não altera o Moodle de produção. O build 2027010200 identifica o Checkout Pro 1.2.1 e o bloco 1.0.1. O esquema de dados permanece inalterado. Esta é uma revisão interna de código e de testes de regressão, sem certificação independente.

## Controles e resultados

| Área | Comportamento verificado ou corrigido | Evidência |
| --- | --- | --- |
| Compra | A pausa global impede novas preferências. Antes de reutilizar uma oferta, o serviço confere a visibilidade e a permissão no curso oculto. | checkout_service_test |
| Retorno | O botão para visitantes encaminha ao login do Moodle com destino local definido pelo curso. A compra exige uma ação posterior com sessão válida. A página de retorno confere titularidade ou permissão. | plugin_test e revisão de checkout.php e return.php |
| Webhook | Com assinatura obrigatória, o processamento recusa mensagens sem validação. O código compara o identificador da consulta e da resposta e verifica instância, referência, moeda e valor antes da concessão. | webhook_handler_test e webhook_binding_test |
| Recusa | Duas notificações assinadas de recusa simulada em BRL geraram um aviso e nenhuma matrícula. | webhook_binding_test |
| Reversão | Uma tentativa diferente não substitui uma aprovação já vinculada. Uma aprovação tardia não reativa pagamento estornado. Devolução explicitamente parcial requer conferência. | payment_processor_test |
| Avisos | Falha de aceitação pelo Moodle gera tarefa por destinatário, com três tentativas e verificação de estado e permissões. A repetição de pendências ou estornos não deve repetir o aviso da mesma fase. Pagamento aprovado sem vaga orienta a não pagar novamente. | payment_processor_test |
| Privacidade | Erros de transporte e API passam a registrar operação e código disponível sem copiar o corpo da resposta ou a mensagem bruta. A fila não guarda o texto do aviso. | Revisão de api_client, payment_notifier e retry_notification |
| Atendimento | A equipe precisa da permissão do curso. O estudante acessa seu próprio protocolo. Os formulários verificam sessão e revisão. | requests_test e revisão de refunds.php |
| Sobreposição | Outro vínculo ativo mais longo evita avisar que todo o acesso terminará. O bloco consulta apenas o usuário e o curso atuais. | access_test |

## Execução isolada

PHP 8.3.36, PostgreSQL 17, dependências locais, contas fictícias e respostas simuladas do provedor. Em cada versão do Moodle (5.2.2 e 5.3.2), a execução conjunta de `enrol_mercadopagocpro_testsuite` e `block_mpaccess_testsuite` passou em 109 testes e 513 verificações. A sintaxe de 328 arquivos PHP foi conferida e os catálogos pt_BR passaram na conferência de chaves e parâmetros em relação ao inglês.

## Limites e acompanhamento

- #4 permanece aberta para criar uma conta de teste via Google, conferir o retorno ao curso e contar as mensagens nativas e do plugin. O teste local valida o botão, sem usar um provedor externo. O plugin delega o cadastro ao Moodle. A fila cobre falhas informadas pelo Moodle, sem garantia de entrega após a aceitação pelo servidor de e-mail. Não há aviso independente baseado apenas na expiração local de uma preferência.
- #7 permanece aberta para comprovar a recusa no Checkout Pro de teste, com estado confirmado pela API, webhook assinado, ausência de matrícula e aviso único. As respostas simuladas não comprovam o comportamento externo.
- A devolução financeira continua no painel do vendedor. Para uma resposta refunded sem valor devolvido nem indicação parcial, vale a política de reversão integral. Conferir manualmente valores e vínculos antes de encerrar o atendimento. Nenhuma devolução por API foi executada.
- #8 está coberta pelo [patch do bloco](https://github.com/profandersonrodrigues/moodle-block_mpaccess/pull/2). O aviso se limita ao vínculo atual. Não modifica os e-mails de vencimento do método.
- Antes da implantação, verificar os resultados da integração contínua, fazer backup, manter novas vendas pausadas durante a atualização e verificar o cron. Não houve compra, alteração de credenciais nem acesso à produção nesta revisão.
