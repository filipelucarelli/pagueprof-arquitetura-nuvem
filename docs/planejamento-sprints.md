# Seis sprints — entrega de Arquiteturas de Computação em Nuvem

**Equipe:** Filipe Lucarelli e Henrique Mello. **Apresentação:** 04/12/2026, duração máxima de 20 minutos. O plano organiza o trabalho desta disciplina; não afirma que as tarefas já foram concluídas.

| Sprint | Datas | Objetivo | Responsável principal | Aceite mínimo |
|---|---|---|---|---|
| S1 — Inventário seguro | 27/11 | Auditar PHP MVC, schema, secrets, arquivos de comprovante, escopo e cenário hipotético | Filipe | Cópia sanitizada; fluxo escolhido; limites do monólito documentados |
| S2 — Contêineres e três camadas | 27–28/11 | PHP-FPM + Nginx + MySQL com Compose, rede interna, volume e worker opcional | Henrique | App sobe localmente, cria cobrança fictícia e não expõe arquivos privados |
| S3 — Observabilidade | 29/11 | Logs de execução e dashboard Grafana consultando banco real | Henrique | Ação real altera painel; captura/log ainda pendentes até execução |
| S4 — Verificar e implantar | 30/11–01/12 | Iniciar Learner Lab, confirmar restrições e implantar em EC2 somente se permitido | Filipe (A), Henrique (R) | Decisão AWS/local registrada; deploy só declarado se validado |
| S5 — Testes e demo | 02/12 | Teste ponta a ponta, evidências reais, revisão de segurança e gravação de contingência | Ambos | Demo reproduzível, evidência sanitizada, limitações honestas |
| S6 — Apresentar e entregar | 03–04/12 | Slides/PDF, ensaio, congelamento e submissão individual do link no Blackboard | Filipe e Henrique | Ensaio abaixo de 20 min; ambos confirmam sua própria submissão |
| S7 — Microsserviço de notificações | 03/12 | Extrair entrega de e-mail para serviço com imagem, API HTTP, banco e rede próprios, em Compose adicional | Henrique (R), Filipe (A) | Serviço sobe isolado, valida contrato e não expõe segredo; demo original preservada como fallback |

## Detalhe de execução e definição de pronto

### S1 — Inventário seguro

Confirmar as funcionalidades do sistema que serão mostradas, escolher um cenário fictício e percorrer o caminho de criar cobrança. Não publicar `.env` nem arquivos em `storage/comprovantes/`. Confirmar que o README não mantém o roster antigo do projeto anterior.

**Pronto quando:** código e demo alvo estão entendidos, segredos/uploads removidos da distribuição, repositório correto definido e limite de microsserviços descrito sem exageros.

A S7 responde ao requisito explícito de arquitetura de microsserviços. Ela foi implementada nesta cópia de trabalho e ainda precisa ser executada e validada no computador da equipe; até lá, não declarar como demonstração executada. O perfil original continua sendo o retorno seguro.

### S2 — Contêineres

Separar no Compose Nginx (entrada web), PHP-FPM (aplicação) e MySQL (dados). O worker CLI roda sob perfil opcional. Subir a partir de um banco vazio e testar bloqueio HTTP de `.env`, `app/`, `database/`, `docs/`, `scripts/` e `storage/`.

**Pronto quando:** `docker compose config --quiet`, `docker compose up -d --build`, `docker compose ps` e fluxo de login/cobrança funcionam localmente.

### S3 — Logs e dashboard

Executar o fluxo com dados de demonstração. Consultar no Grafana contagem de cobranças por status e notificações por tipo/status; revisar logs do Nginx, PHP-FPM e worker. O screenshot deve ser tirado após esses dados existirem, não a partir do JSON provisionado em branco.

**Pronto quando:** a dupla comprova a origem dos dados e salva screenshot e log reais, sanitizados, em `docs/evidencias/`.

### S4 — AWS condicional

Iniciar o Learn Lab pelo Canvas e confirmar tempo/créditos, região, EC2, rede, Docker e meios de acesso. Não assumir IAM, serviços gerenciados, porta aberta ou tipo de instância. Implantar somente se todos os itens necessários forem permitidos. Caso contrário, apresentar demo Compose local e registrar a limitação observada.

**Pronto quando:** recursos AWS usados são realmente iniciados e testados ou o caminho local é declarado como alternativa, sem inventar URL.

### S5 — Segurança e demonstração

Validar persistência após reiniciar contêineres, registrar falha controlada do worker sem SMTP, confirmar que não há credenciais em Git, logs ou screenshots, e ensaiar demo de até quatro minutos para caber no roteiro de 20 minutos.

**Pronto quando:** clone limpo consegue iniciar a demo seguindo o README e evidências correspondem ao ambiente executado.

### S6 — Apresentação e Blackboard

Apresentar problema, três camadas, componentes/stack, fluxo, aplicação, logs, dashboard, infraestrutura realmente usada, HA/escalabilidade implementadas ou propostas e limitações do legado. Exportar para PPT/PDF. Cada integrante envia a URL final do mesmo repositório Git na atividade do Blackboard.

**Pronto quando:** apresentação ensaiada, cópia offline disponível, URL acessível aos dois e duas confirmações individuais de envio registradas.
