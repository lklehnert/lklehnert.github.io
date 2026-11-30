<?php

require_once __DIR__ . "/../../lib/index.php";

?><!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Caveman Demonstration</title>

    <link rel="stylesheet" href="../style.css">

    <style>
        textarea,
        pre,
        select,
        button {
            font: inherit;
        }

        select,
        button {
            margin-right: 0.5rem;
        }

        pre {
            border: 1px solid #ccc;
            padding: 0.75rem;
            white-space: pre-wrap;
            word-break: break-word;
            min-height: 4rem;
        }

        .textarea-wrap {
            position: relative;
            border: 1px solid #ccc;
            min-height: 14rem;
        }

        .textarea-highlight,
        textarea {
            width: 100%;
            min-height: 14rem;
            padding: 0.75rem;
            white-space: pre-wrap;
            word-break: break-word;
            overflow: auto;
            line-height: inherit;
        }

        .textarea-highlight {
            position: absolute;
            inset: 0;
            color: transparent;
            pointer-events: none;
            scrollbar-width: none;
        }

        .textarea-highlight::-webkit-scrollbar {
            display: none;
        }

        textarea {
            position: relative;
            z-index: 1;
            display: block;
            border: 0;
            background: transparent;
            color: #111;
            -webkit-text-fill-color: #111;
            caret-color: black;
            resize: vertical;
        }

        textarea:focus {
            outline: 1px solid #111;
            outline-offset: -1px;
        }

        .mark {
            padding: 0 0.1rem;
        }

        .textarea-highlight .mark {
            padding: 0;
        }

        .c0 { background: #ffdddd; }
        .c1 { background: #ddffdd; }
        .c2 { background: #ddddff; }
        .c3 { background: #fff2aa; }
        .c4 { background: #ffd6f1; }
        .c5 { background: #d6f6ff; }
        .c6 { background: #ead6ff; }
        .c7 { background: #ffe0c2; }

        #metrics {
            color: #555;
        }
    </style>
</head>

<body style="max-width: 900px; margin: 0 auto 0 auto; padding: 16px;">
    <h1>Caveman converter</h1>

    <p>
        <label>
            Mode
            <select id="mode">
                <option value="mixed" selected>mixed</option>
                <option value="general">general</option>
                <option value="medical">medical</option>
            </select>
        </label>

        <label>
            Level
            <select id="level">
                <option value="lite">lite</option>
                <option value="full" selected>full</option>
                <option value="ultra">ultra</option>
            </select>
        </label>

        <button id="copy">Copy output</button>
    </p>

    <div class="textarea-wrap">
        <div id="inputHighlight" class="textarea-highlight" aria-hidden="true"></div>
        <textarea id="input" spellcheck="true">It is important to note that the patient is a 42 year old person with chest pain and shortness of breath. The application configuration can be used to process the request and response.</textarea>
    </div>

    <h2>Output</h2>
    <pre id="output">Loading WASM...</pre>
    <p id="metrics"></p>

    <p>
        Read the source code <a href="../_static/caveman_native.cpp">here</a>.
    </p>

    <script src="../_static/caveman_native.js"></script>
    <script>
        const modeIds = { mixed: 0, general: 1, medical: 2 };
        const levelIds = { lite: 0, full: 1, ultra: 2 };
        const colors = 8;

        const modeEl = document.getElementById('mode');
        const levelEl = document.getElementById('level');
        const inputEl = document.getElementById('input');
        const inputHighlightEl = document.getElementById('inputHighlight');
        const outputEl = document.getElementById('output');
        const metricsEl = document.getElementById('metrics');
        const copyEl = document.getElementById('copy');
        const encoder = new TextEncoder();
        const decoder = new TextDecoder();
        let cavemanModule = null;
        let currentOutput = '';

        inputHighlightEl.textContent = inputEl.value;

        createCavemanModule({
            locateFile: file => file
        }).then(module => {
            cavemanModule = module;
            update();
        }).catch(error => {
            outputEl.textContent = `Failed to load WASM: ${error}`;
        });

        function nativeConvert(input, mode, level) {
            if (!input.trim()) return '';

            const bytes = encoder.encode(input);
            const inputPtr = cavemanModule._malloc(Math.max(1, bytes.length));
            const outLenPtr = cavemanModule._malloc(4);
            cavemanModule.HEAPU8.set(bytes, inputPtr);

            const outPtr = cavemanModule._caveman_native_convert(
                inputPtr,
                bytes.length,
                modeIds[mode],
                levelIds[level],
                0,
                1,
                outLenPtr
            );

            try {
                if (!outPtr) return '';
                const outLen = cavemanModule.HEAPU32[outLenPtr >> 2];
                const outBytes = cavemanModule.HEAPU8.slice(outPtr, outPtr + outLen);
                return decoder.decode(outBytes);
            } finally {
                if (outPtr) cavemanModule._caveman_native_free(outPtr);
                cavemanModule._free(outLenPtr);
                cavemanModule._free(inputPtr);
            }
        }

        function diffTokens(text) {
            const tokens = [];
            const re = /\s+|[A-Za-z]+(?:'[A-Za-z]+)?|\d+(?:[.,:/-]\d+)*(?:%|[A-Za-z]+)?|[^\sA-Za-z0-9]+/g;
            let match;
            while ((match = re.exec(text)) !== null) {
                const raw = match[0];
                if (/^\s+$/.test(raw)) continue;
                tokens.push({
                    raw,
                    key: raw.toLowerCase(),
                    start: match.index,
                    end: match.index + raw.length
                });
            }
            return tokens;
        }

        function lcsPairs(a, b) {
            if (a.length * b.length > 300000) return [];

            const width = b.length + 1;
            const dp = new Uint16Array((a.length + 1) * width);

            for (let i = a.length - 1; i >= 0; i--) {
                for (let j = b.length - 1; j >= 0; j--) {
                    const idx = i * width + j;
                    if (a[i].key === b[j].key) {
                        dp[idx] = dp[(i + 1) * width + j + 1] + 1;
                    } else {
                        dp[idx] = Math.max(dp[(i + 1) * width + j], dp[i * width + j + 1]);
                    }
                }
            }

            const pairs = [];
            let i = 0;
            let j = 0;
            while (i < a.length && j < b.length) {
                if (a[i].key === b[j].key) {
                    pairs.push([i, j]);
                    i++;
                    j++;
                } else if (dp[(i + 1) * width + j] >= dp[i * width + j + 1]) {
                    i++;
                } else {
                    j++;
                }
            }
            return pairs;
        }

        function buildMarks(input, output) {
            const originalTokens = diffTokens(input);
            const outputTokens = diffTokens(output);
            const pairs = lcsPairs(originalTokens, outputTokens);
            const originalMarks = [];
            const outputMarks = [];
            let prevOriginal = -1;
            let prevOutput = -1;
            let color = 0;

            for (const [originalIdx, outputIdx] of [...pairs, [originalTokens.length, outputTokens.length]]) {
                const originalChanged = originalTokens.slice(prevOriginal + 1, originalIdx);
                const outputChanged = outputTokens.slice(prevOutput + 1, outputIdx);

                if (originalChanged.length && outputChanged.length) {
                    const c = color++ % colors;
                    originalMarks.push({
                        start: originalChanged[0].start,
                        end: originalChanged[originalChanged.length - 1].end,
                        color: c
                    });
                    outputMarks.push({
                        start: outputChanged[0].start,
                        end: outputChanged[outputChanged.length - 1].end,
                        color: c
                    });
                }

                prevOriginal = originalIdx;
                prevOutput = outputIdx;
            }

            return { originalMarks, outputMarks };
        }

        function escapeHtml(text) {
            return text
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function renderMarked(text, marks) {
            const sorted = [...marks].sort((a, b) => a.start - b.start || a.end - b.end);
            let html = '';
            let pos = 0;
            for (const mark of sorted) {
                if (mark.start < pos) continue;
                html += escapeHtml(text.slice(pos, mark.start));
                html += `<span class="mark c${mark.color}">${escapeHtml(text.slice(mark.start, mark.end))}</span>`;
                pos = mark.end;
            }
            html += escapeHtml(text.slice(pos));
            return html || '&nbsp;';
        }

        function updateMetrics(input, output) {
            const inputLength = input.length;
            const outputLength = output.length;
            const saved = inputLength - outputLength;
            const pct = inputLength ? (saved / inputLength) * 100 : 0;
            const label = saved >= 0 ? 'Savings' : 'Expansion';
            metricsEl.textContent = `${label}: ${Math.abs(saved)} chars (${pct.toFixed(1)}%)`;
        }

        function syncInputScroll() {
            inputHighlightEl.scrollTop = inputEl.scrollTop;
            inputHighlightEl.scrollLeft = inputEl.scrollLeft;
        }

        function update() {
            if (!cavemanModule) return;

            const input = inputEl.value;
            const output = nativeConvert(input, modeEl.value, levelEl.value);
            const marks = buildMarks(input, output);
            currentOutput = output;

            inputHighlightEl.innerHTML = renderMarked(input, marks.originalMarks);
            outputEl.innerHTML = renderMarked(output, marks.outputMarks);
            updateMetrics(input, output);
            syncInputScroll();
        }

        modeEl.addEventListener('change', update);
        levelEl.addEventListener('change', update);
        inputEl.addEventListener('input', update);
        inputEl.addEventListener('scroll', syncInputScroll);
        copyEl.addEventListener('click', () => navigator.clipboard.writeText(currentOutput));
    </script>
</body>

</html>