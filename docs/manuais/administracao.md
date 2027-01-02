# 03 · Administração e suporte técnico

**Objetivo** — conferir se o estado financeiro, a matrícula e o protocolo contam a mesma história. Cada um tem fonte própria. Use o Mercado Pago para conferir a operação financeira, o Moodle para verificar o acesso e o bloco para acompanhar o atendimento.

## Avisos de pagamento na versão 1.2.1

O cron pode repetir até três vezes o envio de um aviso recusado pelo serviço de mensagens do Moodle. A tarefa confere o destinatário, as permissões e o estado atual do pagamento. Confira as tarefas avulsas e os registros do servidor de e-mail. A aceitação pelo Moodle não comprova entrega na caixa postal. O mecanismo não detecta devoluções posteriores do servidor SMTP.

O Moodle cuida da criação de contas e do login por Google. O plugin não envia um segundo aviso de criação de conta. A mensagem de boas-vindas ao curso é independente da confirmação de pagamento. Desative a mensagem de boas-vindas da instância se quiser apenas a confirmação. O retorno após login abre o curso e não inicia uma compra automaticamente.

## Conferir uma transação

1. No curso, abra Participantes → Métodos de inscrição. Na instância correta, use o ícone de relatório **Transações do Mercado Pago**. A lista de participantes também pode oferecer uma ação de relatório individual.
2. Filtre por **Estado do pagamento**. Compare usuário, curso, instância, moeda, valor e identificador do pagamento com a operação esperada. Use as linhas da tabela para conferir o caso. O resumo agrupa por estado no curso ou na instância e pode incluir outras pessoas e moedas.
3. Em Participantes, confira situação da matrícula, método, papel, grupo e datas. Uma matrícula manual ou outra compra pode manter o acesso. Confira os vínculos separadamente.
4. Se o provedor já mudou de estado e a tabela estiver desatualizada, peça a uma pessoa autorizada que use **Conferir novamente no Mercado Pago** na linha correta. A ação consulta a API e pode atualizar a matrícula e disparar mensagens. Ela não solicita devolução.
5. Reabra a transação, confira a matrícula e registre o resultado no canal interno. Se ainda não houver identificador de pagamento nem de ordem, a conferência manual pode não ter o que consultar. Investigue a chegada da notificação antes de pedir outra compra.

### Acesso por função

| Tarefa | Permissão no contexto do curso |
| --- | --- |
| Configurar a instância | `enrol/mercadopagocpro:config` e permissões de gestão de métodos aplicáveis |
| Consultar o relatório | `enrol/mercadopagocpro:viewtransactions` |
| Conferir uma transação pela API | Permissão de consulta e `enrol/mercadopagocpro:reconcile` |
| Atender protocolos | `block/mpaccess:managerefunds` |

Revise também permissões herdadas da categoria e do site. Para delegar somente o atendimento, siga o [manual de estornos](estornos.md). Limite exportações a quem precisa delas e armazene os relatórios conforme a política da instituição.

## Rotina de monitoramento

Em Administração do site → Servidor → Tarefas, confira as tarefas agendadas e avulsas, a última execução, a próxima e as falhas. Programe o [cron do Moodle](https://docs.moodle.org/502/en/Cron) a cada minuto. A tabela mostra os padrões do código. A administração local pode alterá-los.

| Tarefa | Frequência padrão | O que verificar |
| --- | --- | --- |
| `process_expirations` | A cada minuto | Processa expirações e chama a rotina de avisos. O horário de envio e a antecedência são configurados separadamente. |
| `retry_webhooks` | A cada 5 minutos | Reprocessa notificações elegíveis após falhas. Investigue assinaturas inválidas na origem. |
| `reconcile_payments` | A cada 10 minutos | Confere compras iniciadas, pendentes, em processamento, autorizadas ou em mediação, dentro dos limites de idade e tentativas. |
| `confirm_refunds` do bloco | A cada 5 minutos | Procura até 200 protocolos elegíveis por execução e agenda o aviso de devolução confirmada. |
| `cleanup_records` | Diariamente às 03h25 | Remove registros antigos elegíveis conforme a retenção. Não substitui backup nem gestão de privacidade. |
| `case_notice` do bloco | Sob demanda | Processa avisos por destinatário após abertura, resposta ou confirmação de devolução. |

**Pagamento aprovado anteriormente** — a conciliação periódica não revisita todas as aprovações. Se faltar um evento de estorno, confira o provedor e use a conferência manual quando disponível. Para demonstrar a suspensão automática por webhook, registre o resultado antes de qualquer intervenção manual.

## Diagnóstico por sintoma

| Sintoma | Próxima verificação |
| --- | --- |
| Método ausente ou indisponível | Confira primeiro **Permitir novas vendas** e depois a habilitação no site e curso, HTTPS, preço positivo, datas, vagas, credenciais e SDK. Teste com estudante ainda sem matrícula ativa por esse método. |
| Compra aprovada e curso fechado | Confira valor, moeda, referência, vagas e logs da transação. Inspecione o vínculo do usuário antes de criar uma matrícula manual ou sugerir novo pagamento. |
| Evento rejeitado com 401 | Confira origem da chave secreta, ambiente, relógio e preservação dos cabeçalhos no proxy. Diferencie esse erro de entrada do 401 devolvido pela API de estorno. |
| Bloco vazio | Verifique se ele foi adicionado à página do curso, se a gaveta está aberta e se o usuário tem acesso pago ativo. A equipe depende da permissão de atendimento. |
| Lembrete ausente | Confira término, antecedência, destinatários, hora configurada, fuso, cron e preferências. O aviso ao aluno depende das primeiras 24 horas da janela de envio. |
| Protocolo sem e-mail | Confira tarefas avulsas, conta ativa, papel no curso, canal de e-mail, SMTP, rejeições e spam. Agendamento não comprova entrega. |
| Estorno confirmado e acesso mantido | Confira a política da instância, outros pagamentos aprovados na mesma instância, outros métodos e se o Moodle recebeu a atualização. |

### Diagnóstico pela linha de comando

Na raiz do Moodle, com o usuário do serviço e a versão de PHP apropriada, consulte a ajuda e substitua `42` pelo número do curso.

```sh
php public/enrol/mercadopagocpro/cli/diagnose.php --help
php public/enrol/mercadopagocpro/cli/diagnose.php --courseid=42
```

As opções `--tryadd`, `--keep` e `--fixorphans` podem alterar dados. Não as use em uma consulta de rotina. Ao escalar um problema, informe versões, horário com fuso, etapa e erro sanitizado. Remova dados pessoais, credenciais, assinaturas e URLs privadas. Use um canal restrito para identificadores necessários ao atendimento.

## Após uma atualização

Repita uma compra fictícia, confira o relatório, o prazo, as preferências e a fila do bloco. Confirme que os links antigos dos protocolos continuam funcionando com a conta autorizada. Registre quaisquer diferenças e siga o [procedimento de restauração](instalacao.md) se necessário.
