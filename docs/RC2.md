# RC2 para homologação

| Componente | Versão | Build Moodle | Destino no Moodle 5 |
| --- | --- | --- | --- |
| Mercado Pago Checkout Pro | 1.1.2-rc.2 | 2026122601 | `public/enrol/mercadopagocpro` |
| Meu acesso ao curso | 0.3.1-rc.2 | 2026122601 | `public/blocks/mpaccess` |

O bloco é opcional e mantém a dependência mínima do plugin de matrícula no build 2026091801. Para esta homologação, use o par RC2. As candidatas substituem as duas RC1 de build 2026122600 sem mudanças de esquema. Versões mais antigas podem executar migrações anteriores.

[Manuais em português do Brasil](manuais/README.md) · Instalação, configuração, administração, atendimento de estornos e guia do estudante.

## Instalar ou atualizar

1. Use um Moodle isolado 5.2.2 ou 5.3.2. Faça backup consistente do banco, código e moodledata. Restrinja as saídas de e-mail aos endereços de teste.
2. Confira os ZIPs com os respectivos arquivos SHA-256. Para gerar os pacotes separadamente, abra o repositório da matrícula e o [repositório do bloco](https://github.com/profandersonrodrigues/moodle-block_mpaccess). Em cada um, execute `python3 .github/package.py dist` e `(cd dist && shasum -a 256 -c SHA256SUMS)`.
3. Em manutenção, substitua primeiro a pasta da matrícula pelo conteúdo do ZIP correspondente. Conclua a atualização em Administração do site → Notificações. Repita para o bloco. Não desinstale os componentes para atualizar. Confira se cada pasta contém diretamente o arquivo `version.php`.
4. Limpe os caches, confira os dois builds, o cron e as [permissões por curso](ACESSO-E-AVISOS.md). Confira as transações e o histórico de protocolos existentes. Saia da manutenção para testar.
5. Se precisar reverter, restaure juntos o código, o banco e o moodledata do backup. Evite instalar um build menor sobre um maior.

## Verificação visual

No tema Boost, abra o curso e procure **Abrir gaveta de blocos** na lateral direita. Em celular, o botão pode ficar perto do canto inferior direito. Em **Meu acesso ao curso**, confira as datas e abra **Solicitar ou acompanhar estorno**. Escolha **Solicitar análise de estorno** junto ao pagamento correto. Depois de enviar, salve o link do protocolo. Use **Consultar protocolo** para acompanhar as respostas enquanto o bloco estiver disponível. Mesmo após o término do acesso, o link salvo permite consultar o histórico com a mesma conta.

Confira o resultado do pagamento em português e sem rolagem lateral nas larguras de 320, 390, 768 e 1366 px. Teste também a abertura do protocolo pelo teclado, o retorno à lista e a resposta pela equipe.

## Critérios antes da publicação estável

- Conferir compra de teste, assinatura do webhook, matrícula única, período de acesso e notificações.
- Conferir protocolo, histórico e isolamento por curso. Designar uma pessoa autorizada para o atendimento. Encerrar o pedido no bloco não devolve dinheiro.
- Resolver o HTTP 401, causa 7, no estorno de teste. Validar a devolução no provedor, o evento assinado `payment.updated`, o estado `refunded`, a suspensão automática e a reentrega sem duplicações. Seguir o [roteiro de homologação](HOMOLOGACAO-CHECKOUT.md). A simulação local não conclui essa etapa.
