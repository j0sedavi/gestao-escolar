---
name: performance-optimization
description: Use when improving speed, loading, responsiveness, rendering, bundle size, image loading, media playback, API latency, database queries, caching, lazy loading, Electron performance, React Native WebView performance, and Next.js/Vercel performance.
---

# Performance Optimization

Use esta skill quando a tarefa envolver melhorar desempenho, velocidade, carregamento, estabilidade, uso de memoria, renderizacao, players de video, lazy loading, APIs, banco de dados, build, deploy, Electron, React Native/Expo, WebView, Next.js ou Vercel.

## Objetivo

Identificar gargalos reais e aplicar otimizacoes seguras sem quebrar funcionalidades existentes.

## Regras principais

1. Nunca otimizar as cegas.
2. Primeiro identificar a causa provavel do problema.
3. Separar problema de:
   - frontend/renderizacao;
   - rede/API;
   - banco de dados;
   - player/midia;
   - bundle/build;
   - cache;
   - imagens;
   - mobile;
   - Electron;
   - WebView;
   - Vercel/deploy.
4. Manter compatibilidade com funcionalidades existentes.
5. Evitar refatoracoes grandes desnecessarias.
6. Preferir solucoes incrementais e testaveis.
7. Nao remover funcionalidades para melhorar performance sem autorizacao.
8. Sempre considerar mobile e desktop.
9. Sempre considerar impacto no build/deploy.
10. Rodar lint/build/testes quando possivel.

## Checklist para Next.js

Ao otimizar Next.js:

- Verificar Server Components vs Client Components.
- Reduzir uso desnecessario de `"use client"`.
- Evitar carregar dados grandes na home.
- Usar paginacao, lazy loading ou virtualizacao.
- Evitar buscar todos os filmes/series/canais de uma vez.
- Usar cache/revalidate quando adequado.
- Evitar queries duplicadas.
- Evitar props gigantes em componentes client.
- Verificar tamanho do bundle.
- Verificar imports pesados.
- Verificar imagens e lazy loading.
- Verificar loops/renderizacoes excessivas.
- Verificar Suspense/loading states.
- Verificar build na Vercel.

## Checklist para imagens

Ao otimizar imagens:

- Nao usar placeholder de erro como placeholder de carregamento.
- Usar skeleton/blur para carregamento.
- Usar fallback apenas se a imagem falhar de verdade.
- Resetar erro quando o `src` mudar.
- Evitar carregar imagens fora da viewport.
- Usar lazy loading.
- Usar tamanho adequado para posters/cards.
- Evitar imagens enormes no mobile.
- Evitar `nullimage.png` indevido.
- Normalizar URLs sem quebrar query string.
- Nao salvar fallback no banco no lugar da URL real.

## Checklist para player de video

Ao otimizar players:

- Separar estados:
  - carregando dados;
  - carregando midia;
  - pronto para play;
  - tocando;
  - pausado;
  - buffering;
  - erro.
- Nao deixar loading infinito.
- Nao depender apenas de `playing` para liberar UI.
- Usar eventos:
  - loadstart;
  - loadedmetadata;
  - loadeddata;
  - canplay;
  - playing;
  - waiting;
  - stalled;
  - error;
  - pause;
  - ended.
- Manter play/pause sincronizado com o estado real do video.
- Verificar tipo de midia:
  - HLS;
  - MPEG-TS;
  - MP4;
  - URL sem extensao.
- Verificar suporte a Range Requests.
- Verificar CORS/Mixed Content.
- Evitar autoplay forcado.
- Otimizar UX quando stream demora a iniciar.

## Checklist para Electron

Ao otimizar Electron:

- Evitar iniciar servidor pesado se o modo remoto for suficiente.
- Mostrar splash/loading leve.
- Nao bloquear main process.
- Nao executar Next local desnecessariamente.
- Usar preload minimo e seguro.
- Manter `nodeIntegration: false`.
- Manter `contextIsolation: true`.
- Controlar navegacao externa.
- Evitar empacotar arquivos desnecessarios.
- Ignorar builds, instaladores, APKs e midias no deploy.
- Considerar protocolo interno para midia HTTP quando necessario.
- Testar app empacotado, nao apenas dev.

## Checklist para React Native / Expo WebView

Ao otimizar app mobile:

- Nao remontar WebView a cada navegacao.
- Separar loading inicial de loading de navegacao.
- Evitar loading fullscreen em toda troca de pagina.
- Usar `mixedContentMode` quando necessario no Android.
- Manter `allowsFullscreenVideo`.
- Testar em dispositivo real.
- Testar rotacao, fullscreen, player e login.
- Evitar estados globais que travem a WebView.
- Adicionar timeout de seguranca para loading infinito.

## Checklist para banco/API

Ao otimizar backend/API:

- Evitar buscar dados desnecessarios.
- Usar select especifico.
- Evitar N+1 queries.
- Paginar listas grandes.
- Indexar colunas usadas em filtros.
- Cachear dados estaveis.
- Evitar chamadas duplicadas.
- Medir tempo de resposta.
- Retornar JSON enxuto para o client.
- Nao expor dados sensiveis.

## Checklist para Vercel/deploy

Ao otimizar deploy:

- Criar/atualizar `.vercelignore`.
- Nao enviar:
  - dist-electron;
  - instaladores;
  - APK/AAB;
  - videos;
  - node_modules;
  - builds locais;
  - cache;
  - arquivos grandes desnecessarios.
- Garantir que o build web nao tenta buildar Electron/mobile.
- Verificar limite de arquivos e tamanho.
- Usar storage externo para downloads grandes.
- Rodar `npm run build`.

## Formato de resposta esperado ao usar esta skill

Sempre que aplicar esta skill, responder com:

- causa provavel do gargalo;
- arquivos alterados;
- otimizacoes aplicadas;
- risco de regressao;
- testes executados;
- resultado de lint/build;
- pendencias, se houver.
