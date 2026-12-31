# 02 · Configuração do site e do curso

**Objetivo** — oferecer uma matrícula paga em reais, com acesso de 30 dias, aviso sete dias antes do fim e suporte a solicitações de estorno. Os valores são exemplos para homologação.

## Pausa de vendas

**Permitir novas vendas** começa desmarcada em instalações novas. Atualizações preservam o valor configurado. A opção é global e vale para teste e produção. Com o método habilitado e a opção desmarcada, o Moodle oculta a oferta, bloqueia a criação e a retomada de checkouts e mantém o processamento de pagamentos anteriores, matrículas e avisos. A pausa não revoga links já emitidos nem interrompe operações em andamento no Mercado Pago.

Para reabrir vendas, revise todas as instâncias e credenciais antes de marcar a opção. Para testar compras, use um site isolado. Desabilitar o método inteiro pode interromper o acesso, os webhooks e a conciliação. Nesse caso, o bloco preserva a fila da equipe e o atalho de compradores com pagamento aprovado ou histórico, sem afirmar que a matrícula dá acesso. O usuário precisa conseguir entrar no curso para ver o bloco.

Para iniciar uma compra simulada em homologação isolada, marque **Permitir novas vendas** após configurar o vendedor de teste. Desmarque ao terminar.

## 1. Habilitar o método e identificar as credenciais

