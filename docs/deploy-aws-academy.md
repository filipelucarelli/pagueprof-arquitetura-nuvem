# Deploy do PagueProf — AWS Academy Learn Lab

**Este guia não presume que a conta do curso tenha EC2, Docker, rede pública, cotas ou crédito suficientes.** O lab de vocês precisa estar iniciado e as opções confirmadas na console antes de criar qualquer recurso. Se um item não estiver disponível, use a alternativa Docker local da seção 8.

O pacote usa Nginx, PHP-FPM, MySQL, Grafana e uma tarefa CLI opcional em Docker Compose. O app e Grafana ficam vinculados por padrão a `127.0.0.1` na VM; assim, para navegador remoto, a rota recomendada é um túnel SSH autorizado. As portas 3306, 3000 e 9000 não são publicadas para a internet. Security groups controlam tráfego de entrada/saída e funcionam como firewall virtual EC2 [2].

## Etapa A — preparar o pacote no seu computador

1. Use a cópia do repositório em que este README existe. O ZIP original herdado continha `.env` e comprovantes; a distribuição atual os removeu. Nunca recupere o `.env` anterior nem os arquivos privados de comprovante.
2. Revise `git remote -v` e README para confirmar o repositório autorizado à dupla. O remoto do projeto anterior não é assumido como correto. Filipe e Henrique são os integrantes desta atividade.
3. Gere segredos locais para a demonstração, sem mostrá-los em chat ou commit:

   ```bash
   python3 scripts/preparar-demo.py
   ```

   O script cria `.env` com permissões privadas, imprime apenas uma confirmação e não sobrescreve arquivo existente. Se preferir, copie `config/.env.example` manualmente para `.env` e crie valores aleatórios fortes para as quatro senhas vazias. Deixe SMTP em branco para não enviar mensagens reais.
4. Teste localmente com Docker Compose v2 antes da nuvem. Isso reduz risco de gastar tempo/créditos do lab depurando código.

## Etapa B — iniciar Learner Lab pelo Canvas

