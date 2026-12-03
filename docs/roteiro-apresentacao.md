# Roteiro para apresentação — até 20 minutos

**Equipe:** Filipe Lucarelli e Henrique Mello · **Professor:** Eric Filippini · **Data:** 04/12/2026

Preparem uma demonstração ao vivo e uma gravação curta de contingência. Se o Learner Lab não permitir a execução, usem a gravação local e expliquem a limitação observada sem afirmar que houve deploy AWS. O roteiro é apoio; a dupla ainda precisa montar os slides/PDF finais e coletar capturas e logs reais.

## Sequência sugerida

**0:00–1:30 — Cenário e problema (Filipe).** Explique como o profissional autônomo organiza clientes e cobranças, e o problema de depender de planilhas e mensagens. Apresente o PagueProf como aplicação de apoio, não como processador bancário.

**1:30–3:00 — Escopo e arquitetura (Henrique).** Mostre o desenho em `docs/arquitetura.png`. Explique as três camadas: Nginx na apresentação, core PHP e serviço de notificações no backend, cada um com seu banco. Destaque que o `notification-service` tem imagem Docker, API HTTP autenticada e banco próprios, e não lê tabelas do core. Seja preciso: o core continua monólito MVC e a decomposição cobre o envio de e-mails, não todo o domínio. Diga também que o perfil de microsserviços foi implementado e ainda seria validado na máquina da equipe, enquanto a demo confirmada usa o perfil original.

**3:00–5:00 — Infraestrutura e stack (Filipe).** Explique Docker Compose e as redes/volumes. Diga onde a demonstração foi realmente executada: AWS EC2 somente se o Learner Lab liberou e a equipe implantou; caso contrário, ambiente local. Mostre somente os recursos que foram observados na console.

**5:00–9:00 — Aplicação e fluxo (Henrique).** Com dados fictícios, percorra cadastro/login, cliente e cobrança. Explique que o QR Pix é estático e sem valor e a confirmação é manual. Não use contas, comprovantes, valores ou dados reais.

**9:00–12:00 — Notificações, logs e eventos (Filipe).** Mostre a fila de notificações e a saída real do worker, se executado. Explique o contrato do serviço: o core envia destinatário, assunto e corpo com chave de idempotência; o serviço grava no banco próprio e entrega por SMTP. Se SMTP estiver ausente, explique que a tentativa falha e que não é prova de entrega de e-mail. Não exiba token, senha ou endereço de destinatário.

**12:00–14:30 — Monitoramento/Grafana (Henrique).** Abra a captura obtida durante execução ou o dashboard ainda ativo. Relacione painéis às tabelas e à ação demonstrada. Não use uma configuração JSON como se fosse evidência de dashboard executado.

**14:30–17:00 — Segurança e implantação (Filipe).** Resuma `.env` privado, valores novos, `.gitignore`, ausência de portas de banco/admin expostas e uso de túnel SSH quando autorizado. Informe as limitações reais encontradas no Learn Lab sem revelar IDs, chaves ou endereço público.

**17:00–19:00 — HA e escalabilidade (Henrique).** Seja explícito: a demo de host único não implementa alta disponibilidade nem escala horizontal. Explique brevemente caminhos futuros, como múltiplas réplicas web atrás de balanceador, estado compartilhado e banco com backup/replicação, condicionados a recursos autorizados.

**19:00–20:00 — Fechamento e contingência.** Reforce o cenário, aprendizados e limitações. Reservem tempo para perguntas. Não excedam o limite de 20 minutos.

## Conferência antes da apresentação

- Repositório privado ou público conforme autorização, URL conferida por ambos; cada integrante envia a URL no Blackboard.
- Repositório revisado para garantir que `.env`, segredos, comprovantes, dados pessoais, chaves e logs brutos não foram incluídos.
- Captura real do Grafana e logs/eventos reais sanitizados, ou explicação de que ainda faltam se não foi possível executar.
- Demo ao vivo testada no ambiente final; vídeo de contingência reproduzível.
- Afirmações AWS, custos, permissões, serviços, HA e escalabilidade verificadas contra o que foi realmente observado e executado.
