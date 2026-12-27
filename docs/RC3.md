# RC3 para homologação

| Instale nesta ordem | Pacote | SHA-256 |
|---|---|---|
| 1. [Mercado Pago Checkout Pro](https://github.com/profandersonrodrigues/moodle-enrol_mercadopagocpro/releases/tag/v1.1.2-rc.3) | `enrol_mercadopagocpro-1.1.2-rc.3.zip` | `9dc0f2081d65342593cd0476913d535157ae94d367d14cb7e757d1584a2b558e` |
| 2. [Meu acesso ao curso](https://github.com/profandersonrodrigues/moodle-block_mpaccess/releases/tag/v0.3.1-rc.3) | `block_mpaccess-0.3.1-rc.3.zip` | `93213b66987baf60d53e5d3fa7aadb6cf9f8af17ed6180be90a6554382441169` |

Os dois componentes usam o build 2026122801. Confira os [cinco manuais em português](manuais/README.md). Baixe os ZIPs anexados às pré-versões. Os arquivos de código-fonte automáticos do GitHub têm outra estrutura.

## Atualização e validação

1. Faça backup de código, banco e moodledata. Teste a restauração em uma cópia isolada. Atualize sem desinstalar a RC2.
2. **Permitir novas vendas** começa desmarcada, inclusive na atualização. Confira o estado após salvar. O Moodle bloqueia a criação e a retomada de checkouts. Links já emitidos pelo provedor podem continuar válidos.
3. Para preservar matrículas e processamento de pagamentos anteriores, mantenha o método ativo e a chave desligada. Se o método inteiro estiver desativado, a equipe ainda pode consultar a fila. O comprador com pagamento aprovado ou histórico pode acessar o atendimento pelo bloco se conseguir entrar no curso.
4. Um estudante comum não entra em curso oculto, mesmo matriculado. Inscrições manuais não geram datas de acesso pago no bloco. Para verificar o prazo, use um curso visível apenas no ambiente isolado e uma matrícula fictícia pelo método Mercado Pago. Não atribua permissões administrativas ao aluno.
5. Confira a ausência de oferta, a data final, a contagem regressiva e o atendimento. Teste o envio de avisos em uma caixa controlada.

## Evidências e limites

A suíte local no Moodle 5.3.2, PHP 8.3 e PostgreSQL 17 passou nos 97 testes com 438 verificações. Um ensaio adicional com 12 verificações confirmou o bloqueio do curso oculto e, na cópia visível, o aviso de quatro dias e o acesso ao suporte sem transação. A atualização da RC2 no Moodle 5.3 preservou o bloqueio de vendas e a fila da equipe.

A aprovação e o estorno após a pausa foram simulados. A API de devolução de teste retornou HTTP 401, causa 7. A devolução real no ambiente de testes do provedor e a suspensão por webhook assinado continuam pendentes. Mantenha as vendas pausadas durante a homologação.
