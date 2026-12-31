# Checkout Pro e acesso ao curso

## Resultados com a API simulada

O teste test_checkout_approval_and_fast_refund usa a configuração de teste, um comprador fictício, uma preferência em BRL e webhooks assinados. A compra pendente não libera o curso. A aprovação libera 30 dias de acesso e gera uma confirmação para o comprador. A reentrega identificada do mesmo evento evita outra consulta. Um segundo evento payment.updated para o mesmo pagamento informa o estorno integral, suspende a matrícula e gera uma mensagem de reversão. A suspensão é a política escolhida para o teste.

O teste test_expiry_notification_for_student configura um aviso com sete dias de antecedência e verifica que duas execuções no mesmo dia geram um único aviso para o aluno. Os testes capturam mensagens internas do Moodle. Não comprovam entrega por SMTP ou chamada à API externa.

## Devolução pelo painel e suspensão automática

Em 31/12/2026, o vendedor de teste devolveu integralmente R$ 100,00 ao comprador fictício pelo painel do Mercado Pago. A API confirmou uma única devolução aprovada às 13h02min51s (Brasília), pagamento `refunded` e R$ 100,00 devolvidos. A compra original usou um cartão de teste e gerou matrícula de 30 dias. O suporte informou que o POST de devolução não estava disponível para esse cenário de teste após o HTTP 401, causa 7.

Na cópia de homologação com o método RC4 ativo e novas vendas bloqueadas, três eventos distintos `payment.updated` passaram pela validação de assinatura e foram processados com HTTP 200 às 13h02min53s, 13h02min57s e 13h04min57s. Todos correspondiam ao mesmo pagamento, instância e transação. O Moodle registrou uma reversão, uma atualização de matrícula e uma remoção de papel. A matrícula passou de ativa a suspensa, sem acesso ativo nem papel atribuído por essa instância. Não houve conciliação ou suspensão manual.

Também houve doze notificações com assinatura inválida até o encerramento do ensaio, seis de cada tipo `payment` e `merchant_order`. Receberam HTTP 401 e não foram processadas. O envio externo de e-mail estava desligado. A preferência original foi criada antes da RC4.

## Nova compra com a RC4 e matrícula automática

Em 31/12/2026, no Moodle 5.3.2 isolado, o Checkout Pro RC4 gerou uma preferência de R$ 100,00 com `enrolid` e `source_news=webhooks`. A liberação de vendas ficou restrita ao processo que gerou a preferência. Antes do pagamento, a transação estava em `created` e o aluno não tinha matrícula. Uma requisição de controle sem assinatura recebeu HTTP 401 sem processamento.

O comprador usou saldo fictício. A API confirmou `approved`, BRL 100, comprador e vendedor de teste distintos e a referência da transação. O campo `live_mode` veio como `true` mesmo com essas contas de teste. Verifique as identidades e a origem das credenciais antes de reproduzir o ensaio.

Às 13h36min33s (Brasília), o Moodle recebeu `payment.created` com assinatura válida e respondeu HTTP 200. O processamento levou um segundo. Houve uma aprovação, uma matrícula ativa por 30 dias e uma atribuição de papel de estudante no curso. A verificação de acesso ativo retornou verdadeiro, sem intervenção manual.

### Estorno da mesma compra pela conta vendedora

O bloco foi atualizado para a RC4 na cópia isolada antes de abrir o protocolo. Testamos uma cópia local do botão gerado pelo painel da equipe. A pesquisa do Mercado Pago preservou o número da venda após a autenticação do vendedor de teste. Abrir o protocolo e consultar a venda manteve a matrícula ativa.

A equipe confirmou a devolução no painel do vendedor. A API registrou uma única devolução aprovada de R$ 100,00 às 13h43min20s (Brasília) e o pagamento passou a `refunded`. O primeiro `payment.updated` assinado chegou às 13h43min21s e foi processado em um segundo. O Moodle respondeu HTTP 200.

As notificações subsequentes não duplicaram a reversão. O Moodle registrou uma reversão, uma atualização de matrícula e uma remoção do papel de estudante. A única matrícula ficou suspensa e a consulta de acesso ativo retornou falso, sem conciliação manual. O protocolo continuou aberto para atendimento. A opção **Permitir novas vendas** foi conferida em produção e permaneceu desmarcada. O teste usou o painel do vendedor e não validou o POST de devolução pela API.

## Roteiro para repetir o ensaio externo

1. Usar uma instalação isolada, com contas fictícias, domínio HTTPS acessível ao Mercado Pago e cron ativo. Conferir a URL de retorno e a notification_url produzida pelo plugin, incluindo o `enrolid` da instância e `source_news=webhooks`. Não expor a cópia local de testes.
2. Configurar a aplicação Checkout Pro em [Suas integrações](https://www.mercadopago.com.br/developers/panel/app), com vendedor e comprador de teste distintos. Conferir a origem efetiva das credenciais, inclusive configurações de servidor e da instância. Manter a assinatura obrigatória. Não anexar segredos, URLs de pagamento ou dados pessoais aos registros de teste.
3. Com o ambiente de teste selecionado, criar a preferência de uma compra em BRL e abrir o checkout em sessão privada com o comprador de teste. Seguir o [roteiro de compras de teste](https://www.mercadopago.com.br/developers/pt/docs/checkout-pro-preferences/integration-test/test-purchases). Usar apenas cartões de teste. Verificar rejeição sem matrícula e aprovação com matrícula única, inclusive sem retorno do navegador.
4. Conferir [notificações](https://www.mercadopago.com.br/developers/pt/docs/checkout-pro-preferences/payment-notifications), assinatura, instância, referência, valor, moeda e status consultado na API. Validar recebimento da confirmação em caixa de teste. Solicitar o estorno integral somente do pagamento fictício identificado, se disponível no ambiente. Conferir o estado no provedor, a notificação de reversão e o acesso suspenso no Moodle.
5. No método de matrícula, configurar duração, destinatários incluindo aluno e antecedência. Salvar o horário de envio nas configurações do plugin e confirmar cron e preferências de e-mail. Ensaio sugerido com acesso de 30 dias e aviso sete dias antes. Registrar recebimento sem duplicidade e testar a expiração.
