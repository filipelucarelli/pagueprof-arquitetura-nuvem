# Registro do ambiente de demonstração e AWS Academy Learn Lab

Este registro distingue a demonstração local já executada da eventual implantação no AWS Academy. Não registrar credenciais, senhas, endereços de e-mail de clientes, IDs de conta, IPs públicos, ARNs, tokens, chaves `.pem`, URLs de sessão ou outros dados pessoais.

## Demonstração local executada — relato do usuário

- Ambiente: computador Windows da equipe, com Docker Desktop e Docker Compose.
- Configuração usada: `compose.yaml` junto com `compose.local.yaml`.
- Serviços locais: Nginx, PHP-FPM, MariaDB 11.4 e Grafana.
- Endereços locais utilizados: aplicação em `http://localhost:18080`; Grafana em `http://localhost:3000`.
- Banco: MariaDB 11.4 usado como alternativa local. A imagem MySQL 8.4 apresentou falha ao iniciar (`mysqld` encerrou com código 139); a causa não foi determinada. O volume MySQL original foi preservado.
- Fluxo funcional: o usuário confirmou navegação, cadastro de conta fictícia e criação de três cobranças de demonstração; informou que o dashboard passou a exibir dados.
- SMTP: o usuário confirmou autenticação SMTP e informou que executou o worker, que funcionou. Nenhum endereço de e-mail ou segredo é registrado aqui.
- Pagamentos: as cobranças são registros de demonstração; QR Pix é estático e sem valor e a confirmação é manual. Não registrar como pagamento liquidado.
- Captura real do Grafana: o usuário informou que salvou a captura. Ela não está disponível nesta cópia do sandbox e a presença no repositório Git ainda precisa ser conferida pela equipe.
- Logs: o usuário informou ter preparado os logs. O conteúdo não está disponível para inspeção nesta cópia; confirmar sanitização e inclusão no repositório antes da entrega.
- Microsserviço de notificações: adicionado nesta cópia de trabalho como implementação opt-in em `notification-service/` e `compose.microservices.yaml`. Ainda não foi executado na máquina do usuário nem validado com SMTP.

## AWS Academy Learn Lab — ainda não verificado

O Learner Lab não foi iniciado nem inspecionado para esta atividade. Portanto, os itens abaixo permanecem **não confirmados**; não presumir disponibilidade, permissões ou créditos.

- Curso/atividade e sessão do lab: não verificados.
- Data/hora em que o lab ficou ativo: não iniciado/não verificado.
- Tempo ou expiração mostrados na tela: não verificados.
- Região mostrada no console: não verificada.
- Regras de créditos e encerramento: não verificadas.
- EC2 disponível e permitido: não confirmado.
- Tipos de instância permitidos: não confirmados.
- VPC, sub-rede, acesso SSH/túnel e IP público: não confirmados.
- Instalação de Docker/Compose e regras de entrada de rede: não confirmadas.
- Recursos AWS criados: nenhum confirmado.
- Deploy AWS: não realizado/confirmado.

## Próximas verificações

- A equipe deve comparar esta cópia com a demonstração já funcional antes de ativar o perfil adicional; `compose.yaml` original foi preservado como fallback.
- A execução do perfil com microsserviços e seus testes ainda precisa ser realizada com SMTP vazio ou apontado para um destino de teste autorizado. Não iniciar worker nem SMTP real sem revisar os destinatários.
- Confirmar localmente que a captura do Grafana e os logs sanitizados estão no repositório. A afirmação de que foram salvos vem do usuário; o agente não inspecionou esses arquivos.
- Atualizar a seção AWS somente depois de abrir o Learner Lab e observar os dados diretamente no ambiente.
