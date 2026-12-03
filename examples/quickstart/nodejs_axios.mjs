/**
 * OmniRoute Quickstart — Node.js (axios)
 * =======================================
 * Run:  npm install axios
 *       node nodejs_axios.mjs
 *
 * This example uses ESM `import`, so the `.mjs` extension keeps it runnable
 * both inside this repo (the root package.json sets "type": "module") and in
 * a plain CommonJS project. On CommonJS, rename the file to `.cjs` and use
 * `const axios = require("axios");` instead.
 *
 * Point it at another OpenAI-compatible server with:
 *   OMNIROUTE_BASE_URL  (default: http://localhost:20128)
 *   OMNIROUTE_API_KEY   (default: dummy-key)
 *   OMNIROUTE_MODEL     (default: auto)
 */

import axios from "axios";

// Your local OmniRoute server — started with: npx omniroute
const baseUrl = (process.env.OMNIROUTE_BASE_URL ?? "http://localhost:20128").replace(/\/+$/, "");
const apiRoot = baseUrl.endsWith("/v1") ? baseUrl : `${baseUrl}/v1`;
const API_URL = `${apiRoot}/chat/completions`;
const API_KEY = process.env.OMNIROUTE_API_KEY ?? "dummy-key";
const MODEL = process.env.OMNIROUTE_MODEL ?? "auto";

const headers = {
  "Content-Type": "application/json",
  Authorization: `Bearer ${API_KEY}`,
};

const data = {
  model: MODEL,
  stream: false,
  messages: [{ role: "user", content: "Hello! What can you do?" }],
};

axios
  .post(API_URL, data, { headers })
  .then((res) => console.log(res.data.choices[0].message.content))
  .catch((err) => {
    console.error("Error:", err.message);
    if (err.response) console.error("Server replied:", err.response.data);
  });
