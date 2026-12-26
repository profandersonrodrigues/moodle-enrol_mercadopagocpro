# Meu acesso ao curso

A confirmação de pagamento e os lembretes de vencimento funcionam sem o bloco. Os avisos de protocolos de estorno exigem o bloco a partir da versão 0.3.0 e o cron ativo. O bloco consulta o período de acesso registrado no Moodle e mantém um histórico próprio para solicitações de estorno a partir da versão 0.2.0.

[Manuais em português do Brasil](manuais/README.md) · Instalação, configuração, administração, atendimento de estornos e guia do estudante.

## Instalação no Moodle 5.2.2 e 5.3.2

1. Extraia o ZIP de matrícula conforme o [manual de instalação](manuais/instalacao.md). Confira a pasta `public/enrol/mercadopagocpro`.
2. Extraia o ZIP do bloco em `public/blocks/`. Confira a pasta `public/blocks/mpaccess`. Confira se `block_mpaccess.php` ficou diretamente nessa pasta.
3. Conclua a instalação em Administração do site → Notificações e limpe os caches. Instale o pacote Português (Brasil) para alunos que usam esse idioma.
4. No curso, ative a edição, abra a gaveta de blocos e adicione **Meu acesso ao curso**. O tema define a posição da gaveta.
5. Em Participantes → Métodos de inscrição, edite a instância do Mercado Pago. Configure a duração, habilite as notificações de pagamento e selecione o aviso de vencimento para o responsável e o participante. Para uma matrícula de 30 dias, por exemplo, use antecedência de 7 dias.

## O que o aluno recebe

- A confirmação da aprovação contém valor, curso, link, identificador da transação e período efetivo de acesso no fuso do destinatário.
- O Moodle envia um lembrete ao aluno ao entrar na janela configurada. A tarefa de expiração precisa rodar diariamente no horário configurado. O Moodle usa as primeiras 24 horas dessa janela para o envio ao aluno. Interrupções prolongadas do cron podem impedir a entrega.
- O bloco mostra o início e o término. Na janela do aviso, exibe os dias restantes, arredondados para cima. Nas últimas 24 horas, há um aviso específico. Sem aviso configurado, a contagem visual usa sete dias.
- Apenas matrículas ativas do próprio aluno por este método aparecem. Entre várias válidas, prevalece a sem prazo ou a que termina mais tarde. O bloco não aparece para matrículas futuras, vencidas ou suspensas.

## Verificação

Confira o cron, o servidor de saída e as preferências de mensagens do aluno. O Moodle permite desativar o canal de e-mail. O teste automatizado captura a confirmação e o lembrete no PHPMailer sem entrega externa. Para verificar o SMTP, use uma caixa controlada de homologação com destinatários restritos. Não desative a proteção contra envios externos em uma cópia de dados reais.

## Pacotes para homologação

