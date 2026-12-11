#!/usr/bin/env bash
set -euo pipefail

APP_ROOT="/opt/collab-framework"
DOC_ARCHIVE="/var/data/collab_analysis_docs"
LOG_DIR="/var/log/collab-framework"

mkdir -p "$APP_ROOT"/{backend,frontend,unix} "$DOC_ARCHIVE" "$LOG_DIR"
cp -r ./backend ./frontend ./unix "$APP_ROOT/"
chown -R www-data:collab_ops "$APP_ROOT" "$DOC_ARCHIVE" "$LOG_DIR"
chmod -R 750 "$APP_ROOT"
chmod -R 770 "$DOC_ARCHIVE" "$LOG_DIR"
echo "[INFO] Deployment completed at $(date -u +"%Y-%m-%dT%H:%M:%SZ")"
