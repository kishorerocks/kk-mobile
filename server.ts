import express from "express";
import http from "http";
import { spawn } from "child_process";
import path from "path";
import fs from "fs";

const PORT = 3000;
const PHP_PORT = 8080;
const app = express();

// Start PHP Built-in Server in background
const phpServer = spawn("php", ["-S", `127.0.0.1:${PHP_PORT}`, "-t", process.cwd()], {
  stdio: "inherit",
  cwd: process.cwd(),
});

phpServer.on("error", (err) => {
  console.error("Failed to start PHP server:", err);
});

// Proxy function to forward requests to PHP server
function proxyToPhp(req: express.Request, res: express.Response, targetPath: string) {
  const options: http.RequestOptions = {
    hostname: "127.0.0.1",
    port: PHP_PORT,
    path: targetPath,
    method: req.method,
    headers: {
      ...req.headers,
      host: `127.0.0.1:${PHP_PORT}`,
      "x-forwarded-host": req.headers.host || `localhost:${PORT}`,
      "x-forwarded-proto": req.headers["x-forwarded-proto"] || "http",
    },
  };

  const proxyReq = http.request(options, (proxyRes) => {
    // Forward status code
    res.status(proxyRes.statusCode || 200);
    
    // Forward headers
    for (const [key, value] of Object.entries(proxyRes.headers)) {
      if (value !== undefined) {
        res.setHeader(key, value);
      }
    }

    // Pipe response
    proxyRes.pipe(res);
  });

  proxyReq.on("error", (err) => {
    console.error("Proxy error to PHP:", err.message);
    res.status(502).send(`PHP Server Gateway Error: ${err.message}`);
  });

  // Pipe incoming body if any
  req.pipe(proxyReq);
}

// Redirect / to /kk-store/ or serve index.php
app.all("/", (req, res) => {
  res.redirect("/kk-store/index.php");
});

// Handle /kk-store/ route prefix
app.all("/kk-store*", (req, res) => {
  let targetPath = req.url.replace(/^\/kk-store/, "");
  if (!targetPath || targetPath === "/") {
    targetPath = "/index.php";
  }
  proxyToPhp(req, res, targetPath);
});

// Fallback for all other direct PHP files or assets (e.g. /assets/css/style.css, /api.php, /admin/...)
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