1. Em Administração do site → Plugins → Inscrições, localize o gerenciamento de métodos de inscrição e habilite **Mercado Pago Checkout Pro**. Abra as configurações do método. Os nomes dos menus podem variar com a tradução e o tema.
2. Use uma aplicação de homologação associada a um vendedor de teste. Confirme a conta proprietária, o país e a aplicação. Separe um comprador de teste diferente. Use somente os meios fictícios previstos no [roteiro de compras de teste do Mercado Pago](https://www.mercadopago.com.br/developers/pt/docs/checkout-pro/integration-test/test-purchases).
3. Em **Ambiente**, selecione o conjunto correspondente às credenciais da aplicação. Os campos de teste e de produção são separados. **A seleção sozinha não comprova que a compra é fictícia.** Se a origem das credenciais estiver incerta, interrompa a compra e confira a aplicação. Não use uma conta real para contornar o erro de estorno.
4. Configure o token de acesso, a chave pública e a chave secreta de assinatura do webhook da mesma aplicação. A chave de assinatura é diferente do token. Não inclua esses dados em capturas, chamados, repositórios ou mensagens.

### Qual configuração prevalece?

| Prioridade | Origem | Como conferir |
| --- | --- | --- |
| 1 | Instância do curso | Se as credenciais por curso estiverem permitidas e houver token próprio, vale o conjunto da instância. |
| 2 | Servidor | A configuração em `config.php` pode ser complementada por variáveis de ambiente. Havendo token no servidor, esse conjunto prevalece sobre o painel do site. |
| 3 | Site | Sem as fontes anteriores, valem os campos do ambiente selecionado no método. |

O plugin escolhe um conjunto. Não conte com a chave de webhook do site para completar um token próprio de curso. Se a mudança no painel não surtir efeito, peça à administração técnica que confira as fontes superiores sem divulgar os valores. Em restaurações de curso, confira novamente as credenciais locais.

## 2. Configurar e verificar as notificações do provedor

1. Copie o endereço HTTPS exibido nas configurações do plugin. Nas novas preferências, o plugin acrescenta `enrolid` e `source_news=webhooks` automaticamente. Mantenha a validação de assinatura obrigatória. O endereço base termina em `/enrol/mercadopagocpro/webhook.php`. Na aplicação correspondente, configure as notificações de pagamentos para esse endereço e ambiente. [Documentação de Webhooks do Mercado Pago](https://www.mercadopago.com.br/developers/pt/docs/checkout-pro/additional-content/notifications/webhooks).
2. Mantenha **Exigir assinatura válida** ativo. O servidor precisa receber o corpo, os parâmetros e os cabeçalhos originais, inclusive `x-signature` e `x-request-id`. Confira a sincronização do relógio do servidor.
3. Na criação da preferência, o plugin acrescenta `enrolid` à URL de notificação. Esse número identifica a instância de matrícula. Não o substitua pelo número do curso nem fixe o de uma turma para todo o site.
4. Verifique a chegada de um evento assinado e a consulta do pagamento pelo plugin. Se o processamento em segundo plano estiver ativo, aguarde também a tarefa correspondente. Um retorno do navegador ou um evento recebido isoladamente não comprova crédito nem matrícula.

## 3. Definir o método dentro do curso

Abra o curso → Participantes → Métodos de inscrição. Adicione ou edite **Mercado Pago Checkout Pro** e salve após conferir os campos.

| Campo | Exemplo ou decisão |
| --- | --- |
| Valor da matrícula e moeda | Use `100,00` e **BRL** no exemplo. Confira a moeda mesmo quando o valor parece correto. |
| Papel e grupo | Escolha o papel de estudante. Se necessário, indique o grupo de destino. |
| Início, término e duração | Defina 30 dias. Deixe o término geral desativado se cada estudante precisar dos 30 dias completos. |
| Vagas e parcelamento | Confira o limite de participantes e a quantidade máxima de parcelas. Verifique o que aparece na tela de pagamento. |
| Pagamentos pendentes | Se habilitar a reserva, a matrícula fica suspensa enquanto o crédito não for confirmado. |
| Vencimento | Escolha a ação ao vencer, habilite o aviso ao responsável e ao participante e defina antecedência de 7 dias. O mínimo é um dia. Sem alerta configurado, o bloco ainda usa uma janela visual de sete dias. |
| Estorno ou contestação | Para o ensaio de suspensão, escolha **Suspender a matrícula e remover o papel**. Revise a política da instituição antes de aplicar outra opção. |
| Enviar notificações | Ative para os avisos de pagamento. A mensagem de boas-vindas é configurada separadamente. |

**Exemplo de prazo** — uma matrícula ativada em 10 de maio com duração de 30 dias terminaria em 9 de junho, no mesmo horário. Se o método tiver término fixado em 31 de maio, o acesso será limitado por essa data. Confira a data efetiva no cadastro da matrícula.

Mantenha a divisão de pagamentos desativada para uma venda simples. Se a instituição usar marketplace, trate autorização do vendedor, redirecionamento OAuth e comissão em uma homologação própria.

## 4. Exibir o bloco e habilitar os e-mails

1. No curso, ative a edição, abra a gaveta de blocos, escolha **Adicionar um bloco** e selecione **Meu acesso ao curso**. Desative a edição e entre como estudante de teste com matrícula paga ativa.
2. Em Administração do site → Plugins → Blocos → Meu acesso ao curso, configure **E-mail para pedidos de estorno** se houver uma caixa monitorada. O endereço vale para todos os cursos. Em branco, oculta somente o contato manual.
3. Atribua a uma pessoa autorizada o [papel de atendimento](estornos.md). O endereço opcional não adiciona ninguém à fila de notificações.
4. Configure o servidor de saída em Administração do site → Servidor → E-mail. Confira host, porta, criptografia, autenticação e remetente autorizado com o provedor. Use uma caixa de testes e confirme a chegada pelo destinatário. Revise as preferências de notificação das duas contas e o horário de aviso de vencimento no método.
5. Mantenha o cron ativo a cada minuto. Confira os horários efetivamente executados no [manual de administração](administracao.md).

## 5. Validar antes da liberação

- Abra a página com uma conta ainda sem matrícula. Confira nome, moeda, preço e botão **Pagar com Mercado Pago**.
- Faça uma compra fictícia. Verifique pagamento, matrícula única, papel, grupo, datas e chegada da confirmação. Teste também uma recusa sem acesso.
- Com uma matrícula de teste perto do vencimento, confira a contagem e a entrega do aviso. Depois abra um protocolo, responda como equipe e confira o histórico pelo estudante.
- Registre ambiente, versões e resultados sem dados pessoais. Mantenha a liberação estável pendente até validar a devolução de teste, o evento assinado e o efeito esperado no acesso.