O [bloco](https://github.com/profandersonrodrigues/moodle-block_mpaccess) e a [matrícula](https://github.com/profandersonrodrigues/moodle-enrol_mercadopagocpro) têm repositórios próprios. Com Python 3 e Git, execute em cada repositório para gerar o respectivo ZIP e a soma SHA-256.

```sh
python3 .github/package.py .homologacao/packages
cd .homologacao/packages
shasum -a 256 -c SHA256SUMS
```

No instalador de plugins do Moodle, carregue primeiro o ZIP de inscrição e conclua a instalação. Depois carregue o ZIP do bloco opcional. Cada arquivo contém uma única pasta, respectivamente `mercadopagocpro` e `mpaccess`. Se o plugin de matrícula já estiver instalado com o mesmo número de versão, use o procedimento de atualização de código do site e limpe os caches. O ZIP gerado automaticamente pelo GitHub para o código-fonte inclui o repositório inteiro e não é um pacote instalável.

### Entrega pela Hostinger no bloco 0.3.0

O servidor SMTP aceitou 16 mensagens fictícias. A consulta IMAP encontrou uma cópia de cada mensagem na caixa de entrada, oito para o perfil de estudante e oito para o de atendimento. O teste usou um único alias controlado para ambos os perfis. A confirmação financeira foi simulada. O ensaio não mede a entrega a outros provedores.

### Evidências da versão de desenvolvimento 66190f4

Uma instalação nova do Moodle 5.3.2 com PostgreSQL 17 carregou os dois ZIPs, o SDK do Mercado Pago e a contagem de sete dias do bloco. A verificação do esquema passou e a segunda execução de atualização não encontrou pendências.

O teste usou um evento de aprovação sintético e uma matrícula com seis dias e meio restantes. Um servidor SMTP restrito ao loopback, sem retransmissão, recebeu a confirmação e um lembrete para o mesmo aluno após duas execuções da rotina de vencimento. Foram conferidos destinatário, assuntos, período, link e contagem em português nas partes de texto e HTML. O teste não cobre autenticação SMTP do provedor externo, entrega em caixa pública, filtros de spam ou o estorno externo.

## Suporte a pedidos de estorno no bloco 0.1.1

Em Administração do site → Plugins → Blocos → Meu acesso ao curso, preencha **E-mail para pedidos de estorno** com um endereço institucional monitorado. A configuração vale para todos os cursos que usam o bloco. Deixe em branco para ocultar a opção.

O aluno com matrícula ativa pode selecionar **Pedir ajuda com um estorno**. O aplicativo de e-mail abre um rascunho com o número do curso e um pedido de orientação. O endereço também fica visível para copiar. O aluno revisa e envia a mensagem. O Moodle não registra um chamado, não solicita a devolução à API e não altera a matrícula por causa desse contato. O link não inclui dados do cartão, identificador da transação ou e-mail do aluno.

A equipe deve conferir o pedido no canal institucional, verificar a identidade do solicitante e localizar o pagamento antes de analisar a devolução. Nunca solicite senhas ou dados do cartão. A suspensão automática continua dependendo da confirmação do estorno pelo provedor e da ação configurada no método de matrícula. Mantenha um contato institucional fora do curso para quem já perdeu o acesso.

## Formulário de estorno no bloco 0.2.0

Atualize o bloco em `public/blocks/mpaccess` e conclua a atualização em Administração do site → Notificações. O Moodle cria a tabela de histórico. O formulário funciona independentemente do e-mail de suporte opcional.

### Estudante

1. No bloco, escolha **Solicitar ou acompanhar estorno**. Selecione o pagamento pela data, valor e número interno. Somente pagamentos aprovados com identificador do provedor podem iniciar um pedido.
2. Descreva o motivo em até 1.000 caracteres, evitando documentos, dados bancários e credenciais. Confirme o envio e guarde o protocolo MP e o link do histórico. Reenviar o formulário do mesmo pagamento recupera o protocolo existente.
3. Volte à página para ler as respostas e conferir o estado do pagamento. Mesmo com a matrícula suspensa, é possível entrar com a mesma conta pelo link salvo. Se precisar recuperar o link, acesse `/blocks/mpaccess/refunds.php?courseid=ID` no Moodle substituindo ID pelo número do curso. É necessário manter a conta Moodle ativa.

### Equipe

A permissão `block/mpaccess:managerefunds` no contexto do curso é concedida por padrão ao papel de gerente. Restrinja a atribuição à equipe responsável. Acesse **Atender solicitações de estorno** no bloco. Quem também possui permissão para consultar transações pode abrir o relatório do comprador a partir do protocolo.

Cada mudança exige uma resposta visível ao aluno. O pedido começa em **Solicitação recebida** e passa a **Em análise**. A equipe pode indeferir ou encaminhar para processamento. Um pedido encaminhado pode voltar à análise ou ser encerrado. Indeferimento e encerramento são finais. A equipe não pode avaliar o próprio pedido.

O histórico identifica as manifestações como estudante ou atendimento, com data e hora. A partir da versão 0.3.0, o bloco agenda avisos por e-mail. Registra no Moodle o curso, estudante, referência interna da transação, sequência, situação, texto e horário. A API de privacidade do Moodle permite a exportação e exclusão por contexto do curso.

O formulário organiza o atendimento. Ele não chama a API de devolução, não altera o pagamento e não suspende o acesso. O estado financeiro exibido corresponde à última atualização recebida pelo plugin de matrícula. Confira a devolução no provedor antes de comunicar a conclusão.

## Avisos de protocolos no bloco 0.3.0

Atualize o bloco, conclua a atualização em Administração do site → Notificações e mantenha o cron do Moodle em execução a cada minuto. Configure o SMTP de saída e confira as preferências de notificação. Os canais de e-mail para estudantes e atendimento estão habilitados por padrão e podem ser desativados nas preferências.

A abertura e cada mudança de etapa geram uma tarefa por destinatário. O estudante recebe o link do próprio pedido. Os usuários com a permissão de atendimento no curso recebem o link de gestão, inclusive quem registrou a resposta. A permissão é conferida novamente na execução. Quem abriu o pedido recebe apenas a mensagem de estudante. O endereço de suporte opcional do bloco serve para o link de contato manual e não inscreve uma caixa na fila. Atribua a permissão a pelo menos um responsável ativo por curso.

Os avisos incluem protocolo, número da atualização, etapa e link autenticado. O motivo e as respostas ficam no histórico. A abertura repetida do mesmo pedido não cria novo aviso. Retornar à etapa de análise constitui uma nova atualização.

A tarefa de confirmação consulta a cada cinco minutos até 200 pedidos ainda sem aviso financeiro, inclusive anteriores à atualização. Somente o estado `refunded` na transação correspondente do mesmo comprador e curso permite enfileirar a confirmação. Encerramento, indeferimento e contestação não confirmam devolução. O bloco não consulta o provedor diretamente. A atualização depende do webhook ou da reconciliação pelo plugin de matrícula.

A confirmação do protocolo é independente da notificação financeira geral do plugin de matrícula. Com ambos os canais ativos, um participante pode receber as duas comunicações. O indicador `refundqueued` registra o agendamento, sem comprovar entrega em caixa de entrada. Para investigar falhas, confira as tarefas agendadas e avulsas do Moodle, as preferências do destinatário e os registros do SMTP.

### Verificação isolada

Em dois protocolos fictícios, um indeferido e outro encerrado com devolução simulada, o SMTP local recebeu oito mensagens para cada perfil. As verificações cobriram assunto, link por perfil, versões texto e HTML, ausência do motivo e respostas e execução repetida da tarefa financeira. Esse ensaio não enviou mensagens externas nem processou um reembolso real.

## Papel Responsável por estornos

Para delegar o atendimento sem conceder acesso administrativo, crie um papel no Moodle em Administração do site → Usuários → Permissões → Definir papéis. Escolha um papel sem arquétipo, nome **Responsável por estornos**, nome curto `mprefundsupport` e apenas o contexto de curso. Permita somente `block/mpaccess:managerefunds`. O papel é uma configuração local do site e não é criado automaticamente pelo ZIP.

Em Participantes, inscreva a conta autorizada no curso com esse papel. Para uma pessoa que já participa, confira também os outros papéis e permissões herdadas. O novo papel não revoga permissões preexistentes. A pessoa poderá ler os pedidos do curso, registrar respostas e receber os respectivos avisos. A equipe financeira continua responsável pela conferência da devolução.

Para validar, abra o bloco com uma conta de teste inscrita manualmente e confirme que ela atende o curso atribuído, sem acesso à fila de outro curso. Verifique também que o papel isolado não permite configuração do site, atribuição de papéis, consulta de transações, reconciliação, gerenciamento ou remoção de matrículas pelo Mercado Pago. Na homologação, envie notificações somente a destinos controlados.
