# Meu acesso ao curso

O plugin de matrícula envia as notificações mesmo quando o bloco opcional não está instalado. O bloco consulta o período de acesso registrado no Moodle e não armazena dados pessoais.

## Instalação no Moodle 5.2.2 e 5.3.2

1. Instale ou atualize o plugin deste repositório em `public/enrol/mercadopagocpro`.
2. Copie a pasta `companion/mpaccess` para `public/blocks/mpaccess`. Confira se `block_mpaccess.php` ficou diretamente nessa pasta.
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

Para gerar os dois ZIPs e o arquivo de verificação a partir do commit atual, execute na raiz do repositório com Python 3 e Git instalados.

```sh
python3 .github/package.py .homologacao/packages
cd .homologacao/packages
shasum -a 256 -c SHA256SUMS
```

No instalador de plugins do Moodle, carregue primeiro o ZIP de inscrição e conclua a instalação. Depois carregue o ZIP do bloco opcional. Cada arquivo contém uma única pasta, respectivamente `mercadopagocpro` e `mpaccess`. Se o plugin de matrícula já estiver instalado com o mesmo número de versão, use o procedimento de atualização de código do site e limpe os caches. O ZIP gerado automaticamente pelo GitHub para o código-fonte inclui o repositório inteiro e não é um pacote instalável.

### Evidências da versão de desenvolvimento 66190f4

Uma instalação nova do Moodle 5.3.2 com PostgreSQL 17 carregou os dois ZIPs, o SDK do Mercado Pago e a contagem de sete dias do bloco. A verificação do esquema passou e a segunda execução de atualização não encontrou pendências.

O teste usou um evento de aprovação sintético e uma matrícula com seis dias e meio restantes. Um servidor SMTP restrito ao loopback, sem retransmissão, recebeu a confirmação e um lembrete para o mesmo aluno após duas execuções da rotina de vencimento. Foram conferidos destinatário, assuntos, período, link e contagem em português nas partes de texto e HTML. O teste não cobre autenticação SMTP do provedor externo, entrega em caixa pública, filtros de spam ou o estorno externo.

## Suporte a pedidos de estorno no bloco 0.1.1

Em Administração do site → Plugins → Blocos → Meu acesso ao curso, preencha **E-mail para pedidos de estorno** com um endereço institucional monitorado. A configuração vale para todos os cursos que usam o bloco. Deixe em branco para ocultar a opção.

O aluno com matrícula ativa pode selecionar **Pedir ajuda com um estorno**. O aplicativo de e-mail abre um rascunho com o número do curso e um pedido de orientação. O endereço também fica visível para copiar. O aluno revisa e envia a mensagem. O Moodle não registra um chamado, não solicita a devolução à API e não altera a matrícula por causa desse contato. O link não inclui dados do cartão, identificador da transação ou e-mail do aluno.

A equipe deve conferir o pedido no canal institucional, verificar a identidade do solicitante e localizar o pagamento antes de analisar a devolução. Nunca solicite senhas ou dados do cartão. A suspensão automática continua dependendo da confirmação do estorno pelo provedor e da ação configurada no método de matrícula. Mantenha um contato institucional fora do curso para quem já perdeu o acesso.
