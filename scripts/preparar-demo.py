#!/usr/bin/env python3
"""Cria .env de demonstração com segredos aleatórios, sem exibi-los no terminal."""
from pathlib import Path
import os
import secrets

ROOT = Path(__file__).resolve().parent.parent
TEMPLATE = ROOT / "config" / ".env.example"
OUTPUT = ROOT / ".env"

if OUTPUT.exists():
    raise SystemExit(".env já existe; não foi alterado. Mantenha-o privado.")
if not TEMPLATE.is_file():
    raise SystemExit("Modelo config/.env.example não encontrado.")

text = TEMPLATE.read_text(encoding="utf-8")
values = {
    "DB_PASS": secrets.token_hex(24),
    "DB_ROOT_PASS": secrets.token_hex(24),
    "GRAFANA_ADMIN_PASSWORD": secrets.token_hex(24),
    "GRAFANA_DB_PASSWORD": secrets.token_hex(24),
    "NOTIFICATION_DB_PASSWORD": secrets.token_hex(24),
    "NOTIFICATION_DB_ROOT_PASSWORD": secrets.token_hex(24),
    "NOTIFICATION_API_TOKEN": secrets.token_hex(32),
}
lines = []
for line in text.splitlines():
    if "=" in line and not line.lstrip().startswith("#"):
        key = line.split("=", 1)[0].strip()
        if key in values:
            line = f"{key}={values[key]}"
    lines.append(line)

fd = os.open(OUTPUT, os.O_WRONLY | os.O_CREAT | os.O_EXCL, 0o600)
with os.fdopen(fd, "w", encoding="utf-8", newline="\n") as stream:
    stream.write("\n".join(lines) + "\n")
print("Arquivo .env de demonstração criado com permissões privadas. Segredos não foram exibidos.")
