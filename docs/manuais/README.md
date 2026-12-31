# Mercado Pago no Moodle

Para o método 1.1.2-rc.4, consulte o [complemento da RC4](../RC4.md). O bloco continua na RC3.

**Manuais em português do Brasil · Edição RC3**

O **Mercado Pago Checkout Pro** registra o pagamento e gerencia a matrícula. O bloco opcional **Meu acesso ao curso** mostra o prazo ao estudante e organiza o atendimento de estornos. A confirmação de pagamento e o aviso de vencimento funcionam sem o bloco. Os protocolos e seus avisos dependem dele.

| Quero… | Manual | Para quem |
| --- | --- | --- |
| Instalar, atualizar ou restaurar os dois componentes | [01 · Instalação](instalacao.md) | Administração técnica |
| Conectar o Mercado Pago, configurar o curso e habilitar os avisos | [02 · Configuração](configuracao.md) | Administração e gestão de cursos |
| Conferir pagamentos, acessos e tarefas automáticas | [03 · Administração](administracao.md) | Gestão, suporte técnico e financeiro |
| Receber, analisar e acompanhar um pedido | [04 · Atendimento de estornos](estornos.md) | Atendimento e equipe financeira |
| Pagar, consultar o prazo e pedir ajuda | [05 · Guia do estudante](estudante.md) | Estudantes |

## Escopo desta edição

- Matrícula **1.1.2-rc.3** e bloco **0.3.1-rc.3**, ambos no build `2026122801`. Veja as pré-versões de [matrícula](https://github.com/profandersonrodrigues/moodle-enrol_mercadopagocpro/releases/tag/v1.1.2-rc.3) e [bloco](https://github.com/profandersonrodrigues/moodle-block_mpaccess/releases/tag/v0.3.1-rc.3).
- A suíte conjunta no Moodle 5.3.2 passou em 97 testes com 438 verificações. Os pagamentos e as notificações externas foram simulados.
- **Uso em homologação.** A compra fictícia e a matrícula foram verificadas no projeto. A devolução de teste pela API retornou HTTP 401, causa 7. A suspensão foi exercitada com simulação. Falta confirmar a devolução no provedor e a suspensão após a notificação externa assinada.

## Como distribuir

Entregue o guia 05 aos estudantes junto com o canal institucional de suporte. Mantenha essa informação disponível também fora do curso para quem perder o acesso. Antes de liberar a turma, designe a equipe, documente a política de atendimento da instituição e faça uma compra de teste seguindo o manual 02.
