# Mercado Pago no Moodle

**Manuais em português do Brasil · Edição RC2 · 26 de dezembro de 2026**

O **Mercado Pago Checkout Pro** registra o pagamento e gerencia a matrícula. O bloco opcional **Meu acesso ao curso** mostra o prazo ao estudante e organiza o atendimento de estornos. A confirmação de pagamento e o aviso de vencimento funcionam sem o bloco. Os protocolos e seus avisos dependem dele.

| Quero… | Manual | Para quem |
| --- | --- | --- |
| Instalar, atualizar ou restaurar os dois componentes | [01 · Instalação](instalacao.md) | Administração técnica |
| Conectar o Mercado Pago, configurar o curso e habilitar os avisos | [02 · Configuração](configuracao.md) | Administração e gestão de cursos |
| Conferir pagamentos, acessos e tarefas automáticas | [03 · Administração](administracao.md) | Gestão, suporte técnico e financeiro |
| Receber, analisar e acompanhar um pedido | [04 · Atendimento de estornos](estornos.md) | Atendimento e equipe financeira |
| Pagar, consultar o prazo e pedir ajuda | [05 · Guia do estudante](estudante.md) | Estudantes |

## Escopo desta edição

- Matrícula **1.1.2-rc.2** e bloco **0.3.1-rc.2**, ambos no build Moodle `2026122601`. Referência de código em [ca3796c](https://github.com/profandersonrodrigues/moodle-enrol_mercadopagocpro/tree/ca3796c7f2dd5aa32018f4ad73a74c1255f58819).
- Testes locais no Moodle 5.2.2 e 5.3.2. Interface conferida no Boost, com larguras simuladas de 320, 390, 768 e 1366 pixels para os modelos de pagamento. O aplicativo Moodle e aparelhos físicos não fizeram parte desse ensaio.
- **Uso em homologação.** A compra fictícia e a matrícula foram verificadas no projeto. A devolução de teste pela API retornou HTTP 401, causa 7. A suspensão foi exercitada com simulação. Falta confirmar a devolução no provedor e a suspensão após a notificação externa assinada.

## Como distribuir

Entregue o guia 05 aos estudantes junto com o canal institucional de suporte. Mantenha essa informação disponível também fora do curso para quem perder o acesso. Antes de liberar a turma, designe a equipe, documente a política de atendimento da instituição e faça uma compra de teste seguindo o manual 02.
