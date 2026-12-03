#!/usr/bin/env bash
# OmniRoute Quickstart — cURL (Bash / Terminal)
# ==============================================
# Run:  chmod +x curl_terminal.sh && ./curl_terminal.sh
# Requires: curl (pre-installed on Mac/Linux; use Git Bash on Windows)
#
# Point it at another OpenAI-compatible server with:
#   OMNIROUTE_BASE_URL  (default: http://localhost:20128)
#   OMNIROUTE_API_KEY   (default: dummy-key)
#   OMNIROUTE_MODEL     (default: auto)

# Your local OmniRoute server — started with: npx omniroute
BASE_URL="${OMNIROUTE_BASE_URL:-http://localhost:20128}"
BASE_URL="${BASE_URL%/}"
case "$BASE_URL" in
  */v1) API_ROOT="$BASE_URL" ;;
  *)    API_ROOT="$BASE_URL/v1" ;;
esac
API_URL="$API_ROOT/chat/completions"
API_KEY="${OMNIROUTE_API_KEY:-dummy-key}"
MODEL="${OMNIROUTE_MODEL:-auto}"

PAYLOAD=$(printf '{"model":"%s","stream":false,"messages":[{"role":"user","content":"Hello! What can you do?"}]}' "$MODEL")

curl "$API_URL" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer $API_KEY" \
  -d "$PAYLOAD" | python3 -c "import sys,json; print(json.load(sys.stdin)['choices'][0]['message']['content'])"
