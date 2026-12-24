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
