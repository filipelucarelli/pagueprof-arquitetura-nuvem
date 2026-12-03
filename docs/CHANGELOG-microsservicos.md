# O que mudou nesta versão

Esta versão acrescenta um serviço de notificações independente para atender ao requisito de microsserviços. O perfil que você já executou continua funcionando: `compose.yaml` e `compose.local.yaml` não foram alterados na forma de uso.

## Arquivos novos

`notification-service/Dockerfile`, `notification-service/README.md`, `notification-service/src/router.php`, `notification-service/src/Mailer.php`, `notification-service/.dockerignore` e `compose.microservices.yaml`. Eles formam o serviço com imagem própria, API HTTP e banco MariaDB separado.

## Arquivos alterados

`app/Core/Email.php` passa a enviar por HTTP quando a variável `NOTIFICATION_API_URL` existe; sem ela, mantém o SMTP direto de antes. `config/.env.example` e `scripts/preparar-demo.py` ganharam as variáveis do serviço. `README.md`, `docs/arquitetura.mmd`, `docs/arquitetura.png`, `docs/observabilidade.md`, `docs/deploy-aws-academy.md`, `docs/roteiro-apresentacao.md`, `docs/planejamento-sprints.md`, `docs/evidencias/README.md` e `docs/evidencias/lab-checklist.md` foram atualizados.

## Como integrar no seu computador

Copie a pasta `notification-service`, o arquivo `compose.microservices.yaml` e os arquivos alterados para a pasta do projeto. Não copie `.env`: o seu continua valendo e não deve ir para o Git. Depois acrescente ao `.env` local, com valores novos e sem compartilhar:

```
NOTIFICATION_DB_PASSWORD=
NOTIFICATION_DB_ROOT_PASSWORD=
NOTIFICATION_API_TOKEN=
```

Para gerar esses valores sem exibir nada na tela, rode no PowerShell dentro da pasta do projeto:

```powershell
python -c "import secrets;print('NOTIFICATION_DB_PASSWORD='+secrets.token_hex(24));print('NOTIFICATION_DB_ROOT_PASSWORD='+secrets.token_hex(24));print('NOTIFICATION_API_TOKEN='+secrets.token_hex(32))"
```

Cole as três linhas no `.env` e não as mostre em apresentação, captura de tela ou repositório.

## Teste seguro, sem enviar e-mail

Deixe `SMTP_HOST` vazio durante este teste. Rode, sempre com os três arquivos:

```powershell
docker compose -f compose.yaml -f compose.local.yaml -f compose.microservices.yaml config --quiet
docker compose -f compose.yaml -f compose.local.yaml -f compose.microservices.yaml up -d --build
docker compose -f compose.yaml -f compose.local.yaml -f compose.microservices.yaml ps
```

Confirme `notification-service` e `notification-db` saudáveis. O serviço não publica porta no Windows: o acesso é só pela rede interna, o que é intencional. A aplicação continua em `http://localhost:18080`.

Depois de validar, se quiser demonstrar um envio real, preencha o SMTP apenas com uma caixa que você controla e crie uma cobrança para um cliente de teste cujo e-mail seja o seu. Não execute o `notifications-worker` legado ao mesmo tempo que este perfil.

## Como voltar ao estado anterior

```powershell
docker compose -f compose.yaml -f compose.local.yaml -f compose.microservices.yaml stop
docker compose -f compose.yaml -f compose.local.yaml up -d
```

Nunca use `down -v`: isso apagaria o banco e os comprovantes da demonstração. O volume novo do serviço é `notification_db_data` e fica separado do volume antigo.
