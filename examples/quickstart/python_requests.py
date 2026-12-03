"""
OmniRoute Quickstart — Python (requests library)
================================================
Run:  pip install requests  (if not already installed)
      python python_requests.py

Point it at another OpenAI-compatible server with:
  OMNIROUTE_BASE_URL  (default: http://localhost:20128)
  OMNIROUTE_API_KEY   (default: dummy-key)
  OMNIROUTE_MODEL     (default: auto)
"""

import os

import requests

# Your local OmniRoute server — started with: npx omniroute
BASE_URL = os.environ.get("OMNIROUTE_BASE_URL", "http://localhost:20128").rstrip("/")
API_ROOT = BASE_URL if BASE_URL.endswith("/v1") else f"{BASE_URL}/v1"
API_URL = f"{API_ROOT}/chat/completions"
API_KEY = os.environ.get("OMNIROUTE_API_KEY", "dummy-key")
MODEL = os.environ.get("OMNIROUTE_MODEL", "auto")

headers = {
    "Content-Type": "application/json",
    "Authorization": f"Bearer {API_KEY}",
}

data = {
    "model": MODEL,
    "stream": False,
    "messages": [
        {"role": "user", "content": "Hello! What can you do?"}
    ],
}

response = requests.post(API_URL, headers=headers, json=data)
response.raise_for_status()
print(response.json()["choices"][0]["message"]["content"])

# Fresh install, zero credentials — `auto` already works:
# curl http://localhost:20128/v1/chat/completions \
#   -H "Content-Type: application/json" \
#   -d '{"model":"auto","messages":[{"role":"user","content":"Hello!"}]}'
