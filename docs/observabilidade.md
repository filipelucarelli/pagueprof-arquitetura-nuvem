# Observabilidade da demonstração

A configuração provisiona um datasource MySQL e um dashboard Grafana. Ela observa registros funcionais do PagueProf; não monitora CPU, memória, disponibilidade da VM ou métricas de infraestrutura. As evidências só passam a existir depois da execução real.

## O que o dashboard consulta

O dashboard `PagueProf — operação da demonstração`, na pasta `PagueProf`, consulta as tabelas `cobrancas` e `notificacoes_email`. Mostra a quantidade total de cobranças, cobranças agrupadas por status, notificações agrupadas por tipo/status e os eventos mais recentes da fila. Não mostra destinatários, texto de erro ou conteúdo de comprovantes.

O datasource usa `grafana_ro`, usuário criado na primeira inicialização de um volume MySQL vazio com permissão somente `SELECT`. O Grafana recebe sua senha pelo `.env` privado. Não publique exportações de configuração que possam conter credenciais.

No perfil opcional `compose.microservices.yaml`, o serviço de notificações grava adicionalmente no banco privado `notification-db`. O dashboard provisionado ainda não tem datasource nem painéis para esse banco; não o apresente como monitoramento do serviço. Os registros da API ficam disponíveis no banco isolado e os eventos técnicos nos logs do contêiner `notification-service`. Essa observabilidade é funcional/básica, sem métricas de infraestrutura, alertas ou tracing.

## Passos de demonstração

1. Inicie `docker compose up -d --build` e aguarde o banco ficar saudável.
2. Entre na aplicação em `http://localhost:8080` e cadastre um profissional, cliente e uma cobrança usando dados fictícios. Uma cobrança gera registros visíveis no banco; não representa um pagamento Pix liquidado.
3. Abra `http://localhost:3000`, autentique com a conta de administrador do `.env` e navegue até **Dashboards → PagueProf**.
4. Mostre como os painéis mudam após a ação na aplicação. Atualize a página se necessário. O painel da fila exibe estado/tentativas; esses campos não provam que um e-mail chegou ao destinatário.
5. Se for demonstrar o worker, execute `docker compose --profile jobs run --rm notifications-worker`. Sem servidor SMTP de teste, apresente eventual falha como falha controlada, não como entrega de e-mail.
6. Capture o dashboard visível após a consulta real em `docs/evidencias/grafana-dashboard.png`. Não edite contagens, não use mockup e não inclua credenciais ou dados pessoais na imagem.

Para testar a versão de microsserviços, use todos os arquivos Compose que constam no README. Primeiro valide somente `/health` e confirme o isolamento de rede/DB sem executar ações de envio. Testes SMTP devem ser feitos apenas depois de conferir credenciais privadas e destinatário permitido.

## Logs e eventos

Os contêineres enviam saídas para stdout/stderr. Inspecione o fluxo ao vivo com `docker compose logs -f frontend app db grafana` e pare com Ctrl+C; ou obtenha as últimas linhas com `docker compose logs --tail=100 frontend app db grafana`. Para a tarefa pontual, guarde também a saída de `docker compose --profile jobs run --rm notifications-worker`.

Antes de salvar evidências, remova endereços de e-mail, nomes, IPs, IDs da conta AWS, mensagens com dados pessoais, cabeçalhos SMTP, tokens, senhas e outros segredos. Salve somente linhas necessárias, em `docs/evidencias/logs-sanitizados.txt`. Não redirecione a saída integral para um arquivo sem revisá-la.

Para revisar logs do microsserviço, inclua `notification-service notification-db` no comando `docker compose logs`; confirme antes que a linha de comando usa exatamente os mesmos arquivos de Compose usados para iniciar o perfil.

## Limites

Esses painéis representam observabilidade básica de dados da aplicação. A configuração não instala Prometheus, CloudWatch Agent, alertas, rastreamento distribuído nem métricas de sistema. Para apresentar observabilidade de infraestrutura, a equipe precisaria usar ferramenta disponível e autorizada no ambiente e coletar evidência real. Isso não é requisito inventado pelo pacote.
