Der Browser-LSP verwendet den LLVM-21.1.0-Build aus
[clangd-in-browser](https://github.com/guyutongxue/clangd-in-browser), gebaut mit
Emscripten 4.0.22 und dem WASI-SDK-29-Sysroot. `scripts/prepare-clangd.mjs`
prüft die SHA-256-Summen der veröffentlichten Binärdateien. Einzige Änderung
am generierten JavaScript: acht vorab erzeugte pthread-Worker statt einer
unbegrenzten, vom gemeldeten CPU-Zähler abhängigen Anzahl.

Die beigelegten Lizenztexte gelten für LLVM, Emscripten, wasi-libc und den
Port. Sie werden auch mit den statischen Assets ausgeliefert.
