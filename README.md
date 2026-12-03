# PagueProf — Arquitetura de Computação em Nuvem

**Equipe:** Filipe Lucarelli e Henrique Mello  
**Professor:** Eric Filippini  
**Apresentação:** 04/12/2026 — até 20 minutos

## Cenário e problema

Profissionais autônomos como professores particulares podem controlar clientes, vencimentos e comprovantes por mensagens e planilhas. O PagueProf reúne cadastro de clientes, cobranças, portal do cliente, comprovantes e relatórios em uma aplicação web. Para esta demonstração, use apenas dados fictícios.

O QR Pix desta versão é **estático e sem valor**. O cliente informa o valor no aplicativo bancário e o profissional confirma o pagamento manualmente após analisar o comprovante. O sistema não consulta o banco, não processa Pix dinâmico e não confirma transferências automaticamente.

## Estado técnico e arquitetura

O sistema legado usa PHP com MVC customizado e PDO. A arquitetura de microsserviços da entrega é ativada pelo arquivo adicional `compose.microservices.yaml`: o **core PagueProf** permanece um serviço PHP MVC; o **notification-service** é um serviço independente com imagem Docker e API HTTP próprias e banco MariaDB separado. O core solicita a entrega por REST interno com token. O microsserviço não lê tabelas do core. Nginx é a camada de apresentação, os dois serviços compõem a camada de backend e cada serviço mantém seu próprio banco.

O perfil original, usado na demo que o usuário já confirmou, permanece intacto em `compose.yaml` e no override local `compose.local.yaml`; é o fallback. O modo de microsserviços foi criado como implementação opt-in nesta cópia e ainda precisa ser testado no computador da equipe. O core não foi integralmente decomposto: regras de cobrança, comprovantes, interface e a fila legada continuam no monólito. Não há broker, entrega assíncrona, alta disponibilidade ou escala horizontal implementadas. O serviço novo envia e-mail de forma síncrona e registra o resultado em seu próprio banco. O dashboard Grafana existente ainda monitora o banco core; não se deve dizer que ele consulta o banco de notificações.

![Diagrama da arquitetura do PagueProf](docs/arquitetura.png)

Veja `docs/arquitetura.mmd` para a fonte do diagrama e `notification-service/README.md` para o contrato HTTP.

## Componentes e fluxos

- `frontend`: Nginx entrega CSS/JavaScript e encaminha somente `index.php` por FastCGI ao PHP-FPM.
- `app`: PHP-FPM roda `index.php`, Controllers, Models e Views; acessa MySQL por PDO na rede Docker privada.
- `db`: MySQL 8.4 com volume persistente; o schema `database/estrutura.sql` e o usuário read-only do Grafana são criados no primeiro início de um volume vazio.
- `notifications-worker`: permanece no perfil legado, acionado manualmente para demonstração; no perfil de microsserviços, o core chama o serviço HTTP independente.
- `notification-service`: API PHP com código e build próprios; persiste notificações SMTP em `notification-db`, seu banco próprio. Não lê o banco core.
- `grafana`: dashboard provisionado consulta `cobrancas` e `notificacoes_email` usando conta somente leitura; a fonte de dados só está funcional depois que Compose inicia o banco e o schema.

Fluxo do perfil legado: navegador → Nginx → core → banco core; o worker antigo permanece acoplado ao banco. Fluxo do perfil microserviços: navegador → Nginx → core → banco core; para envio, o core faz chamada REST autenticada ao `notification-service`, que registra e entrega a mensagem usando seu banco próprio e SMTP configurado. O Grafana existente consulta somente o banco core. Logs técnicos estão no stdout/stderr; o serviço não grava corpo das mensagens no log.

## Executar localmente

Pré-requisitos: Docker Engine e Docker Compose v2. Execute da raiz do repositório. Não é necessário Composer.

1. Gere configuração privada com senhas aleatórias, sem exibi-las no terminal:

   ```bash
   python3 scripts/preparar-demo.py
   ```

