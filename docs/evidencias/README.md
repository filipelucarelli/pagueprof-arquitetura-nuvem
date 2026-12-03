# Evidências da atividade

O usuário informou que salvou uma captura real do dashboard preenchido e preparou logs. Esses arquivos não estão disponíveis nesta cópia do sandbox. Antes de enviar o repositório, confirme que `grafana-dashboard.png` e `logs-sanitizados.txt` foram copiados para cá e que não contêm dados pessoais, destinatários, credenciais ou segredos. A confirmação de que foram salvos vem do usuário; não alegar que foram inspecionados aqui.

Para os logs, remova nomes, endereços de e-mail, mensagens com conteúdo pessoal, IPs, IDs AWS, cabeçalhos SMTP, tokens e senhas. Não inclua dumps de banco, comprovantes reais, `.env`, exports de sessão AWS nem cookies.

A captura de Grafana evidencia apenas os painéis e dados que aparecem no dashboard. O dashboard existente consulta o banco core; não consulta o banco separado do `notification-service`. Se o perfil de microsserviços for executado, registre essa limitação e colete separadamente logs do serviço, sem alegar que a imagem do Grafana demonstra métricas do serviço.

Consulte `lab-checklist.md` para o estado confirmado por relato do usuário e para o estado não verificado do AWS Academy Learn Lab.
