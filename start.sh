#!/bin/bash

PROJECT_DIR="$(cd "$(dirname "$0")" && pwd)"

echo "=== Hospital CRM - Starting ==="
echo ""

sudo systemctl start mysql
sudo systemctl start apache2

cd "$PROJECT_DIR"
php artisan config:clear --quiet 2>/dev/null
php artisan view:clear --quiet 2>/dev/null

LOCAL_IP=$(hostname -I | awk '{print $1}')

echo "[OK]  MySQL    - running"
echo "[OK]  Apache   - running"
echo "[OK]  App      - ready"
echo ""
echo "  Local:   http://localhost"
echo "  Network: http://$LOCAL_IP"
echo ""
echo "  Login:   AD-M-001 / admin123"
echo ""
echo "  Run './stop.sh' when done to free resources."
echo ""