2. O script não sobrescreve `.env` existente e cria o arquivo com permissões privadas. Se preferir criar manualmente, copie `config/.env.example`, gere senhas fortes e novas para os campos de banco e token e deixe SMTP em branco para não enviar e-mails reais. Mantenha `.env` fora do Git.
3. Para o fallback original, valide sem imprimir a configuração resolvida e construa/inicie:

   ```bash
   docker compose config --quiet
   docker compose up -d --build
   docker compose ps
   ```

4. Abra `http://localhost:8080`. Crie uma conta fictícia e cadastre cliente/cobrança de teste. A porta do app e do Grafana está vinculada por padrão somente ao loopback local. Para acessar uma instância AWS, use um túnel SSH autorizado em vez de abrir portas administrativas na internet.
5. Abra Grafana em `http://localhost:3000` com o usuário definido em `.env`; o dashboard `PagueProf — operação da demonstração` é provisionado em **Dashboards → PagueProf**. A senha do Grafana nunca deve ser a senha do banco.
6. O worker legado é opcional e envia mensagens se SMTP real estiver configurado. Não o execute durante testes de arquitetura nem contra endereços sem autorização.

   ```bash
   docker compose --profile jobs run --rm notifications-worker
   ```

7. Para ver logs operacionais sem despejar dados de configuração:

   ```bash
   docker compose logs --tail=100 frontend app db grafana
   ```

   Revise e sanitize logs antes de capturá-los ou versioná-los. Não execute o worker contra SMTP pessoal ou dados de produção.

O primeiro boot importa `database/estrutura.sql` somente se o volume MySQL estiver vazio. Não apague volumes se houver dados a preservar. Para reiniciar o ambiente de demonstração e descartar os dados, `docker compose down -v` remove banco, comprovantes e estado do Grafana; só use esse comando quando puder perder todos esses dados.

## Ativar o perfil de microsserviços — somente após preservar a demo funcional

O perfil novo usa seu próprio volume `notification_db_data`. Não remova volumes e não use `down -v`. Antes de começar, confirme que o fallback permanece disponível e faça uma cópia de segurança do `.env` sem compartilhá-la. Na cópia de trabalho do projeto, defina três segredos novos no `.env`: `NOTIFICATION_DB_PASSWORD`, `NOTIFICATION_DB_ROOT_PASSWORD` e `NOTIFICATION_API_TOKEN`. Não reutilize a senha SMTP. Deixe as variáveis SMTP vazias durante a validação inicial.

No PowerShell, a partir da raiz do repositório, rode:

```powershell
docker compose -f compose.yaml -f compose.local.yaml -f compose.microservices.yaml config --quiet
docker compose -f compose.yaml -f compose.local.yaml -f compose.microservices.yaml build app notification-service
docker compose -f compose.yaml -f compose.local.yaml -f compose.microservices.yaml up -d
docker compose -f compose.yaml -f compose.local.yaml -f compose.microservices.yaml ps
```

O override `compose.local.yaml` é necessário no computador da equipe porque seleciona MariaDB 11.4 e porta local alternativa. Confira o estado saudável dos serviços e consulte `http://localhost:18080` e `http://localhost:3000`. O microsserviço não será testado enviando mensagens automaticamente. Para demonstrar um e-mail, use apenas uma caixa autorizada e confira o destinatário e o `.env` antes de executar uma ação que envie.

Não execute o `notifications-worker` legado enquanto o perfil de microsserviços estiver ativo. Os dois caminhos poderiam disputar a mesma fila e provocar envio duplicado. Escolha um perfil por vez.

Para voltar ao fallback, pare somente os serviços, sem remover os volumes:

```powershell
docker compose -f compose.yaml -f compose.local.yaml -f compose.microservices.yaml stop
docker compose -f compose.yaml -f compose.local.yaml up -d
```

Os comandos devem ser executados com a mesma lista de arquivos Compose e a mesma pasta do projeto. Não use `docker compose down -v`, `docker volume rm` nem reset do Docker Desktop. Essa implementação ainda precisa ser validada em Windows/Docker Desktop antes de ser apresentada como executada.

## Configuração e segurança

