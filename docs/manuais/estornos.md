# 04 · Atendimento de estornos

**Objetivo** — responder ao estudante pelo Moodle e acompanhar a devolução junto ao setor financeiro. Cada transação admite um protocolo. O bloco registra o histórico e envia avisos. **Nenhum botão de atendimento movimenta dinheiro ou suspende a matrícula.**

### Localizar a venda no Mercado Pago

Em **Atender solicitações de estorno**, abra um protocolo e selecione **Abrir pagamento no Mercado Pago**. O botão aparece apenas para a equipe com permissão de atendimento no curso, em pagamentos em reais com identificador numérico válido. O estudante não vê esse atalho.

A nova aba abre **Atividade** com o número do pagamento na pesquisa. Entre na conta vendedora correta e selecione a venda. Confira número, valor e data antes de qualquer ação. Se a pesquisa se perder após o login, repita a busca pelo número exibido no Moodle. Se houver divergência, interrompa o atendimento financeiro.

O atalho não autoriza nem executa a devolução. Confirme o resultado no Mercado Pago e confira o estado da matrícula no Moodle antes de encerrar o protocolo.

## Tratamento adicional na matrícula 1.2.1 em revisão

Uma indicação explícita de devolução parcial ou valor devolvido divergente no estado `refunded` mantém o estado anterior para conferência manual. Confira o detalhe da transação e o painel do vendedor. Se o provedor informar `refunded` sem valor devolvido nem indicação parcial, permanece a política de reversão integral descrita abaixo. Não existe rateio automático dos dias de acesso.

## Devolução integral e parcial

O fluxo validado é a devolução integral pelo painel do vendedor. O Moodle registra o protocolo e aplica a política de acesso ao receber a atualização confirmada. A equipe deve conferir o resultado financeiro no Mercado Pago. A devolução via API permanece fora do fluxo validado.

O plugin usa o estado do pagamento. Se o provedor informar `refunded`, a política de reversão pode suspender todo o acesso daquela matrícula, mesmo em uma devolução parcial. Se o estado continuar aprovado, o bloco não confirma a devolução automaticamente. Confira o valor devolvido e o acesso antes de encerrar o protocolo. Não há cálculo de prazo proporcional.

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

## Como devolver pelo painel do vendedor

**Atender solicitações de estorno** mostra apenas pedidos abertos por estudantes e seus históricos. A fila pode ficar vazia mesmo com pagamentos aprovados. A matrícula manual não cria um pagamento. A equipe acompanha o protocolo no Moodle e efetua a operação financeira no Mercado Pago.

1. Na conta vendedora correta, abra **Atividade** e localize a venda pelo identificador. Confira comprador, valor, moeda e situação antes de prosseguir.
2. Abra o detalhe da venda e selecione **Devolver dinheiro** se disponível. Revise valor e tarifas antes de confirmar. Se o resultado for incerto, consulte a operação antes de tentar novamente.
3. Confira a devolução no provedor e a atualização da transação no Moodle. O acesso depende da política de reversão e de outras matrículas ativas. Encerrar o protocolo não movimenta valores.

No ensaio de 31/12/2026, uma devolução integral fictícia pelo painel disparou a suspensão automática na homologação com o método RC4 e o bloco RC3. A preferência era anterior à RC4. O POST de devolução não estava disponível nesse cenário de teste.

Em um segundo ensaio no mesmo dia, os dois plugins estavam na RC4 para o estorno. Uma cópia local do botão **Abrir pagamento no Mercado Pago**, gerado pelo painel do protocolo fictício, abriu a pesquisa pelo número da venda. Após autenticar o vendedor de teste, a equipe conferiu a transação e confirmou a devolução integral de R$ 100,00 no Mercado Pago. O Moodle suspendeu a matrícula automaticamente após validar a notificação e consultar o pagamento. O histórico registrou uma única reversão mesmo com várias notificações.
