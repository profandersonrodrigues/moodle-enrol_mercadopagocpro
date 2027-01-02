# Mercado Pago no Moodle

**Manuais em português do Brasil · Edição estável**

O **Mercado Pago Checkout Pro** registra o pagamento e gerencia a matrícula. O bloco opcional **Meu acesso ao curso** mostra o prazo ao estudante e organiza o atendimento de estornos. A confirmação de pagamento e o aviso de vencimento funcionam sem o bloco. Os protocolos e seus avisos dependem dele.

| Quero… | Manual | Para quem |
| --- | --- | --- |
| Instalar, atualizar ou restaurar os dois componentes | [01 · Instalação](instalacao.md) | Administração técnica |
| Conectar o Mercado Pago, configurar o curso e habilitar os avisos | [02 · Configuração](configuracao.md) | Administração e gestão de cursos |
| Conferir pagamentos, acessos e tarefas automáticas | [03 · Administração](administracao.md) | Gestão, suporte técnico e financeiro |
| Receber, analisar e acompanhar um pedido | [04 · Atendimento de estornos](estornos.md) | Atendimento e equipe financeira |
| Pagar, consultar o prazo e pedir ajuda | [05 · Guia do estudante](estudante.md) | Estudantes |

## Escopo desta edição

- Matrícula **1.2.1** e bloco **1.0.1**, ambos no build `2027010200`. Veja as versões estáveis de [matrícula](https://github.com/profandersonrodrigues/moodle-enrol_mercadopagocpro/releases/tag/v1.2.1) e [bloco](https://github.com/profandersonrodrigues/moodle-block_mpaccess/releases/tag/v1.0.1).
- No piloto em produção com 1.1.2 e 0.3.1, um Pix real gerou matrícula por webhook. A devolução integral pelo vendedor suspendeu a matrícula automaticamente. Os três avisos ao estudante chegaram em produção. Os dois avisos administrativos chegaram via SMTP em homologação. Não houve nova compra nesta edição.
- Consulte as [limitações de estornos](estornos.md) e o [histórico da validação](https://github.com/profandersonrodrigues/moodle-enrol_mercadopagocpro/issues/7).
- Mantenha **Permitir novas vendas** desmarcada durante a atualização. Confirme o estado antes e depois da instalação.

## Limitações conhecidas

- O primeiro login com Google, o retorno ao curso e a combinação de mensagens nativas com os avisos do plugin ainda precisam de validação externa. O Moodle gerencia o cadastro. [Acompanhamento #4](https://github.com/profandersonrodrigues/moodle-enrol_mercadopagocpro/issues/4).
- A recusa financeira no Checkout Pro foi simulada. Falta confirmá-la no ambiente de testes do provedor. O piloto real de Pix e estorno integral usou versões anteriores. [Acompanhamento #7](https://github.com/profandersonrodrigues/moodle-enrol_mercadopagocpro/issues/7).
- A equipe faz a devolução no painel do vendedor. O protocolo no Moodle não transfere dinheiro. A devolução por API não foi validada. Confira devoluções parciais manualmente. Se o estado for `refunded` sem valor devolvido nem indicação parcial, a política de reversão integral pode suspender toda a matrícula.
- A fila de pagamentos repete falhas informadas pelo Moodle até três vezes. A aceitação da mensagem não comprova entrega por SMTP. Expirar uma preferência localmente não gera aviso próprio.
- O bloco considera outras matrículas já ativas no mesmo curso ao exibir o prazo. Os e-mails de vencimento continuam vinculados à matrícula paga.

## Como distribuir

Entregue o guia 05 aos estudantes junto com o canal institucional de suporte. Divulgue esse canal também fora do curso para quem perder o acesso. Antes de liberar a turma, designe a equipe e documente os prazos e critérios para devolução.
