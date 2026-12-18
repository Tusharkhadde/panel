<?php

return [
    'name' => 'Bollard UI',
    'category' => 'Self-hosted',
    'description' => 'React component docs and a shadcn registry, with live demos.',
    'icon' => 'code',
    'kind' => 'compose',
    'port' => 3000,
    'web' => true,
    'port_editable' => true,
    'health' => '/',
    'notes' => 'Open it in the browser for the component docs and live demos. Point the shadcn CLI at this site to install components from its registry. Nothing is stored on the server.',
    'env' => [],
    'files' => [
        'compose.yaml' => <<<'YAML'
services:
  bollard-ui:
    image: ghcr.io/tusharkhadde/bollard-ui:latest
    restart: unless-stopped
    ports:
      - "127.0.0.1:${PORT}:3000"
YAML,
    ],
];
