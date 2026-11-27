# Evidências a coletar depois de executar a demo

Este diretório contém apenas instruções e o checklist do lab. **Não há screenshot nem logs de execução real no ZIP inicial.** A dupla precisa gerar as evidências abaixo no ambiente que realmente usar.

1. `grafana-dashboard.png`: screenshot do Grafana conectado ao MySQL de demonstração depois de criar cobrança(s) e processar evento(s) reais.
2. `logs-sanitizados.txt`: resumo do stdout/stderr de `docker compose logs` e, se executado, do `notifications-worker`. Remova e-mails, nomes, mensagens SMTP, IPs, credenciais e qualquer dado pessoal.
3. `lab-checklist.md`: registro do que a dupla viu no Learner Lab, sem IDs/credenciais.

Não coloque mockup ou screenshot de tela vazia no lugar da evidência solicitada. Não versione dumps do banco, comprovantes reais, `.env`, exports de sessão AWS, cookies ou tokens. O arquivo de dashboard em `observability/grafana/dashboards/` é configuração provisionável, não é screenshot de monitoramento.
