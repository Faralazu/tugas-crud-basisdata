import os
from pathlib import Path

_env_file = Path(__file__).resolve().parent / '.env'
if _env_file.exists():
    for line in _env_file.read_text(encoding='utf-8').splitlines():
        line = line.strip()
        if line and not line.startswith('#') and '=' in line:
            k, v = line.split('=', 1)
            os.environ.setdefault(k.strip(), v.strip())


class Config:
    # SECRET_KEY wajib diisi agar fitur flash (berbasis session) dapat dipakai
    SECRET_KEY = os.environ.get('SECRET_KEY', 'ganti-dengan-kunci-rahasia')

    DB_HOST = os.environ.get('DB_HOST', 'localhost')
    DB_USER = os.environ.get('DB_USER', 'root')
    DB_PASSWORD = os.environ.get('DB_PASSWORD', '')
    DB_NAME = os.environ.get('DB_NAME', 'db_perpustakaan')
