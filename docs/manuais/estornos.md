# 04 · Atendimento de estornos

**Objetivo** — responder ao estudante pelo Moodle e acompanhar a devolução junto ao setor financeiro. Cada transação admite um protocolo. O bloco registra o histórico e envia avisos. **Nenhum botão de atendimento movimenta dinheiro ou suspende a matrícula.**

## 1. Designar responsáveis

1. Em Administração do site → Usuários → Permissões → Definir papéis, crie um papel sem arquétipo chamado **Responsável por estornos**, com nome curto `mprefundsupport`. O ZIP não cria esse papel automaticamente.
2. Selecione somente o contexto de curso e permita `block/mpaccess:managerefunds`. Salve. Em Participantes, inscreva a conta autorizada manualmente no curso com esse papel ou atribua-o a um participante existente.
3. Revise os demais papéis. Gerentes podem herdar a permissão por padrão. O papel novo não revoga acessos anteriores. Mantenha ao menos uma pessoa ativa por curso e defina quem atenderá pedidos feitos pela própria equipe.
4. Teste com uma conta sem privilégios administrativos. Ela deve conseguir atender o curso designado, sem consultar a fila de outro curso. O papel isolado não permite acessar o relatório financeiro nem efetuar conciliação.

## 2. Abrir e responder

1. Entre no curso, abra a gaveta de blocos e escolha **Meu acesso ao curso → Atender solicitações de estorno**.
2. Localize o protocolo pelo código informado ou pelos dados do pagamento. Clique em **Consultar protocolo**. Leia o histórico e confira curso, data, valor, moeda e estado. O número interno do pagamento na lista e o código do protocolo identificam registros diferentes.
3. Em **Novo estado do atendimento**, escolha a próxima etapa. Em **Resposta visível ao estudante**, escreva a decisão, a razão e o próximo passo em até 1.000 caracteres. Use **Registrar resposta**. Todas as respostas ficam visíveis ao estudante.
4. Confira **Registro salvo no histórico** e a nova etapa. Se outro atendente tiver atualizado o protocolo, releia o histórico antes de responder. Ninguém pode avaliar o próprio pedido. Encaminhe-o a outro responsável.

**Privacidade** — não solicite senhas, códigos, cartões, documentos ou dados bancários. Não use a resposta como anotação interna. Trate verificações financeiras no canal restrito da instituição.

## 3. Escolher a etapa correta

| Etapa atual | Próxima etapa permitida | Quando usar |
| --- | --- | --- |
| Solicitação recebida | Em análise | A equipe iniciou a conferência. |
| Em análise | Pedido indeferido | A equipe concluiu pela recusa segundo a política aplicável. Explique o motivo e o canal para dúvidas. |
| Em análise | Encaminhado para processamento | A equipe encaminhou ao setor que pode efetuar a devolução. |
| Encaminhado para processamento | Em análise | Há divergência ou falta confirmação. |
| Encaminhado para processamento | Atendimento encerrado | O atendimento foi concluído e a equipe pode explicar o desfecho. |

**Pedido indeferido** e **Atendimento encerrado** são finais. Não há reabertura nem novo protocolo para o mesmo pagamento pela interface. Em caso de revisão posterior, use o canal institucional e cite o protocolo original. Evite encerrar enquanto houver uma etapa financeira pendente.

## 4. Separar atendimento e devolução

1. A pessoa autorizada no financeiro confere o pagamento original e verifica se já houve devolução, inclusive parcial, antes de qualquer nova ação. Siga a política e o processo de autorização da instituição no provedor.
2. Se a devolução estiver em verificação ou houver erro, mantenha o atendimento em acompanhamento. Uma resposta adequada é “Encaminhamos o pedido ao setor financeiro. Ainda aguardamos a confirmação da devolução.”
3. Após a confirmação pelo provedor, confira a transação no Moodle. Se necessário, peça a conferência descrita no [manual de administração](administracao.md). Não altere tabelas manualmente para forçar o estado.
4. O bloco agenda o aviso financeiro quando encontra o estado `refunded` na transação identificada do mesmo estudante e curso. Encerramento, contestação ou devolução parcial sem esse estado não disparam essa confirmação. A data de crédito pode variar com o meio de pagamento.
5. Confira a matrícula. A política de reversão pode manter, suspender e remover o papel, ou cancelar o vínculo. Outra transação aprovada na mesma instância pode preservar o acesso. A existência de outro método de matrícula também deve ser verificada.
6. Registre o desfecho com precisão. Somente após a confirmação, por exemplo, escreva “O Mercado Pago confirmou a devolução deste pagamento. Consulte o prazo de crédito no meio de pagamento utilizado.”

## 5. Acompanhar as mensagens

Na abertura e em cada atualização, o Moodle agenda avisos individuais ao estudante e à equipe habilitada, inclusive ao atendente que respondeu. A pessoa que abriu o pedido recebe a mensagem como estudante. As permissões são conferidas novamente no envio. O e-mail direciona ao histórico autenticado e omite o motivo e o texto da resposta.

O aviso de devolução do protocolo e o aviso geral de reversão da matrícula são independentes. Se ambos estiverem ativos, o estudante pode receber os dois. O contato opcional **Pedir ajuda com um estorno** abre um aplicativo de e-mail e não cria protocolo.

## Limite da homologação RC3

O ensaio de devolução no ambiente externo retornou HTTP 401, causa 7. O suporte ainda precisa esclarecer o procedimento. Não use dinheiro real para reproduzir o erro. Para concluir o ensaio, com uma única compra fictícia válida e a política de suspensão selecionada, confira a devolução no provedor, o evento assinado `payment.updated`, o estado `refunded`, a suspensão, a remoção do papel aplicável e a ausência de duplicação ao receber o mesmo evento novamente.
