#!/usr/bin/env bash
# 2dehands Ad API – cURL example
# Usage: PILOTERR_API_KEY=your-key ./ad.sh
set -euo pipefail

curl -sS --fail-with-body -G "https://api.piloterr.com/v2/tweedehands/ad" \
  -H "x-api-key: ${PILOTERR_API_KEY}" \
  --data-urlencode query=https://www.2dehands.be/v/fietsen-en-brommers/fietsen-heren-herenfietsen/a168270333-mechanische-fiets-stevens-esprit-56
