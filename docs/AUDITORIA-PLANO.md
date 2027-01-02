# Auditoria e plano de entrega do Mercado Pago Checkout Pro

**Relatório histórico.** As decisões abaixo registram etapas anteriores ao piloto. Para a edição 1.2.0 com o bloco 1.0.0, consulte os [manuais atuais](manuais/README.md) e os [resultados do piloto](https://github.com/profandersonrodrigues/moodle-enrol_mercadopagocpro/issues/7). A publicação dos pacotes não autoriza a abertura de vendas.

## Homologação local de 23/12/2026

Moodle 5.2.2, PHP 8.3.36, PostgreSQL 16.16 isolado em Docker e PHPUnit 11.5.55. A suíte original passou com 80 testes, 251 asserções e nove avisos sobre anotações de cobertura. Migramos essas anotações para atributos. Resultado final local — 83 testes e 265 asserções, sem falhas ou avisos do PHPUnit.

O cenário com uma tentativa pendente antes da aprovada falhou na primeira execução. A correção prioriza a consulta de pagamentos antes das tentativas pendentes e recusadas quando o resumo informa esses estados. A consulta individual continua obrigatória. Os testes cobrem as duas ordenações e o caso em que o resumo indica aprovação e a consulta individual indica pendência. Ainda precisamos avaliar resumos incompletos, várias tentativas liquidadas e eventos de estorno fora de ordem.

No teste com webhook assinado e curso de R$ 100,00, R$ 99,99 não liberou acesso e R$ 100,00 liberou. A suíte também cobre assinatura inválida, ausente ou não verificável, referência divergente, moeda ausente ou incorreta, duplicidade de aprovação, reembolso e contestação.

Para reproduzir em ambiente descartável, seguir .github/workflows/phpunit.yml. O arquivo .github/moodle-config.php.dist destina-se ao banco temporário desse fluxo. Após instalar o plugin em public/enrol/mercadopagocpro e inicializar o PHPUnit, executar na raiz do Moodle:

```sh
vendor/bin/phpunit --testsuite enrol_mercadopagocpro_testsuite --fail-on-warning --fail-on-phpunit-deprecation
```

## Concorrência e atualização com dados existentes

**Resultado local — 30 de 30 pares aprovados.** Dez rodadas por cenário em Moodle 5.2.2, PHP 8.3 e PostgreSQL 16. Cada par usou dois processos PHP CLI independentes, com conexões próprias e PIDs distintos. Uma barreira na resposta simulada do SDK exige que ambos cheguem à consulta antes de liberar os pagamentos. As chamadas passam pelo manipulador de webhooks com assinatura obrigatória.

| Cenário por rodada | Resultado verificado |
|---|---|
| Dois compradores no mesmo curso | Duas matrículas ativas, uma por comprador, com os respectivos pagamentos |
| Dois compradores em cursos distintos | Duas matrículas ativas, cada uma na instância correta |
| Dois eventos do mesmo pagamento, criação e atualização | Uma única matrícula ativa, com duas notificações processadas |

Cada evento foi conferido na auditoria por identificador de requisição, assinatura válida, transação, instância, processamento e ausência de nova tentativa. Os eventos de criação e atualização têm ações diferentes para exercitar o processamento simultâneo sem depender da deduplicação do cache. Os testes não medem capacidade de carga, entrega de mensagens ou tráfego HTTP externo.

### Migração de 2026091800 para 2026091801

1. Instalamos o commit d144768 em uma cópia descartável com prefixo mpit_, envio de e-mail desativado e dados sintéticos em BRL.
2. Registramos uma compra aprovada, outra em aberto e três linhas de auditoria. Salvamos os registros anteriores à atualização.
3. Executamos admin/cli/upgrade.php com a versão candidata. A segunda execução informou que nenhuma atualização era necessária.
4. A comparação integral dos campos anteriores preservou duas transações, três notificações, uma matrícula e uma atribuição de papel. A nova coluna enrolid ficou nula nas três notificações antigas.
5. Ao reprocessar uma notificação com txnid, o pagamento confirmado concedeu acesso ao comprador correto. A notificação sem txnid e sem instância não chamou a API nem concedeu matrícula. Casos sem vínculo exigem conciliação.

A reprodução automatizada está em .github/integration.php e .github/workflows/phpunit.yml. O GitHub Actions executa uma rodada dos três cenários após a migração. O ensaio local repetiu a etapa parallel dez vezes com novas compras.

## Moodle 5.3.2 e restauração do banco

A configuração testada usa PHP 8.3.36 e PostgreSQL 17.12. O instalador do Moodle 5.3.2 recusou o PostgreSQL 16.16 por exigir a versão 17 ou superior. O ambiente 5.2.2 original permaneceu no PostgreSQL 16.

- Geramos um backup lógico com pg_dump em formato personalizado das tabelas mpit_ do site isolado. Restauramos com pg_restore em bancos novos no PostgreSQL 16 e 17. As 493 tabelas coincidiram em contagem e resumo do conteúdo ordenado, e as 492 sequências mantiveram seus valores e indicadores de uso.
- Usamos cópias de filedir e configurações separadas. Na restauração com o código 5.2.2 e na atualização do banco restaurado para 5.3.2, os conjuntos de 52 transações, 63 notificações e 52 matrículas tiveram o mesmo resumo SHA-256. Consultamos cada vínculo de pagamento e cada acesso ativo pelo Moodle.
- Na instalação limpa do PHPUnit em 5.3.2, passaram 83 testes e 265 asserções, incluindo privacidade. Na atualização do site, o verificador de esquema aprovou o banco e os três pares de processos independentes passaram novamente.
- Executamos diretamente as quatro tarefas agendadas registradas e habilitadas. A tarefa de reprocessamento liquidou uma notificação simulada e matriculou o comprador. Conferimos que o aluno não tinha permissões de configuração, gestão, conciliação ou consulta do relatório de transações. A execução não comprova a periodicidade do cron externo.
- A versão candidata declara suporte às séries 5.2 e 5.3, com mínimo 5.2.2. Os testes usaram 5.2.2 e 5.3.2. A classificação permanece alfa.

O fluxo automatizado usa PostgreSQL 17 para as duas versões. O script .github/verify-restore.sh é exclusivo para a base pequena e descartável da integração. Cria um banco novo e falha se o destino existir. A comparação integral em memória não é um procedimento de backup para produção. O ensaio local também cobriu a passagem do PostgreSQL 16 para o 17.

Continuam pendentes Behat, cron externo, validação de envio de comunicações e integração com contas de teste do Mercado Pago. Nenhum pagamento real foi processado.

## Ponto de partida antes da homologação

Na conversa “Moodle - Detalhes”, o objetivo era simplificar cadastro, compra e entrada no curso. A conversa mencionava outro plugin, de harregoces. Aqui o componente é enrol_mercadopagocpro, de Tentor & Associates. A conversa “Auditoria dos repositórios” registrou a prioridade de revisar a segurança. Os critérios técnicos abaixo seguem as quatro issues abertas no projeto atual.

- main e develop em d144768. A assinatura obrigatória e a comparação de valor e moeda já receberam correções. O version.php ainda declara v1.1.1 estável com o mesmo número da base importada. Essa identificação não comprova homologação das alterações.
- fix/secure-webhook-transaction-binding em 57f9bba. Oito commits adicionais, oito arquivos alterados. A versão v1.1.2-dev.1 é alfa, build 2026091801. A declaração de suporte cobre a série 5.2 a partir de 5.2.2.
- Verificação local de sintaxe com php -l em 307 arquivos rastreados, incluindo vendor, sem erros no PHP 8.3.36 e 8.5.12. git diff --check origin/main passou. O fluxo php-lint do GitHub verifica sintaxe em PHP 8.3 fora de vendor. PHPUnit no Moodle, Behat e pagamentos de teste não haviam sido executados nessa etapa.

## Achados da auditoria inicial

1. Em classes/local/payment_processor.php, process_merchant_order interrompe o laço no primeiro is_handled(). apply_enrolment_decision também devolve handled para pending. Um pedido com tentativa pendente seguida de aprovada pode terminar essa execução sem examinar a aprovação. Cenário reproduzido e corrigido para os estados descritos acima. O impacto no fluxo completo depende de outras notificações e da conciliação.
2. A branch consulta a API e usa external_reference e a instância para localizar a compra. tests/webhook_binding_test.php cobre dois pedidos abertos com uma notificação, referência desconhecida, outra instância, processamento adiado e merchant order. O primeiro cenário é sequencial. Testar também dois processos concorrentes e duplicatas.
3. A migração em db/upgrade.php acrescenta enrolid anulável à auditoria. Verificar eventos antigos sem instância antes de atualizar. Se faltar contexto confiável, registrar para conciliação sem escolher um comprador por aproximação.
4. settings.php usa ARS por padrão. Para a homologação brasileira, selecionar BRL explicitamente e verificar o valor na preferência, no pagamento e na transação local. Preservar a configuração de instalações existentes.

## Sequência de entrega

| Ordem | Trabalho | Evidência para avançar |
|---|---|---|
| 1 | Preparar Moodle 5.2.2 com PHP 8.3, banco isolado e PHPUnit. Rodar a suíte atual antes de corrigir o caso de múltiplas tentativas. | Registrar versão, commit e resultados. Incluir teste de regressão e automatizar a suíte no GitHub Actions. |
| 2 | [SEC-01](https://github.com/profandersonrodrigues/moodle-enrol_mercadopagocpro/issues/1) e [SEC-02](https://github.com/profandersonrodrigues/moodle-enrol_mercadopagocpro/issues/2) | Dois compradores no mesmo curso e em cursos distintos, eventos duplicados e fora de ordem. Apenas a compra correta libera acesso uma vez. Assinatura obrigatória ausente, inválida ou não verificável, moeda ausente ou errada e um centavo a menos não liberam acesso. Revisar SDK e arredondamento nas demais moedas. |
| 3 | [COMPAT-01](https://github.com/profandersonrodrigues/moodle-enrol_mercadopagocpro/issues/3) em Moodle 5.3 com PHP 8.3 | Instalação limpa e atualização de 2026091800 com dados de teste. Validar auditoria, permissões, privacidade, cron, tarefas adiadas e restauração do banco e código. Ampliar supported apenas após aprovação. |
| 4 | [UX-01](https://github.com/profandersonrodrigues/moodle-enrol_mercadopagocpro/issues/4) | Testar aluno novo e recorrente no celular e desktop, login Google com retorno ao curso, status do pedido e acesso. Uma comunicação por evento, sem duplicar mensagens nativas. Separar pagamento aprovado com falha de matrícula de acesso confirmado. Testar reenvio, recusa, expiração e estorno. |
| 5 | Ensaio de ponta a ponta e publicação | Usar contas de teste do Mercado Pago, webhook assinado, navegador fechado após compra, conciliação, reembolso e falha temporária da API. Conferir matrícula e mensagens. Registrar evidências sem credenciais ou dados pessoais. |

Abrir PR de correções para develop com os resultados. Manter a experiência do aluno em PR separado. Para promover a main, revisar versão, changelog, documentação em português, licença e atribuições. Gerar ZIP com pasta mercadopagocpro, testar reinstalação em ambiente limpo e ensaiar reversão com cópia consistente de código e banco. Monitorar pagamentos aprovados sem acesso e eventos adiados após a liberação.
