# Checkout Pro 1.1.2-rc.4 · Homologação

A RC4 (build `2026123101`) altera somente o método de inscrição. Use o [bloco 0.3.1-rc.3](https://github.com/profandersonrodrigues/moodle-block_mpaccess/releases/tag/v0.3.1-rc.3) existente. As tabelas não mudaram em relação à RC3.

## O que mudou

Novas preferências recebem `notification_url` com `enrolid` e `source_news=webhooks`, conforme orientação do suporte do Mercado Pago. A mudança não altera preferências já emitidas, inclusive as reutilizadas. Não confie no parâmetro como prova da origem do evento. Mantenha a assinatura obrigatória e a consulta autenticada ao pagamento.

## Atualização e teste

1. Faça backup de código, dados e banco. Use um Moodle isolado e o ZIP instalável da pré-versão. Confira a soma SHA-256. Consulte os [manuais](manuais/README.md).
2. Mantenha **Permitir novas vendas** desmarcada. Em homologação, o método precisa estar habilitado para receber webhooks de compras anteriores. Confirme a política de suspensão e o vínculo com a transação original.
3. Para a compra de teste já realizada, o suporte informou que a devolução por POST não está disponível nesse cenário. Use somente o painel do vendedor de teste, em Atividade → Detalhe do pagamento → Devolver dinheiro, se disponível. Não use uma conta real.
4. Confirme `refunded` em `GET /v1/payments/{id}`, a entrega de `payment.updated` assinado, a suspensão e a perda de acesso sem avisos duplicados. Se a API confirmar a devolução sem entrega do evento, informe apenas ID e horário ao suporte em canal privado.
5. A devolução da compra antiga não comprova a entrega na nova URL. Essa validação exige uma preferência criada pela RC4 em homologação.

## Evidência em 31/12/2026

No Moodle 5.3.2 com PHP 8.3 e PostgreSQL 17, passaram 97 testes com 443 verificações. O ensaio com API simulada confirmou a URL na preferência, o bloqueio de novas vendas, a aprovação e a suspensão por estorno com as vendas pausadas. A consulta ao provedor ainda indicava pagamento aprovado sem devolução. A confirmação externa permanece pendente.
