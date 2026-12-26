# RC1 para homologação

| Componente | Versão | Build Moodle | Destino no Moodle 5 |
| --- | --- | --- | --- |
| Mercado Pago Checkout Pro | 1.1.2-rc.1 | 2026122600 | `public/enrol/mercadopagocpro` |
| Meu acesso ao curso | 0.3.1-rc.1 | 2026122600 | `public/blocks/mpaccess` |

O bloco é opcional e mantém a dependência mínima do plugin de matrícula no build 2026091801. Para esta homologação, use o par RC1. As candidatas substituem os builds 2026091801 e 2026122402 sem mudanças de esquema. Versões mais antigas podem executar migrações anteriores.

## Instalar ou atualizar

1. Use um Moodle isolado 5.2.2 ou 5.3.2. Faça backup consistente do banco, código e moodledata. Restrinja as saídas de e-mail aos endereços de teste.
2. Confira os ZIPs com os respectivos arquivos SHA-256. Para gerar ambos a partir do commit da RC1, execute `python3 .github/package.py dist` e `(cd dist && shasum -a 256 -c SHA256SUMS)`.
3. Em manutenção, substitua primeiro a pasta da matrícula pelo conteúdo do ZIP correspondente. Conclua a atualização em Administração do site → Notificações. Repita para o bloco. Não desinstale os componentes para atualizar. Confira se cada pasta contém diretamente o arquivo `version.php`.
4. Limpe os caches, confira os dois builds, o cron e as [permissões por curso](ACESSO-E-AVISOS.md). Confira as transações e o histórico de protocolos existentes. Saia da manutenção para testar.
5. Se precisar reverter, restaure juntos o código, o banco e o moodledata do backup. Evite instalar um build menor sobre um maior.

## Critérios antes da publicação estável

- Conferir compra de teste, assinatura do webhook, matrícula única, período de acesso e notificações.
- Conferir protocolo, histórico e isolamento por curso. Designar uma pessoa autorizada para o atendimento. Encerrar o pedido no bloco não devolve dinheiro.
- Resolver o HTTP 401, causa 7, no estorno de teste. Validar a devolução no provedor, o evento assinado `payment.updated`, o estado `refunded`, a suspensão automática e a reentrega sem duplicações. Seguir o [roteiro de homologação](HOMOLOGACAO-CHECKOUT.md). A simulação local não conclui essa etapa.
