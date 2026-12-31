# Checkout Pro 1.1.2-rc.4 · Homologação

A RC4 (build `2026123101`) do método de inscrição pode ser usada com o [bloco 0.3.1-rc.4](https://github.com/profandersonrodrigues/moodle-block_mpaccess/releases/tag/v0.3.1-rc.4). As tabelas não mudaram em relação à RC3.

## O que mudou

Novas preferências recebem `notification_url` com `enrolid` e `source_news=webhooks`, conforme orientação do suporte do Mercado Pago. A mudança não altera preferências já emitidas, inclusive as reutilizadas. Não confie no parâmetro como prova da origem do evento. Mantenha a assinatura obrigatória e a consulta autenticada ao pagamento.

## Atualização e teste

1. Faça backup de código, dados e banco. Use um Moodle isolado e o ZIP instalável da pré-versão. Confira a soma SHA-256. Consulte os [manuais](manuais/README.md).
2. Mantenha **Permitir novas vendas** desmarcada. Em homologação, o método precisa estar habilitado para receber webhooks de compras anteriores. Confirme a política de suspensão e o vínculo com a transação original.
3. Para a compra de teste já realizada, o suporte informou que a devolução por POST não está disponível nesse cenário. Use somente o painel do vendedor de teste, em Atividade → Detalhe do pagamento → Devolver dinheiro, se disponível. Não use uma conta real.
4. Confirme `refunded` em `GET /v1/payments/{id}`, a entrega de `payment.updated` assinado, a suspensão e a perda de acesso sem avisos duplicados. Se a API confirmar a devolução sem entrega do evento, informe apenas ID e horário ao suporte em canal privado.
5. Use uma preferência nova da RC4 para verificar a entrega de `payment.created` e a matrícula automática.

## Evidência em 31/12/2026

No Moodle 5.3.2 com PHP 8.3 e PostgreSQL 17, passaram 97 testes com 443 verificações. O ensaio com API simulada confirmou a URL na preferência, o bloqueio de novas vendas, a aprovação e a suspensão por estorno com as vendas pausadas.

Em 31/12/2026, o vendedor de teste devolveu integralmente R$ 100,00 ao comprador fictício pelo painel do Mercado Pago. A API confirmou uma única devolução aprovada às 13h02min51s (Brasília), pagamento `refunded` e R$ 100,00 devolvidos. A compra original usou um cartão de teste e gerou matrícula de 30 dias. O suporte informou que o POST de devolução não estava disponível para esse cenário de teste após o HTTP 401, causa 7.

Na cópia de homologação com o método RC4 ativo e novas vendas bloqueadas, três eventos distintos `payment.updated` passaram pela validação de assinatura e foram processados com HTTP 200 às 13h02min53s, 13h02min57s e 13h04min57s. Todos correspondiam ao mesmo pagamento, instância e transação. O Moodle registrou uma reversão, uma atualização de matrícula e uma remoção de papel. A matrícula passou de ativa a suspensa, sem acesso ativo nem papel atribuído por essa instância. Não houve conciliação ou suspensão manual.

Também houve doze notificações com assinatura inválida até o encerramento do ensaio, seis de cada tipo `payment` e `merchant_order`. Receberam HTTP 401 e não foram processadas. O envio externo de e-mail estava desligado. A preferência original foi criada antes da RC4.

## Nova compra e atendimento · 31/12/2026

Em 31/12/2026, no Moodle 5.3.2 isolado, o Checkout Pro RC4 gerou uma preferência de R$ 100,00 com `enrolid` e `source_news=webhooks`. A liberação de vendas ficou restrita ao processo que gerou a preferência. Antes do pagamento, a transação estava em `created` e o aluno não tinha matrícula. Uma requisição de controle sem assinatura recebeu HTTP 401 sem processamento.

O comprador usou saldo fictício. A API confirmou `approved`, BRL 100, comprador e vendedor de teste distintos e a referência da transação. O campo `live_mode` veio como `true` mesmo com essas contas de teste. Verifique as identidades e a origem das credenciais antes de reproduzir o ensaio.

Às 13h36min33s (Brasília), o Moodle recebeu `payment.created` com assinatura válida e respondeu HTTP 200. O processamento levou um segundo. Houve uma aprovação, uma matrícula ativa por 30 dias e uma atribuição de papel de estudante no curso. A verificação de acesso ativo retornou verdadeiro, sem intervenção manual.

No [detalhe do protocolo](manuais/estornos.md), **Abrir pagamento no Mercado Pago** pesquisa a venda em reais na conta vendedora. Somente a equipe autorizada no curso recebe o link. Abrir a pesquisa não executa uma devolução. A suíte local conjunta passou com 98 testes e 454 verificações. Nenhuma atualização foi aplicada à produção.

### Estorno da mesma compra pela conta vendedora

O bloco foi atualizado para a RC4 na cópia isolada antes de abrir o protocolo. Testamos uma cópia local do botão gerado pelo painel da equipe. A pesquisa do Mercado Pago preservou o número da venda após a autenticação do vendedor de teste. Abrir o protocolo e consultar a venda manteve a matrícula ativa.

A equipe confirmou a devolução no painel do vendedor. A API registrou uma única devolução aprovada de R$ 100,00 às 13h43min20s (Brasília) e o pagamento passou a `refunded`. O primeiro `payment.updated` assinado chegou às 13h43min21s e foi processado em um segundo. O Moodle respondeu HTTP 200.

As notificações subsequentes não duplicaram a reversão. O Moodle registrou uma reversão, uma atualização de matrícula e uma remoção do papel de estudante. A única matrícula ficou suspensa e a consulta de acesso ativo retornou falso, sem conciliação manual. O protocolo continuou aberto para atendimento. A opção **Permitir novas vendas** foi conferida em produção e permaneceu desmarcada. O teste usou o painel do vendedor e não validou o POST de devolução pela API.
