# Quickstart Code Examples

Simple, copy-paste scripts to get your first response from a local OmniRoute server in under a minute.

## Prerequisites

Start OmniRoute locally first:

```bash
npx omniroute
# Server is now live at http://localhost:20128/v1
```

## Examples

| File                                       | Language    | Dependency                          |
| ------------------------------------------ | ----------- | ----------------------------------- |
| [`python_requests.py`](python_requests.py) | Python      | `pip install requests`              |
| [`nodejs_axios.mjs`](nodejs_axios.mjs)     | Node.js     | `npm install axios`                 |
| [`curl_terminal.sh`](curl_terminal.sh)     | Bash / cURL | `curl` (pre-installed on Mac/Linux) |
| [`php_curl.php`](php_curl.php)             | PHP         | PHP 7.4+ with cURL                  |

All examples use **`auto`** — the zero-configuration router that works immediately with no provider sign-up required.

Run them from this folder:

```bash
python python_requests.py    # or: python3 python_requests.py
node nodejs_axios.mjs
bash curl_terminal.sh
php php_curl.php
```

> `nodejs_axios.mjs` uses ESM `import`, so the `.mjs` extension keeps it runnable
> both inside this repo (the root `package.json` sets `"type": "module"`) and in
> a plain CommonJS project. On CommonJS, rename the file to `.cjs` and use
> `const axios = require("axios");` instead.

## Key Settings (same in all examples)

| Setting         | Value              | Why                                                   |
| --------------- | ------------------ | ----------------------------------------------------- |
| `model`         | `auto`             | Zero-configuration routing, works out of the box      |
| `stream`        | `false`            | Returns standard JSON instead of SSE stream           |
| `Authorization` | `Bearer dummy-key` | Any non-empty string satisfies the header requirement |

`Bearer dummy-key` is accepted on the chat endpoints while `REQUIRE_API_KEY` is off (the default),
so the examples run with no setup. Installs that enforce API keys need a real key instead — see
[Authentication](#authentication).

## Custom Endpoints

Every example reads the same three environment variables, so you can point them at any
OpenAI-compatible server. The defaults target the local OmniRoute server:

| Variable             | Default                  | Meaning                        |
| -------------------- | ------------------------ | ------------------------------ |
| `OMNIROUTE_BASE_URL` | `http://localhost:20128` | Server root, or its `/v1` path |
| `OMNIROUTE_API_KEY`  | `dummy-key`              | Bearer token                   |
| `OMNIROUTE_MODEL`    | `auto`                   | Model id to request            |

```bash
export OMNIROUTE_BASE_URL="http://127.0.0.1:31415"
export OMNIROUTE_API_KEY="your-api-key"
export OMNIROUTE_MODEL="auto"

python python_requests.py
node nodejs_axios.mjs
bash curl_terminal.sh
php php_curl.php
```

## What to Change

To use a specific model, replace `auto` with any model ID from:

```bash
curl http://localhost:20128/v1/models
```

If that call returns `401`, see [Authentication](#authentication) below.

## Authentication

`/v1/models` is stricter than the chat endpoints. On a loopback request it only answers without a
credential when the install has no credential surface at all: no admin password, no OIDC, no
`INITIAL_PASSWORD`, and no API keys stored. A fresh install ships `INITIAL_PASSWORD=CHANGEME` in
`.env`, so most installs get `401 invalid_api_key` on that call.

Create an OmniRoute API key on the dashboard **API Keys** page (`/dashboard/api-manager`) and pass
it as a bearer token:

```bash
curl -H "Authorization: Bearer YOUR_OMNIROUTE_KEY" http://localhost:20128/v1/models
```

That key also works for the chat examples.
