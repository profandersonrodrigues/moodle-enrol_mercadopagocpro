# 01 · Instalação e atualização

**Objetivo** — deixar os dois componentes reconhecidos pelo Moodle e com um caminho de restauração testável. Reserve uma janela de manutenção e use primeiro uma cópia isolada.

## 1. Preparar o ambiente

Se o método já estiver instalado, desmarque **Permitir novas vendas** antes de atualizar e confira a opção depois. O Moodle preserva configurações existentes. A pausa não cancela links já emitidos. Mantenha o método habilitado para processar pagamentos anteriores.

- Confira a versão em Administração do site → Notificações. A suíte local da RC4 foi executada com Moodle 5.3.2, PHP 8.3 e PostgreSQL 17 em ambiente local. Confira também os requisitos da sua versão do Moodle.
- Providencie HTTPS para o endereço público do Moodle, acesso administrativo, cron e saída de e-mail. Na cópia de testes, isole o banco e o diretório de dados, restrinja a entrega a uma caixa controlada e remova credenciais de produção.
- Salve juntos o banco, o código completo, o arquivo de configuração e o diretório de dados do Moodle. Guarde a cópia fora da pasta pública, com acesso restrito. Registre versões e contagens de transações, matrículas e histórico. Confira a restauração em outro ambiente antes da troca.
- O SDK PHP do Mercado Pago acompanha o plugin. Não execute Composer dentro da pasta do componente.

## 2. Identificar e verificar os pacotes

| Ordem | Arquivo | Caminho esperado após a extração |
| --- | --- | --- |
| 1 | `enrol_mercadopagocpro-1.2.0.zip` | `public/enrol/mercadopagocpro/version.php` |
| 2 | `block_mpaccess-1.0.0.zip` | `public/blocks/mpaccess/version.php` |

Os caminhos partem da raiz do código do Moodle 5 nas instalações testadas. Se você já estiver na pasta pública, comece em `enrol/` ou `blocks/`. Use o ZIP individual do componente. O arquivo de código-fonte do GitHub contém o repositório inteiro. O bloco requer a matrícula a partir do build `2026091801`. Para reproduzir esta edição, instale as duas versões estáveis indicadas.

Consulte as distribuições de [matrícula](https://github.com/profandersonrodrigues/moodle-enrol_mercadopagocpro/releases) e [bloco](https://github.com/profandersonrodrigues/moodle-block_mpaccess/releases). Baixe os ZIPs instaláveis e os respectivos arquivos .zip.sha256 da mesma versão. No macOS, abra o terminal nessa pasta e execute os comandos abaixo. No Linux, pode usar `sha256sum` em lugar de `shasum -a 256`.

```sh
shasum -a 256 -c enrol_mercadopagocpro-1.2.0.zip.sha256
shasum -a 256 -c block_mpaccess-1.0.0.zip.sha256
```

Prossiga somente se ambos indicarem `OK`. Se houver divergência, obtenha novamente o pacote e a soma da mesma versão junto ao mantenedor.

## 3. Instalar pela interface ou pelo servidor

1. Ative o modo de manutenção. Se houver tarefas em execução, aguarde sua conclusão e coordene a pausa do cron durante a troca.
2. **Pela interface**, abra Administração do site → Plugins → Instalar plugins. Carregue o ZIP de matrícula, confira o componente detectado e conclua a validação e a atualização. Repita com o ZIP do bloco. [Orientações de instalação do Moodle](https://docs.moodle.org/502/en/Installing_plugins).
3. **Pelo servidor**, se o instalador web não estiver disponível, extraia o primeiro ZIP em `public/enrol/`. Ao atualizar, mova a versão antiga para fora da pasta pública antes de colocar a nova. Abra Administração do site → Notificações e conclua a atualização. Repita para o segundo ZIP em `public/blocks/`. Verifique se não há pasta duplicada antes de avançar.
4. Na atualização, preserve os registros existentes. **Não desinstale o plugin para substituir o código.** O processo de desinstalação pode apagar dados. Os componentes antigos `enrol_mp` e `enrol_mpcheckoutpro` exigem planejamento de migração separado.
5. Instale o pacote de idioma Português (Brasil) em Administração do site → Idioma → Pacotes de idioma. Limpe os caches, reative o cron e confirme ambos os builds em Administração do site → Plugins → Visão geral dos plugins. Saia da manutenção apenas quando a configuração e os acessos estiverem prontos.

## 4. Conferir e reverter

A atualização do par 1.1.2 e 0.3.1 para 1.2.0 e 1.0.0 eleva ambos os componentes ao build `2027010100` sem alterar o esquema. Confira se não há atualização pendente, compare as contagens anteriores e abra uma transação e um protocolo conhecidos. Em instalação nova, espere listas vazias.

Se a atualização falhar, guarde o erro sem expor dados pessoais, mantenha o site em manutenção e interrompa as tarefas. Restaure banco, código, configuração e dados do mesmo ponto no tempo. Antes de reabrir, confira alterações ou pagamentos ocorridos após a cópia para evitar perdas. Substituir apenas os arquivos por uma versão mais antiga pode deixar o banco incompatível.

**Próxima etapa** — [Configurar o site e o curso](configuracao.md).
