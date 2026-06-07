#!/bin/bash

echo "=== Hospital CRM - Stopping ==="
echo ""

sudo systemctl stop apache2
sudo systemctl stop mysql

echo "[OK]  Apache   - stopped"
echo "[OK]  MySQL    - stopped"
echo ""
echo "Resources freed. Run './start.sh' to start again."
echo ""
