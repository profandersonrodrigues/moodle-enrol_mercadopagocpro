# Checkout Pro e acesso ao curso

## Resultados com a API simulada

O teste test_checkout_approval_and_fast_refund usa a configuração de teste, um comprador fictício, uma preferência em BRL e webhooks assinados. A compra pendente não libera o curso. A aprovação libera 30 dias de acesso e gera uma confirmação para o comprador. A reentrega identificada do mesmo evento evita outra consulta. Um segundo evento payment.updated para o mesmo pagamento informa o estorno integral, suspende a matrícula e gera uma mensagem de reversão. A suspensão é a política escolhida para o teste.

O teste test_expiry_notification_for_student configura um aviso com sete dias de antecedência e verifica que duas execuções no mesmo dia geram um único aviso para o aluno. Os testes capturam mensagens internas do Moodle. Não comprovam entrega por SMTP ou chamada à API externa.

## Homologação externa parcial

A compra de teste em BRL foi aprovada e gerou matrícula de 30 dias. O evento assinado `payment.created` passou pela validação. O vendedor de teste retornou um pagamento com `live_mode=true`. A tentativa de devolução integral pela API retornou HTTP 401, causa 7, inclusive fora do Moodle. O suporte ainda não esclareceu a permissão para o teste.

O pedido interno do bloco e o aviso de devolução simulada não comprovam estorno no provedor. Para concluir, confirmar a devolução em ambiente de teste, conferir o evento assinado `payment.updated`, a transação `refunded` e a suspensão automática da matrícula configurada para esse fim. Repetir o evento e verificar que não há efeitos duplicados. Não usar credenciais de produção para contornar o erro.

## Roteiro para repetir o ensaio externo

1. Usar uma instalação isolada, com contas fictícias, domínio HTTPS acessível ao Mercado Pago e cron ativo. Conferir a URL de retorno e a notification_url produzida pelo plugin, incluindo o enrolid da instância. Não expor a cópia local de testes.
2. Configurar a aplicação Checkout Pro em [Suas integrações](https://www.mercadopago.com.br/developers/panel/app), com vendedor e comprador de teste distintos. Conferir a origem efetiva das credenciais, inclusive configurações de servidor e da instância. Manter a assinatura obrigatória. Não anexar segredos, URLs de pagamento ou dados pessoais aos registros de teste.
3. Com o ambiente de teste selecionado, criar a preferência de uma compra em BRL e abrir o checkout em sessão privada com o comprador de teste. Seguir o [roteiro de compras de teste](https://www.mercadopago.com.br/developers/pt/docs/checkout-pro-preferences/integration-test/test-purchases). Usar apenas cartões de teste. Verificar rejeição sem matrícula e aprovação com matrícula única, inclusive sem retorno do navegador.
4. Conferir [notificações](https://www.mercadopago.com.br/developers/pt/docs/checkout-pro-preferences/payment-notifications), assinatura, instância, referência, valor, moeda e status consultado na API. Validar recebimento da confirmação em caixa de teste. Solicitar o estorno integral somente do pagamento fictício identificado, se disponível no ambiente. Conferir o estado no provedor, a notificação de reversão e o acesso suspenso no Moodle.
5. No método de matrícula, configurar duração, destinatários incluindo aluno e antecedência. Salvar o horário de envio nas configurações do plugin e confirmar cron e preferências de e-mail. Ensaio sugerido com acesso de 30 dias e aviso sete dias antes. Registrar recebimento sem duplicidade e testar a expiração.
