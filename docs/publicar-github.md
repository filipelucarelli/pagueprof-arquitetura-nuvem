# Publicar o PagueProf desta atividade no Git

Use o repositório Git autorizado pela dupla e pelo curso. Não presumir que o repositório indicado no README herdado pertence a esta equipe. Filipe Lucarelli e Henrique Mello precisam ter acesso de leitura e cada um submeter a URL final na própria atividade do Blackboard.

## Preparação

1. No clone correto, confirme branch e origem:

   ```bash
   git status --short --branch
   git remote -v
   ```

2. Confirme que `.env` foi criado localmente a partir do modelo e segue ignorado; não copie `.env` para um commit. O ZIP enviado continha `.env` e uploads em `storage/comprovantes/`; esta distribuição foi preparada sem esses arquivos.
3. Confira o índice Git antes de adicionar conteúdo:

   ```bash
   git ls-files .env storage/comprovantes
   git status --short --ignored
   ```

   `git ls-files` não deve listar `.env` nem comprovantes. Se listar arquivo que contenha segredo, remova-o do índice com `git rm --cached` e avalie a rotação da credencial caso ela tenha sido publicada.
4. Revise os arquivos adicionados e o diff:

   ```bash
   git diff --check
   git status --short
   git diff --name-only
   ```

5. Garanta que `config/.env.example` contém somente nomes de variáveis e campos vazios/fictícios. O JSON do Grafana, Compose, diagramas e instruções podem ser versionados; capturas e logs devem ser reais, sanitizados e sem dados pessoais.

## Commit e publicação

```bash
git add -A
git diff --cached --check
git diff --cached --name-only
```

Revise a lista staged. Se não houver `.env`, ZIP original, comprovantes, credenciais, logs brutos nem dumps com dados reais, crie commit e envie a branch combinada pela dupla. Não use `git push --force` para contornar permissão.

Se autenticação HTTPS for solicitada, conclua pelo gerenciador oficial de credenciais/GitHub CLI no seu computador. Nunca cole token ou senha em chat, issue, Trello, arquivo ou argumento de comando.

## Submissão no Blackboard

1. Copie a URL web do repositório final.
2. Filipe Lucarelli envia essa URL na própria entrega e confirma o recibo.
3. Henrique Mello envia a mesma URL na própria entrega e confirma o recibo.
4. Verifiquem que o professor consegue acessar o repositório conforme a configuração de visibilidade e as regras da disciplina.