1. Abra o [AWS Academy Canvas](https://awsacademy.instructure.com/login/canvas) e autentique-se diretamente no navegador seguro. Não compartilhe senha, MFA, access key, secret key, session token ou arquivo `.pem`.
2. Entre no curso correto e abra o link/módulo **Learner Lab**.
3. Clique em **Start Lab/Iniciar Lab**, aguarde estado ativo e use o botão/link **AWS Console** oferecido pelo curso.
4. Antes de criar recursos, registre em `docs/evidencias/lab-checklist.md` região, tempo restante, limites/créditos, políticas de encerramento e serviços que estão visivelmente disponíveis. Confirme EC2, AMI Amazon Linux, tipo de instância, VPC/sub-rede, conectividade, security groups, mecanismo de acesso e se instalação de Docker/Compose é permitida.
5. Não crie recursos não liberados, não altere IAM para contornar bloqueios e não suponha que RDS, ECS/EKS, balanceadores, CloudWatch ou IP público estejam habilitados. Se EC2 ou Docker estiverem bloqueados ou o tamanho permitido for insuficiente para PHP+MySQL+Grafana, use Docker local.

## Etapa C — EC2 somente se permitido

1. Na console, abra **EC2 → Instances → Launch instance**. Dê um nome de demo como `PagueProf-demo`. Escolha uma AMI Amazon Linux realmente disponível e autorizada pelo lab; as instruções abaixo para instalar Docker referem-se a Amazon Linux 2023 [1].
2. Escolha um tipo que exista no lab e tenha memória para os contêineres selecionados. Não use tipo caro/maior sem conferir o crédito e as regras. Se não couber, pare e use a alternativa local.
3. Use a VPC/sub-rede permitida. Evite IP público se não precisar. Crie/use uma chave apenas conforme o mecanismo oferecido pelo curso; salve o `.pem` somente no computador e ajuste as permissões. Nunca o versione.
4. Crie um security group com TCP 22 (SSH) de **My IP** apenas, se a conexão SSH for permitida. Não abra 0.0.0.0/0 para SSH. Não abra 3306, 3000 ou 9000. Como o app e Grafana ficam em loopback da VM, não é preciso regra pública para 8080/3000.
5. Revise recurso, região e eventuais avisos de custo do lab. Lance somente se estiver dentro dos limites. Aguarde estado `running` e verificações saudáveis.

## Etapa D — conectar e instalar Docker

1. Use **Connect** na EC2 e o método permitido. Para usar túnel SSH a partir do seu computador, é necessário acesso SSH de origem restrita e o arquivo de chave autorizado. O usuário padrão de Amazon Linux costuma ser `ec2-user`; confira a AMI escolhida.
2. Em Amazon Linux 2023, se a instalação estiver permitida, a documentação AWS mostra atualização dos pacotes, instalação Docker, início do serviço e inclusão de `ec2-user` no grupo `docker` [1]:

   ```bash
   sudo yum update -y
   sudo yum install -y docker
   sudo service docker start
   sudo usermod -aG docker ec2-user
   ```

3. Saia e reconecte para aplicar o grupo Docker. Confira:

   ```bash
   docker ps
   docker compose version
   ```

   A segunda linha precisa identificar Docker Compose v2. Se não existir, não baixe scripts de origem desconhecida nem presuma que o plugin será permitido; siga a instalação aprovada pelo curso ou pare e use Docker local.

## Etapa E — transferir e iniciar o Compose

1. Transfira somente o clone sanitizado do repositório (ou a distribuição de código sem `.env`, comprovantes e ZIP). Use SCP/um método autorizado pelo curso. Não copie o ZIP original. No diretório recebido, verifique que `config/.env.example` existe e que `.env` não veio do computador.
2. Crie o `.env` na VM:

   ```bash
   python3 scripts/preparar-demo.py
   ```

   O gerador cria valores novos. Não mostre a saída do arquivo nem use credenciais da hospedagem. Ele mantém SMTP vazio.
3. O padrão `APP_URL=http://localhost:8080` funciona com túnel SSH. Se alterar a URL ou porta, faça isso apenas no `.env` privado e confirme que corresponde ao acesso de demonstração.
4. Valide a configuração sem imprimir valores e suba serviços:

   ```bash
   docker compose config --quiet
   docker compose up -d --build
   docker compose ps
   ```

5. Aguarde `db` saudável e `frontend` ativo. O primeiro boot de um volume MySQL vazio aplica `database/estrutura.sql` e cria usuário MySQL somente leitura para o Grafana. Se já houver volume anterior, scripts de inicialização do MySQL não rodam de novo; não apague um volume que contenha dados a preservar.
6. Faça o túnel a partir do seu computador, adaptando arquivo/host de acordo com EC2 e as instruções do curso:

   ```bash
   ssh -i ./chave-do-lab.pem -N \
     -L 8080:127.0.0.1:8080 \
     -L 3000:127.0.0.1:3000 \
     ec2-user@ENDERECO_DA_EC2
   ```

   Não inclua chave, IP de conta, host com token ou qualquer segredo em issue/chat. Mantenha o terminal do túnel aberto. No seu navegador local, abra `http://localhost:8080` para a aplicação e `http://localhost:3000` para Grafana.
7. Se o seu curso oferecer somente conexão pelo navegador e não permitir o túnel, não abra a porta pública sem autorização. Use o método de acesso/encaminhamento que o curso permitir ou execute a demonstração local.

## Etapa F — validar aplicação, logs e dashboard

1. Cadastre usuário profissional, cliente e cobrança com dados fictícios. Não use e-mails de clientes reais, Pix de cliente real, comprovante real ou senha da KingHost.
2. Abra Grafana com o usuário `GRAFANA_ADMIN_USER` do `.env` e a senha gerada privadamente. Abra o dashboard **PagueProf — operação da demonstração** na pasta **PagueProf**. Ele consulta `cobrancas` e `notificacoes_email` no MySQL com usuário read-only.
3. Confira contagem total, distribuição por status e notificações por tipo/status. O painel deve refletir a ação real que acabou de fazer.
4. Opcionalmente, para executar processamento da fila uma única vez, use:

   ```bash
   docker compose --profile jobs run --rm notifications-worker
   ```

   Sem SMTP configurado, pode haver falha registrada. Descreva como falha ou simulação, não como e-mail entregue.
5. Capture screenshot real do Grafana e salve em `docs/evidencias/grafana-dashboard.png`. Colete `docker compose logs --tail=100 frontend app db grafana` e a saída do worker; revise/sanitize antes de salvar `docs/evidencias/logs-sanitizados.txt`. A configuração do dashboard no Git não substitui a captura real.
6. Teste que paths internos não são servidos por HTTP:

   ```bash
   for p in /.env /app/ /config/ /database/ /docs/ /scripts/ /storage/; do
     printf '%s ' "$p"; curl -s -o /dev/null -w '%{http_code}\n' "http://localhost:8080$p"
   done
   ```

   Respostas devem negar o acesso (403/404); nunca publicar conteúdo de arquivo. Verifique que `docker compose ps` continua saudável e que dados persistem após reiniciar contêineres, sem destruir volumes.

## Etapa G — parada, custo e conclusão

1. Depois da evidência/apresentação, pare ou encerre os recursos conforme as instruções do Learner Lab. Em geral, uma instância em execução pode consumir recursos/créditos; não a deixe ligada sem necessidade. Confira também a situação do volume e demais recursos criados.
2. `docker compose down` para contêineres/rede mantendo os volumes. `docker compose down -v` também apaga volume de banco, uploads e Grafana; use apenas se a equipe aceitar descartar todos os dados demo.
3. No Blackboard, Filipe e Henrique enviam individualmente a URL do mesmo repositório Git e confirmam cada um seu recibo de submissão.

## Alternativa quando o lab não permite

Execute exatamente o mesmo `docker compose` localmente com dados fictícios. Grave a tela da aplicação, logs e dashboard Grafana enquanto o ambiente está realmente ativo. No slide de infraestrutura, mostre a limitação observada no lab e diga que a execução demonstrada foi local. Não invente URL AWS, serviço gerenciado ou HA.

## Limites arquiteturais para a apresentação

O Nginx é a camada de apresentação; o core PHP e o `notification-service` formam o backend; cada serviço tem seu banco. O serviço de notificações tem imagem, API HTTP autenticada e banco próprios, e não consulta tabelas do core. O core continua MVC monolítico, e a decomposição cobre apenas a entrega de e-mails. Este pacote não instala cluster, load balancer, broker ou banco replicado; a entrega SMTP do serviço é síncrona. Portanto, HA e escala horizontal são propostas futuras, não funcionalidades medidas. Apresente essa distinção claramente ao professor.

Para subir o perfil de microsserviços em uma instância autorizada, use os três arquivos Compose indicados no README e defina os segredos do serviço no `.env` da instância. O `notification-service` não publica porta no host; o acesso é apenas pela rede interna do Compose. Mantenha o perfil original como retorno caso a instância tenha pouca memória.

## Referências técnicas

[1]: https://docs.aws.amazon.com/serverless-application-model/latest/developerguide/install-docker.html "Documentação AWS para Docker em Amazon Linux 2023"
[2]: https://docs.aws.amazon.com/AWSEC2/latest/UserGuide/ec2-security-groups.html "Security groups para instâncias EC2"
