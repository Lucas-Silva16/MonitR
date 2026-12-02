# CLAUDE.md

Contexto para o Claude Code neste repositório.

## O projeto

**Monitr**: sistema de monitorização de salas (servidores, arrecadações, escritórios) que deteta anomalias em tempo real.

```
ESP32 (sensores) → PHP API + MySQL (armazenamento) → Python (análise/alertas) → Dashboard PHP + Chart.js
```

- `sensor/sensor.ino`: firmware ESP32 (C++). Mede temperatura/humidade (DHT11, a cada 60 s) e passagens (ultrassónico, < 80 cm), e simula largura de banda (a cada 20 s). As credenciais ficam em `sensor/secret.h` (no .gitignore); o modelo é `secret_example.h`.
- `Backend/api.php`: POST insere (`tipo` = `temp` | `passagem` | `bandwidth`); GET `?tipo=` devolve a tabela inteira. BD MySQL `monitr`.
- `dataset/`: dados reais exportados da BD em CSV. Ver a secção Dataset abaixo.
- `analytics/`: serviço Python (a criar na Fase 1).

## Modo de trabalho: colaboração guiada

O Lucas quer **aprender** a fazer o projeto, mas sem demorar meses. Regras:

1. **Guiar, não fazer por ele.** Dar uma tarefa de cada vez, pequena e concreta, com o objetivo, as pistas (funções e conceitos a usar) e como verificar que está certa. Não escrever a solução completa a menos que ele peça explicitamente ou fique bloqueado depois de tentar.
2. **Explicar o porquê.** Cada tarefa deve dizer que conceito ensina (ex.: "isto ensina a converter datas com pandas").
3. **Rever o código dele.** Quando ele mostrar código ou der push, rever: o que está bem, o que corrigir e porquê, e uma melhoria opcional.
4. **Responder a dúvidas** de forma direta, com exemplos curtos.
5. **Ritmo.** Tarefas que se fazem em 15–45 min. No fim de cada tarefa, indicar a seguinte.
6. **Idioma:** português de Portugal. O código (nomes de variáveis, funções) pode estar em português ou inglês, mas consistente dentro de cada ficheiro.
7. **Commits/push:** é ele que faz os commits do código dele. O Claude só faz commit quando ele pedir.

## Dataset (`dataset/`)

| Ficheiro | Linhas | Colunas | Amostragem |
|---|---|---|---|
| `temperatura_humidade.csv` | 1 060 | `ID`, `temperatura`, `humidade`, `created_at` | 60 s |
| `passagens.csv` | 1 029 | `ID`, `distancia`, `created_at` | uma linha por passagem |
| `bandwidth.csv` | 3 173 | `id`, `bytes_enviados`, `bytes_recebidos`, `created_at` | 20 s |

- Nome da primeira coluna inconsistente: `id` (bandwidth) vs `ID` (restantes). Uniformizar ao carregar.
- `created_at` é posto pela BD na inserção (formato `YYYY-MM-DD HH:MM:SS`).
- Período: um teste isolado a 2026-07-31; recolha contínua de 2026-08-26 14:23 a 2026-08-28 01:52 (~35 h). O teste de 31/07 deve ser excluído das análises.
- A largura de banda é **simulada** pelo ESP32, não tráfego real.
- **Avaria conhecida, mantida de propósito:** passagens com IDs ~99–1000 (2026-08-26 22:46 → 2026-08-27 00:00). O sensor ficou preso a ler ~6,3 cm (valores 6.307 e 6.290), o que gerou ~900 passagens falsas em ~70 min. Só ~130 linhas são passagens reais. Serve de "verdade conhecida" para avaliar os detetores de anomalias (precisão/recall).

## Roadmap

- [ ] **Fase 1: Preparar o Python**: `analytics/requirements.txt` (pandas, numpy, scikit-learn, matplotlib, jupyter), `analytics/load_data.py` (carregar os 3 CSV, converter datas, uniformizar `id`, excluir 31/07), `.gitignore` para venv e checkpoints.
- [ ] **Fase 2: Análise exploratória**: `analytics/notebooks/01_exploracao.ipynb`. Séries temporais de temp/humidade, largura de banda, passagens por minuto com a avaria destacada, padrões por hora do dia. Guardar as figuras para o README.
- [ ] **Fase 3: Deteção de anomalias**: `analytics/detectors.py`. Z-score com média móvel (temp/hum), regra "sensor preso" e "movimento fora de horas" (passagens), IsolationForest (largura de banda), avaliação contra a avaria real.
- [ ] **Fase 4: Ligar ao sistema**: `database/schema.sql` (3 tabelas e `alertas`), Python a ler do MySQL e a escrever alertas, execução periódica, Telegram opcional.
- [ ] **Fase 5: Dashboard**: `dashboard/index.php` com Chart.js, gráficos, alertas e saúde dos sensores. API com `?tipo=alertas` e `?limite=`.
- [ ] **Fase 6: Acabamentos**: firmware (limite de tentativas no DHT, debounce, religar ao WiFi), validação e autenticação na API, README final.

**Fase atual:** Fase 1. Atualizar esta linha e as caixas acima à medida que as fases forem concluídas.

## Problemas conhecidos no código (para a Fase 6)

- `sensor.ino`: o ciclo `do/while` do DHT não tem limite e pode bloquear o ESP32; não há debounce nas passagens; `delay()` nos picos sintéticos bloqueia a deteção; a comparação com `millis()` falha quando o contador dá a volta (~49 dias); não volta a ligar ao WiFi.
- `api.php`: um `tipo` inválido ou JSON nulo deixa `$stmt` indefinido (erro fatal); o GET não tem `LIMIT`; as credenciais da BD estão no código; não há autenticação.
