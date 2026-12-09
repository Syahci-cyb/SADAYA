#!/usr/bin/env bash
# =============================================================================
# MPS Indonesia - Setup Queue Worker (Supervisor)
# -----------------------------------------------------------------------------
# Menanya path project, menulis konfigurasi Supervisor, memuat & menjalankan
# worker, lalu mengecek status. Jalankan SEKALI di server (VPS/Cloud) via SSH.
#
# Penggunaan:
#   bash setup-worker.sh
#   (atau: chmod +x setup-worker.sh && ./setup-worker.sh)
# =============================================================================
set -e

# --- Warna output (jika terminal mendukung) -----------------------------------
if [ -t 1 ]; then
    C_RED=$'\e[31m'; C_GRN=$'\e[32m'; C_YEL=$'\e[33m'; C_BLU=$'\e[34m'; C_RST=$'\e[0m'
else
    C_RED=""; C_GRN=""; C_YEL=""; C_BLU=""; C_RST=""
fi

info()  { echo "${C_BLU}[INFO]${C_RST} $1"; }
ok()    { echo "${C_GRN}[OK]${C_RST}   $1"; }
warn()  { echo "${C_YEL}[WARN]${C_RST} $1"; }
fail()  { echo "${C_RED}[ERROR]${C_RST} $1"; }

# --- 0. Cek user root / sudo ------------------------------------------------
echo
info "Script akan menginstal dan mengelola Supervisor (butuh sudo/root)."
if [ "$(id -u)" -eq 0 ]; then
    SUDO=""
else
    if command -v sudo >/dev/null 2>&1; then
        SUDO="sudo"
    else
        fail "Jalankan sebagai root, atau pastikan 'sudo' tersedia."
        exit 1
    fi
fi

# --- 1. Tanya path project Laravel ------------------------------------------
echo
read -r -p "Path absolut folder project Laravel (contoh: /home/usernamme/public_html): " PROJECT_DIR
PROJECT_DIR="${PROJECT_DIR%/}"
if [ ! -f "$PROJECT_DIR/artisan" ]; then
    fail "Tidak menemukan file 'artisan' di '$PROJECT_DIR'. Periksa path-nya."
    exit 1
fi
info "Project ditemukan di: $PROJECT_DIR"

# --- 2. Tanya jumlah worker (opsional) ---------------------------------------
echo
read -r -p "Jumlah worker paralel [4]: " NUMPROCS
NUMPROCS="${NUMPROCS:-4}"
case "$NUMPROCS" in
    ''|*[!0-9]*) warn "Input tidak valid, pakai default 4"; NUMPROCS=4 ;;
esac

# --- 3. Cek & install Supervisor ----------------------------------------------
echo
info "Memeriksa Supervisor..."
if ! command -v supervisorctl >/dev/null 2>&1 && ! command -v supervisord >/dev/null 2>&1; then
    warn "Supervisor belum terinstal. Mencoba menginstal..."
    if command -v apt-get >/dev/null 2>&1; then
        $SUDO apt-get update -qq && $SUDO apt-get install -y -qq supervisor
    elif command -v yum >/dev/null 2>&1; then
        $SUDO yum install -y -q supervisor
    else
        fail "Paket manager tidak dikenali (apt/yum). Instal Supervisor manual."
        exit 1
    fi
    ok "Supervisor terinstal."
else
    ok "Supervisor sudah tersedia."
fi

# --- 4. Tulis konfigurasi worker -----------------------------------------------
CONF_DIR="$($SUDO sh -c 'ls -d /etc/supervisor/conf.d 2>/dev/null || echo /etc/supervisord.d')"
CONF_PATH="$($SUDO sh -c 'echo "$CONF_DIR/mpsi-worker.conf"')"

echo
info "Menulis konfigurasi: $CONF_PATH"
$SUDO tee "$CONF_PATH" > /dev/null <<EOF
; MPS Indonesia - Queue Worker
[program:mpsi-worker]
process_name=%(program_name)s_%(process_num)02d
command=php $PROJECT_DIR/artisan queue:work --sleep=3 --tries=3 --timeout=60
directory=$PROJECT_DIR
autostart=true
autorestart=true
numprocs=$NUMPROCS
redirect_stderr=true
stopwaitsecs=3600
EOF
ok "Konfigurasi ditulis."

# --- 5. Muat & jalankan worker --------------------------------------------------
echo
info "Memuat konfigurasi ke Supervisor..."
$SUDO supervisorctl reread
$SUDO supervisorctl update
sleep 2

# --- 6. Cek status ----------------------------------------------------------------
echo
info "Status worker:"
$SUDO supervisorctl status mpsi-worker:* || $SUDO supervisorctl status

# --- 7. Pengingat .env -------------------------------------------------------------
echo
ok "Setup selesai! Jangan lupa pastikan di .env hosting (lalu: php artisan config:clear):"
echo "  QUEUE_CONNECTION=database"
echo "  APP_URL=https://domain-asli-anda.com"
echo "  TELEGRAM_BOT_TOKEN=... (sesuai token bot)"
echo "  TELEGRAM_CHAT_ID=..."
echo
echo "Selesai. Ubah .env lalu coba transaksi donasi untuk uji notif Telegram."
