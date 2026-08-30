import express from "express";
import http from "http";
import { spawn } from "child_process";
import path from "path";
import fs from "fs";

const PORT = 3000;
const PHP_PORT = 8080;
const app = express();

// Start PHP Built-in Server in background with sqlite & pdo extensions enabled
const phpArgs = [
  "-d", "extension=pdo",
  "-d", "extension=pdo_sqlite",
  "-d", "extension=sqlite3",
  "-S", `127.0.0.1:${PHP_PORT}`,
  "-t", process.cwd(),
  path.join(process.cwd(), "router.php")
];

const phpServer = spawn("php", phpArgs, {
  stdio: "inherit",
  cwd: process.cwd(),
});

phpServer.on("error", (err) => {
  console.error("Failed to start PHP server:", err);
});

// Proxy function to forward requests to PHP server
function proxyToPhp(req: express.Request, res: express.Response, targetUrl: string) {
  const options: http.RequestOptions = {
    hostname: "127.0.0.1",
    port: PHP_PORT,
    path: targetUrl,
    method: req.method,
    headers: {
      ...req.headers,
      host: req.headers.host || `localhost:${PORT}`,
      "x-forwarded-host": req.headers.host || `localhost:${PORT}`,
      "x-forwarded-proto": req.headers["x-forwarded-proto"] || "http",
    },
  };

  const proxyReq = http.request(options, (proxyRes) => {
    res.status(proxyRes.statusCode || 200);
    for (const [key, value] of Object.entries(proxyRes.headers)) {
      if (value !== undefined) {
        res.setHeader(key, value);
      }
    }
    proxyRes.pipe(res);
  });

  proxyReq.on("error", (err) => {
    console.error("Proxy error to PHP:", err.message);
    res.status(502).send(`PHP Server Gateway Error: ${err.message}. Please refresh in a moment.`);
  });

  req.pipe(proxyReq);
}

// Redirect root / to /kk-store/
app.get("/", (req, res) => {
  res.redirect("/kk-store/index.php");
});

// Proxy all requests (both /kk-store/... and others) to PHP router
app.all("*", (req, res) => {
  proxyToPhp(req, res, req.url);
});

const server = app.listen(PORT, "0.0.0.0", () => {
  console.log(`Server listening on http://0.0.0.0:${PORT} (Proxying to PHP :${PHP_PORT})`);
});

process.on("SIGINT", () => {
  phpServer.kill();
  server.close();
  process.exit();
});

process.on("SIGTERM", () => {
  phpServer.kill();
  server.close();
  process.exit();
});
