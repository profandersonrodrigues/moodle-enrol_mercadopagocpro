# Checkout Pro 1.1.2-rc.4 · Homologação

A RC4 (build `2026123101`) do método de inscrição pode ser usada com o [bloco 0.3.1-rc.4](https://github.com/profandersonrodrigues/moodle-block_mpaccess/releases/tag/v0.3.1-rc.4). As tabelas não mudaram em relação à RC3.

## O que mudou

Novas preferências recebem `notification_url` com `enrolid` e `source_news=webhooks`, conforme orientação do suporte do Mercado Pago. A mudança não altera preferências já emitidas, inclusive as reutilizadas. Não confie no parâmetro como prova da origem do evento. Mantenha a assinatura obrigatória e a consulta autenticada ao pagamento.

## Atualização e teste

1. Faça backup de código, dados e banco. Use um Moodle isolado e o ZIP instalável da pré-versão. Confira a soma SHA-256. Consulte os [manuais](manuais/README.md).
2. Mantenha **Permitir novas vendas** desmarcada. Em homologação, o método precisa estar habilitado para receber webhooks de compras anteriores. Confirme a política de suspensão e o vínculo com a transação original.
3. Para a compra de teste já realizada, o suporte informou que a devolução por POST não está disponível nesse cenário. Use somente o painel do vendedor de teste, em Atividade → Detalhe do pagamento → Devolver dinheiro, se disponível. Não use uma conta real.
4. Confirme `refunded` em `GET /v1/payments/{id}`, a entrega de `payment.updated` assinado, a suspensão e a perda de acesso sem avisos duplicados. Se a API confirmar a devolução sem entrega do evento, informe apenas ID e horário ao suporte em canal privado.
5. A devolução da compra antiga não comprova a entrega na nova URL. Essa validação exige uma preferência criada pela RC4 em homologação.

## Evidência em 31/12/2026

No Moodle 5.3.2 com PHP 8.3 e PostgreSQL 17, passaram 97 testes com 443 verificações. O ensaio com API simulada confirmou a URL na preferência, o bloqueio de novas vendas, a aprovação e a suspensão por estorno com as vendas pausadas.

Em 31/12/2026, o vendedor de teste devolveu integralmente R$ 100,00 ao comprador fictício pelo painel do Mercado Pago. A API confirmou uma única devolução aprovada às 13h02min51s (Brasília), pagamento `refunded` e R$ 100,00 devolvidos. A compra original usou um cartão de teste e gerou matrícula de 30 dias. O suporte informou que o POST de devolução não estava disponível para esse cenário de teste após o HTTP 401, causa 7.

Na cópia de homologação com o método RC4 ativo e novas vendas bloqueadas, três eventos distintos `payment.updated` passaram pela validação de assinatura e foram processados com HTTP 200 às 13h02min53s, 13h02min57s e 13h04min57s. Todos correspondiam ao mesmo pagamento, instância e transação. O Moodle registrou uma reversão, uma atualização de matrícula e uma remoção de papel. A matrícula passou de ativa a suspensa, sem acesso ativo nem papel atribuído por essa instância. Não houve conciliação ou suspensão manual.

Também houve doze notificações com assinatura inválida até o encerramento do ensaio, seis de cada tipo `payment` e `merchant_order`. Receberam HTTP 401 e não foram processadas. O envio externo de e-mail estava desligado. A preferência original foi criada antes da RC4. A entrega externa com `source_news=webhooks` ainda requer uma preferência nova em ambiente isolado.

## Nova compra e atendimento · 31/12/2026

Em Moodle 5.3.2 isolado, a RC4 gerou uma nova preferência fictícia de R$ 100,00 com liberação restrita ao processo de teste. A consulta ao Mercado Pago confirmou o vendedor de teste e os dois parâmetros de notificação. A transação permanece em `created`, sem matrícula, enquanto aguarda a autenticação do comprador de teste. A aprovação e a entrega de um webhook assinado nessa URL ainda precisam ser verificadas.

No [detalhe do protocolo](manuais/estornos.md), **Abrir pagamento no Mercado Pago** pesquisa a venda em reais na conta vendedora. A busca foi conferida com a venda fictícia anterior. Somente a equipe autorizada no curso recebe o link. Abrir a pesquisa não executa uma devolução. A suíte local conjunta passou com 98 testes e 454 verificações. Nenhuma atualização foi aplicada à produção.