- `config/.env.example` é apenas modelo. O ZIP de origem continha um `.env` preenchido; ele foi retirado desta distribuição. Não restaure aquele arquivo nem publique o ZIP original.
- O pacote também exclui os arquivos antigos de `storage/comprovantes/`. O volume `storage_data` é privado do Docker e preserva uploads somente durante a demo.
- `.dockerignore` omite `.env`, ZIPs, logs e comprovantes das imagens. `.gitignore` protege os mesmos itens no repositório. Antes de push, valide `git ls-files .env storage/comprovantes` e `git status --short --ignored`.
- Nginx bloqueia acesso HTTP a `.env`, `app/`, `config/`, `database/`, `docs/`, `scripts/` e `storage/`; apenas `index.php` passa ao PHP-FPM. Confirme esses bloqueios antes de qualquer apresentação pública.
- MySQL não publica porta do host. Grafana e aplicação ficam presos a `127.0.0.1`; prefira SSH tunnel quando o ambiente for remoto. Não abra `3306`, `3000` ou `9000` no grupo de segurança.
- Não inclua e-mails, clientes, comprovantes, IPs, IDs de conta, credenciais, tokens ou capturas de login nas evidências.
- `SMTP_HOST`, usuário, senha e remetente são opcionais. Sem SMTP, notificações podem falhar; use essa condição como demonstração de falha controlada, não como prova de e-mail enviado.

## Logs, eventos e observabilidade

O dashboard `observability/grafana/dashboards/pagueprof.json` contém contagem de cobranças, cobranças agrupadas por status, notificações por tipo/status e eventos recentes. Os painéis consultam as tabelas reais `cobrancas` e `notificacoes_email` via usuário MySQL `grafana_ro`, com permissão `SELECT`. Não há séries temporais de infraestrutura nem evidência de dashboard capturada neste pacote: a equipe deve iniciar o sistema, gerar ações reais com dados de demo, abrir o dashboard e salvar uma captura em `docs/evidencias/grafana-dashboard.png`.

O worker imprime um resumo de processados/falhas/ignorados no log de contêiner. Consulte [`docs/observabilidade.md`](docs/observabilidade.md) para gerar e sanitizar evidências. Arquivos `README` nos diretórios de evidência são instruções, não substituem capturas ou logs de uma execução real.

## Alta disponibilidade e escalabilidade

Esta configuração é uma prova de conceito em **um único host**, com uma instância MySQL e volumes locais: tem ponto único de falha e **não implementa alta disponibilidade**. O Compose reinicia contêineres conforme a política configurada, mas isso não protege contra falha da VM, perda do disco, indisponibilidade da região ou corrupção lógica.

Para evoluir, separar serviços por contrato, tornar sessões compartilháveis/externas, mover uploads para armazenamento de objetos, aplicar migrações versionadas e segredos gerenciados, usar banco gerenciado com backup/replica se autorizado, implantar mais de uma réplica web atrás de balanceamento e definir métricas/alertas. Não alegar que essas medidas foram implantadas ou testadas na atividade se forem apenas propostas.

## Deploy no AWS Academy

Consulte [`docs/deploy-aws-academy.md`](docs/deploy-aws-academy.md). A configuração não presume que o Learner Lab permita EC2, IP público, portas, Docker ou serviços gerenciados. Confirme o painel do lab e os limites antes de criar recursos. Se EC2/Docker não estiver disponível, execute localmente com Compose e documente essa limitação; não invente URL AWS. O roteiro de até 20 minutos está em [`docs/roteiro-apresentacao.md`](docs/roteiro-apresentacao.md); ele orienta, mas não substitui, a preparação dos slides/PDF da equipe.

## Equipe e RACI

O RACI atual da atividade está em [`docs/RACI.md`](docs/RACI.md). O repositório herdado tinha nomes de outro grupo; foram removidos do README da atividade. Filipe Lucarelli e Henrique Mello devem, cada um, enviar a URL final do mesmo repositório Git no Blackboard.

## Conteúdo do repositório

- `app/`, `assets/`, `index.php`: aplicação existente.
- `database/`: schema inicial e migrações.
- `Dockerfile`, `compose.yaml`, `infra/`: serviços de execução.
- `observability/`: fonte de dados, provisionamento e dashboard Grafana.
- `docs/`: arquitetura, RACI, seis sprints, AWS, observabilidade, evidências, checklist do lab e roteiro de apresentação.
- `storage/comprovantes/`: diretório vazio de runtime; não enviar comprovantes reais.
