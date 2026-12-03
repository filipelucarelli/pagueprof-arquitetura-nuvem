# Microsserviço de entrega de notificações

Serviço independente em PHP 8.3, com imagem Docker própria, API HTTP interna e banco MariaDB próprio. Não consulta tabelas nem inclui arquivos do PagueProf MVC. Recebe uma mensagem explícita do core, registra a tentativa no seu banco e realiza a entrega SMTP. A chave de idempotência evita duplicar reenvios já entregues.

## Contrato

- `GET /health`: verificação de saúde sem autenticação.
- `POST /v1/notifications`: requer `Authorization: Bearer <token>` e JSON `{ "to": "...", "subject": "...", "body": "...", "idempotency_key": "64 caracteres hexadecimais" }`.
- Respostas: `200 delivered`, `401 unauthorized`, `409 delivery_in_progress`, `422 invalid_payload`, `502 delivery_failed`, `503 service_unavailable`.

A entrega SMTP é síncrona neste protótipo. O serviço tem persistência e idempotência, mas não implementa broker, entrega assíncrona, retentativa automática, alta disponibilidade ou escala horizontal. Não guardar mensagens com dados pessoais desnecessários.
