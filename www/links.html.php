<?php

declare(strict_types=1);

$links = [
    'Informatik' => [
        'Programmiersprachen' => [
            'Learn X in Y minutes' => [
                'url' => 'https://learnxinyminutes.com/',
                'description' => 'Kurzüberblicke für alle bekannteren Programmiersprachen',
            ],
            'C' => [
                'The C Programming Language - 2nd Edition' => [
                    'url' => 'https://seriouscomputerist.atariverse.com/media/pdf/book/C%20Programming%20Language%20-%202nd%20Edition%20(OCR).pdf',
                    'description' => 'B. W. Kernighan & D. M. Ritchie ([Backup](https://web.archive.org/web/20260706112306/https://seriouscomputerist.atariverse.com/media/pdf/book/C%20Programming%20Language%20-%202nd%20Edition%20%28OCR%29.pdf))',
                ],
                'man.cx' => [
                    'url' => 'https://man.cx/',
                    'description' => 'Online Linux Man-Pages',
                ],
                'Coroutines in C' => [
                    'url' => 'https://www.chiark.greenend.org.uk/~sgtatham/coroutines.html',
                    'description' => 'asynchronen C-Code richtig aufbauen',
                ],
                'Beispiel Fork-Bombe' => [
                    'url' => 'https://wwwcip.cs.fau.de/~at69yvos/',
                    'description' => 'auf meiner CIP-Seite',
                ],
            ],
            'Dart' => [
                'DartPad' => [
                    'url' => 'https://dartpad.dev/',
                    'description' => 'Online-Entwicklungsumgebung',
                ],
                '_' => '
                [Dart](https://en.wikipedia.org/wiki/Dart_%28programming_language%29) ist eine
                recht unbekannte Programmiersprache, die aber eigentlich ganz cool ist, weil sie viele
                [OOP](https://en.wikipedia.org/wiki/Object-oriented_programming)-Konzepte aus
                Java übernimmt und erweitert. Ein großer Vorteil von Dart gegenüber Java ist, dass es
                nach JavaScript, [WASM](https://en.wikipedia.org/wiki/WebAssembly) sowie zu
                nativen Maschinencode kompiliert werden kann. Alternativ kann es aber auch in der
                Dart VM [Just-in-Time](https://en.wikipedia.org/wiki/Just-in-time_compilation)
                ausgeführt werden.
',
            ],
            'Go' => [
                'Go Tutorials' => [
                    'url' => 'https://go.dev/doc/tutorial/',
                    'description' => 'Einführung und häufige Use Cases',
                ],
                'Go Playground' => [
                    'url' => 'https://go.dev/play/',
                    'description' => 'Online-Entwicklungsumgebung',
                ],
            ],
            'Haskell' => [
                'MOOC Haskell Course' => [
                    'url' => 'https://haskell.mooc.fi/',
                ],
            ],
            'Java' => [
                'MOOC Java Programming Course' => [
                    'url' => 'https://java-programming.mooc.fi/',
                    'description' => 'von der Uni Helsinki',
                ],
            ],
            'Java-/TypeScript' => [
                'MDN JavaScript Guides' => [
                    'url' => 'https://developer.mozilla.org/en-US/docs/Web/JavaScript#javascript_guides',
                ],
                'TypeScript Handbook' => [
                    'url' => 'https://www.typescriptlang.org/docs/handbook/intro.html',
                    'description' => 'offizielles TypeScript-Handbuch',
                ],
                'Can I use' => [
                    'url' => 'https://caniuse.com/',
                    'description' => 'Browser-Support-Checker für alle erdenklichen Features',
                ],
                'Sate of JS' => [
                    'url' => 'https://stateofjs.com/',
                    'description' => 'jährliche Umfragen über das JavaScript-Ökosystem',
                ],
            ],
            'Prolog' => [
                'The Power of Prolog' => [
                    'url' => 'https://www.metalevel.at/prolog',
                ],
                'A Tour of Prolog' => [
                    'url' => 'https://youtu.be/8XUutFBbUrg',
                ],
                'Efficient Prolog: A Practical Guide' => [
                    'url' => 'https://www.researchgate.net/publication/2820431_Efficient_Prolog_A_Practical_Guide',
                ],
                'The Art of Prolog' => [
                    'url' => 'https://mitpress.mit.edu/9780262691635/the-art-of-prolog/',
                ],
            ],
            'Zig' => [
                'Zig Overview' => [
                    'url' => 'https://ziglang.org/intro/overview/',
                    'description' => 'offizieller Überblick über die Sprache und ihre Eigenschaften',
                ],
            ],
        ],
        'Webentwicklung' => [
            'Websites Should Be Printable' => [
                'url' => 'https://brennenputh.me/blog/printable-websites/',
            ],
        ],
        'UI/UX Design' => [
            'Google Assistant: Interactive Canvas' => [
                'url' => 'https://developers.google.com/assistant/interactivecanvas/design',
            ],
            'Google: UI elements' => [
                'url' => 'https://developers.google.com/style/ui-elements',
            ],
            'Apple: Human Interface Guidelines' => [
                'url' => 'https://developer.apple.com/design/human-interface-guidelines/',
            ],
            'Microsoft: User interface content' => [
                'url' => 'https://learn.microsoft.com/en-us/power-platform/well-architected/experience-optimization/user-interface-content',
            ],
            'Microsoft: Best practices for Windows apps' => [
                'url' => 'https://learn.microsoft.com/en-us/windows/apps/get-started/best-practices',
            ],
            'Apple: Design tips' => [
                'url' => 'https://developer.apple.com/design/tips/',
            ],
        ],
        'LLMs' => [
            '_' => '
                Das Aufkommen tatsächlich fähiger LLMs ist wohl einer der größten Umbrüche unserer Zeit. Inzwischen
                sind deren Aufgaben sogar über das Auslagern repetitiver (aber nicht trivial automatisierbarer) Aufgaben
                hinausgewachsen und deren _künstliche_ Intelligenz übersteigt in vielen Aufgabenbereichen die Unsere.
                Viele weigern sich das zuzugeben, aber es ist wahr: die allermeisten einigermaßen anspruchsvollen
                _Büro_-Aufgaben erledigt ein LLM heutzutage zuverlässiger und mit besserer Qualität als wir Menschen (und vor
                allem schneller).

                Brauchen wir jetzt Angst zu haben? Keine Ahnung, weiß ich nicht. Zu sagen, es gäbe auch bei mir keine
                Anzeichen dergleichen wäre zumindest gelogen. Finden wir (die _Intellektuellen_) zukünftig noch Arbeit,
                wenn ein LLM sowieso alles besser kann?

                Vorgeschobene Panik war bisher niemals von Vorteil. Eher im Gegenteil. Warum also jetzt Panik schieben?
                Ich empfehle vielmehr die Auseinandersetzung mit derart Technologien.
            ',
            'The Illustrated Transformer' => [
                'url' => 'https://jalammar.github.io/illustrated-transformer/',
                'description' => 'Kurzeinführung zu Transformern',
            ],
            'Mechanics of Seq2seq Models With Attention' => [
                'url' => 'https://jalammar.github.io/visualizing-neural-machine-translation-mechanics-of-seq2seq-models-with-attention/',
                'description' => 'Kurzeinführung zu Seq2Seq-Modellen',
            ],
            'Signs of AI writing' => [
                'url' => 'https://en.wikipedia.org/wiki/Wikipedia:Signs_of_AI_writing',
                'description' => '([deutsche Version](https://de.wikipedia.org/wiki/Wikipedia:Anzeichen_f%C3%BCr_KI-generierte_Inhalte))',
            ],
            'Why is AI-generated language so hard to understand?' => [
                'url' => 'https://arxiv.org/pdf/2610.29162',
            ],
            'Harnesses' => [
                'Pi' => [
                    'url' => 'https://github.com/earendil-works/pi',
                    'description' => 'minimaler, erweiterbarer Agent-Harness',
                ],
            ],
            'Dienstleister' => [
                '_' => '
                    LLMs sind gerade wegen des hohen Anteils [personenbezogener Daten](https://de.wikipedia.org/wiki/Personenbezogene_Daten)
                    ein lukratives Ziel für Nachrichtendienste. Ob staatliche Akteure bei US-Providern aber tatsächlich mithören (auch
                    wenn es eine No-Log-Richtlinie gibt), können wir seit dem [CLOUD Act](https://de.wikipedia.org/wiki/CLOUD_Act) nicht (mehr)
                    wissen. Deshalb gilt: lieber Vorsicht als Nachsicht. Für die Kollegen, die behaupten, sie hätten doch rein gar nichts
                    zu verbergen:

                    > _Edward Snowden_:
                    > Saying you don\'t need privacy because you have nothing to hide is like saying you don\'t need freedom of speech because
                    > you have nothing to say.

                    Und außerdem: Man schließt doch auch die Badezimmertür, obwohl man nichts Illegales anzustellen hat. Noch dazu kann niemand
                    (und das meine ich auch so: _niemand_) vorhersehen, welche heute noch völlig harmlos wirkenden Informationen zukünftiges
                    [Kompromat](https://de.wikipedia.org/wiki/Kompromat) sein könnten.
                ',
                'confer.to' => [
                    'url' => 'https://confer.to',
                    'description' => '[E2EE](https://de.wikipedia.org/wiki/Ende-zu-Ende-Verschl%C3%BCsselung) in einem [TEE](https://de.wikipedia.org/wiki/Trusted_Execution_Environment)',
                ],
                'Venice AI' => [
                    'url' => 'https://venice.ai',
                    'description' => 'E2EE in einem TEE (nur bestimmte Modelle)',
                ],
                'Proton Lumo' => [
                    'url' => 'https://lumo.proton.me',
                    'description' => 'keine Logs, kein Providerzugriff, aber keine technischen Garantien',
                ],
            ],
        ],
        'Theoretische Informatik' => [
            'Crashkurs NP-Vollständigkeit' => [
                'url' => 'https://youtu.be/LHsStyr8AQk',
                'description' => 'von Edmund Weitz',
            ],
            'Introduction to Algorithms' => [
                'url' => 'https://edutechlearners.com/download/Introduction_to_algorithms-3rd%20Edition.pdf',
                'description' => 'Thomas Cormen et al.',
            ],
            'Grundlagen der Logik in der Informatik' => [
                'url' => 'https://www8.cs.fau.de/ext/teaching/wise2022-23/gloin/skript.pdf',
                'description' => 'Vorlesung von Lutz Schröder ([Backup](https://web.archive.org/web/20260820212242/https://www8.cs.fau.de/ext/teaching/wise2022-23/gloin/skript.pdf))',
            ],
            'Theorie der Programmierung' => [
                'url' => 'https://www8.cs.fau.de/ext/teaching/sose2024/thprog/skript.pdf',
                'description' => 'Vorlesung von Lutz Schröder ([Backup](https://web.archive.org/web/20260518144304/https://www8.cs.fau.de/ext/teaching/sose2024/thprog/skript.pdf))',
            ],
        ],
        'Competitive Programming' => [
            'Algorithms for Competitive Programming' => [
                'url' => 'https://cp-algorithms.com/',
            ],
            'Competitive Programmer’s Handbook' => [
                'url' => 'https://cses.fi/book/book.pdf',
                'description' => 'Antti Laaksonen ([Backup](https://web.archive.org/web/20260814092228/https://cses.fi/book/book.pdf))',
            ],
        ],
        'Forensik/Dateisysteme' => [
            'File System Forensic Analysis' => [
                'url' => 'https://raw.githubusercontent.com/Urinx/Books/master/Forensic/File%20System%20Forensic%20Analysis.pdf',
                'description' => 'Brian Carrier ([Backup](https://web.archive.org/web/20260507035503/https://raw.githubusercontent.com/Urinx/Books/master/Forensic/File%20System%20Forensic%20Analysis.pdf))',
            ],
        ],
        'Übersetzer' => [
            'Lecture Notes on Static Analysis' => [
                'url' => 'https://lara.epfl.ch/w/_media/sav08:schwartzbach.pdf',
                'description' => 'Michael I. Schwartzbach ([Backup](https://web.archive.org/web/20250506185034/https://lara.epfl.ch/w/_media/sav08:schwartzbach.pdf))',
            ],
            'Mapping High Level Constructs to LLVM IR' => [
                'url' => 'https://mapping-high-level-constructs-to-llvm-ir.readthedocs.io',
            ],
            'godbolt.org Compiler Explorer' => [
                'url' => 'https://godbolt.org/',
            ],
            'dogbolt.org Decompiler Explorer' => [
                'url' => 'https://dogbolt.org/',
            ],
            'System V ABI' => [
                'url' => 'https://refspecs.linuxbase.org/elf/x86_64-abi-0.99.pdf',
            ],
        ],
        'Fuzzing' => [
            'Miller, Frederiksen, So: Study of the Reliability of UNIX Utilities' => [
                'url' => 'https://dl.acm.org/doi/pdf/10.1145/96267.96279',
            ],
            'AFL' => [
                'url' => 'https://github.com/google/AFL',
            ],
            'AFL++' => [
                'url' => 'https://github.com/AFLplusplus/AFLplusplus',
            ],
            'OSS-Fuzz' => [
                'url' => 'https://github.com/google/oss-fuzz',
            ],
            'WinAFL' => [
                'url' => 'https://github.com/googleprojectzero/winafl',
                'description' => 'Windows-Port von AFL',
            ],
            'DynamoRIO' => [
                'url' => 'https://dynamorio.org/',
                'description' => 'Standard-Instrumentierung für WinAFL',
            ],
        ],
        'Systemprogrammierung' => [
            'SP1 Quiz' => [
                'url' => 'https://wwwcip.cs.fau.de/~oj14ozun/sp1/quiz/',
                'description' => 'von Philip KALUĐERČIĆ',
            ],
            'SP2 Quiz' => [
                'url' => 'https://wwwcip.cs.fau.de/~oj14ozun/sp2/quiz/',
                'description' => 'von Philip KALUĐERČIĆ',
            ],
            'Wosch-Glossar' => [
                'url' => 'https://www4.cs.fau.de/~wosch/glossar.pdf',
                'description' => 'Sachwortverzeichnis für die Domäne _Betriebssysteme_'
            ],
        ],
        'Signalverarbeitung' => [
            'Nyquist-Shannon-Abtasttheorem' => [
                'url' => 'https://en.wikipedia.org/wiki/Nyquist%E2%80%93Shannon_sampling_theorem',
            ],
        ],
        'Medizinische Informatik' => [
            'Ein Plädoyer gegen die babylonische Begriffsverwirrung in der Medizinischen Informatik' => [
                'url' => 'https://www.researchgate.net/profile/Hans-Ulrich-Prokosch/publication/255650906_KAS_KIS_EKA_EPA_EGA_E-Health_Ein_Pladoyer_gegen_die_babylonische_Begriffsverwirrung_in_der_Medizinischen_Informatik/links/0deec538c7ae8a735e000000/KAS-KIS-EKA-EPA-EGA-E-Health-Ein-Plaedoyer-gegen-die-babylonische-Begriffsverwirrung-in-der-Medizinischen-Informatik.pdf',
            ],
            'Ten Commandments for Effective Clinical Decision Support' => [
                'url' => 'https://doi.org/10.1197/jamia.M1370',
            ],
        ],
        'Textsatzsysteme' => [
            'LaTeX' => [
                'Modern Latex' => [
                    'url' => 'https://assets.bitbashing.io/modern-latex.pdf',
                    'description' => 'Matt Kline ([Backup](https://web.archive.org/web/20260207084226/https://assets.bitbashing.io/modern-latex.pdf))',
                ],
                'Detexify' => [
                    'url' => 'https://detexify.kirelabs.org/classify.html',
                    'description' => 'Erkennung gezeichneter LaTeX-Symbole',
                ],
            ],
            'Typst [taɪpst]' => [
                'Übersichtsdokumentation' => [
                    'url' => 'https://typst.app/docs/',
                ],
                'Einstiegspunkt für LaTeX-Benutzer' => [
                    'url' => 'https://typst.app/docs/guides/for-latex-users/',
                ],
            ],
        ],
        'Editor/IDE' => [
            'Vim' => [
                'url' => 'https://www.vim.org/',
            ],
            'Emacs' => [
                'url' => 'https://www.gnu.org/software/emacs/',
            ],
            'Helix Editor' => [
                'url' => 'https://github.com/helix-editor/helix',
                'description' => 'multimodaler Editor, kann (von Haus aus) mehr als `vim`',
            ],
            'Visual Studio Code' => [
                'url' => 'https://code.visualstudio.com/',
                'description' => 'einfach zu benutzender, modular erweiterbarer GUI-Editor',
            ],
            'Zed' => [
                'url' => 'https://zed.dev/',
                'description' => 'VSCode-Alternative, geschrieben in `rust`',
            ],
            '_' => 'Klar, jeder verwendet natürlich den universell besten Editor. Auch die eigene Konfiguration ist selbstverständlich
unschlagbar. Aber mal ehrlich: Jeder hat so seine Eigenheiten (und die Informatiker ganz besonders). Da nützt es
nichts, jemanden seinen heiligen Gral von Editor so aufzudrücken als wäre es Arch Linux. Das ist es nämlich nicht.

Ich empfehle (sogar), einmal alle Editoren genau unter die Lupe zu nehmen durchzuprobieren. Dabei darf man sie nach
belieben so oft wechseln, wie man eben möchte. Es gibt hier nun mal keine Vorschriften, egal was dir Andere im
CIP so erzählen. Grundsätzlich empfehle ich für den Anfang alle unten gelisteten Editoren außer Emacs.',
        ],
        'Tastaturbelegungen' => [
            'Neo2 (DE)' => [
                'url' => 'https://neo-layout.org/',
            ],
            'Bone (DE)' => [
                'url' => 'https://neo-layout.org/Layouts/bone/#die-einzelnen-ebenen-im-uberblick',
            ],
            'Colemak (US)' => [
                'url' => 'https://colemak.com/',
            ],
            'Dvorak (US)' => [
                'url' => 'https://de.wikipedia.org/wiki/Dvorak-Tastaturbelegung',
            ],
            '_' => 'Vor allem wenn absehbar ist, dass man noch einige Zeit seines Lebens mit einer Computertastatur arbeiten wird,
lohnt es sich die neben QWERTY/Z gängigen Layouts zumindest zu betrachten oder sich auch über kurz oder
lang eines herauszusuchen und anzugewöhnen. Ich selbst verwende zum Beispiel das Neo2-Layout, unter dessen
Verwendung auch dieser Absatz verfasst worden ist.

Das Hauptproblem bezüglich der Ergonomie ist aber in den meisten Fällen nicht etwa QWERTY/Z, sondern vielmehr
die Position von Sonderzeichen. Neo2 QWERTZ bietet hier beispielsweise einen einfachen Umstieg, da man nicht
das Schreiben von Grund auf neu zu erlernen hat, sondern sich eben ausschließlich mit den neuen (ergonomischeren)
Handgriffen für Sonderzeichen zurechtfinden muss. Es gibt aber noch einen weiteren Vorteil: Man verlernt QWERTY/Z
nicht. Und das gilt es nicht zu unterschätzen! Ich selbst habe im Zuge der Aneignung von Neo2 das schnelle Schreiben
mit QWERTY/Z vollständig verloren. Zumindest als Informatiker hat man dann eben doch zumeist recht regelmäßig
eine fremde Tastatur (mit QWERTY/Z) vor der Nase.',
        ],
        'Nicht kategorisiert' => [
            'homematic bidcos default aes key' => [
                'url' => 'https://pastebin.com/eiDnuS8N',
                'description' => 'November 2014',
            ],
            'Michael Gernoth: Dissecting HomeMatic AES' => [
                'url' => 'https://git.zerfleddert.de/hmcfgusb/AES/',
            ],
            'Nothing-up-my-sleeve numbers' => [
                'url' => 'https://en.wikipedia.org/wiki/Nothing-up-my-sleeve_number',
            ],
        ],
    ],
    'Halblegales' => [
        'freemediaheckyeah' => [
            'url' => 'https://fmhy.net/',
            'description' => 'Dienstverzeichnis für Bereitsteller geschützter Inhalte aller Art',
        ],
        '_' => 'Es gibt zahlreiche Initiativen, um das Wissen der Welt für Jedermann frei zugänglich zu machen.
[The Cost of Knowledge](http://thecostofknowledge.com/) ist diesem Zuge wohl eines der
bekanntesten Beispiele. Allerdings soll es hier von Piraterie handeln und die kümmert sich (wie
wohl allseits bekannt) hauptsächlich um Inhalte mit Unterhaltungswert.

> *Unbekannter Ursprung:*
> If buying isn\'t owning, piracy isn\'t stealing.

Diese Aussage bezieht sich idR auf die modernen auf befristeten Lizenzgewährungen aufbauenden Geschäftsmodelle
diverser sog. *Streaming*-Anbieter. Man bezahlt für Inhalte (buying), erhält aber nur ein zeitliches
befristetes Recht auf Konsum (not owning). Demzufolge soll dann Piraterie (also das unbefugte Beschaffen einer digitalen
Kopie) auch kein Stehlen sein: Was nicht besessen wird, kann auch nicht gestohlen werden. Diese Betrachtungsweise lässt
allerdings außer Acht, dass klassische Erwerbsmöglichkeiten grundsätzlich größtenteils noch verfügbar sind. Außerdem
entscheidet sich die Mehrheit der Konsumenten gegenwärtig für die zeitlich befristeten Lizenzgewährungen im Abomodell.
Demnach sind sowohl oder entweder das Preisleistungsverhältnis als auch der Leistungskatalog für Konsumenten
(nach deren eigener Einschätzung) vorteilhafter. Demzugrunde kann auch das eingefordete Besitzrechtverhältnis nicht
zutreffend sein.

Desweiteren gilt es zwischen Wissen, Kultur und Unterhaltung zu unterscheiden, wobei die Grenzen fließend sind. Wichtig
zu bemerken ist, dass ein Großteil unseres heutigen Wissens ohne solide nicht-fiskalische Finanzierungsgrundlage nie
geordnet hätte werden können; für die Entstehung von Unterhaltungsinhalten gilt das sowieso. Unter der Annahme, dass
Wissen, Kultur und Unterhaltung wiederum Kultur schafft (ja, die Beziehung ist rekursiv), ist eine hinreichende
privatwirtschaftliche Finanzierung auch für die vergangene, gegenwärtige und zukünftige Kulturbildung relevant.
Jetzt ließe sich argumentieren, dass die sog. Piraterie im Kern gesellschaftsschädlich sei. Aber aufgepasst: Offensichtlich
ist Piraterie bis zu einer bestimmten Schwelle von einer Gesellschaft (hier: Volk, nicht Unternehmen) tolerierbar.
Das wissen wir genau, weil wir es im Moment derart erleben und/oder in der Vergangenheit so erfahren haben.

Deshalb trete ich für leistungsbezogene Piraterie ein: Wer es sich leisten kann, soll die eigentlichen Urheber inklusive
deren Vertriebslogistik und Finanziers durch einen *echten* Kauf des Werkes unterstützen. Nach diesem Kauf
kann dann ein digitales Abbild beschafft werden. Dabei können moralisch obsolete Hindernisse wie etwa technische
Kopierschranken auf eigens gekauften Medienträgern guten Gewissens (aber nicht etwa straffrei) umgangen werden.

---

So, jetzt aber an\'s Eingemachte! Wie mache ich mich strafbar? Wo finde ich Anleitung?',
        '(Hör-)Bücher' => [
            'RaveBookSearch' => [
                'url' => 'https://ravebooksearch.com',
                'description' => 'Multiservice-Suchmaschine für Bücher',
            ],
            'Anna\'s Archive' => [
                'url' => 'https://annas-archive.gl',
                'description' => 'Offene Bibliothek geschützter Bücher',
            ],
            'zlibrary' => [
                'url' => 'https://z-lib.gd/',
                'description' => 'Originalquelle von einigen Anna\'s Archive-Inhalten',
            ],
        ],
        'Musik' => [
            'SQUID.WTF' => [
                'url' => 'https://squid.wtf/',
                'description' => 'Dienste zur Musik-Piraterie und Qualitätskontrolle',
            ],
            'Monochrome' => [
                'url' => 'https://monochrome.tf/',
                'description' => 'Zu Spotify ähnlicher Piraterie-Musik-Streamer',
            ],
        ],
    ],
    'Der Staat' => [
        'Organisation' => [
            'Deutschlands staatliche Cybersicherheitsarchitektur' => [
                'url' => 'https://www.interface-eu.org/publications/deutschlands-staatliche-cybersicherheitsarchitektur',
            ],
            'Computer Emergency Response Team' => [
                'url' => 'https://www.bsi.bund.de/DE/Themen/Unternehmen-und-Organisationen/Cyber-Sicherheitslage/Reaktion/CERT-Bund/cert-bund_node.html',
                'description' => 'deutsches CERT des BSI',
            ],
        ],
        'Projekte' => [
            'openCode' => [
                'url' => 'https://opencode.de/de',
                'description' => 'Open Source für die deutsche Verwaltung',
            ],
        ],
    ],
    'Alternative Netzwerke' => [
        'Tor-Netzwerk' => [
            'DNM Bible' => [
                'url' => 'https://darknetbible.info/',
                'description' => 'Leitfaden für das Nicht-Erwischt-Werden',
            ],
            'Tor Browser' => [
                'url' => 'https://www.torproject.org/download/',
                'description' => 'Firefox-basierter Browser für das Tor-Netzwerk',
            ],
            'tor.taxi' => [
                'url' => 'https://tor.taxi/',
                'description' => 'Sammlung aktueller Onion-Links für gängige Seiten',
            ],
            '_' => 'Why should people care about surveillance?
> *Edward Snowden*:
> Because even if you\'re not doing anything wrong, you\'re being watched and recorded.

Das [Tor-Netzwerk](https://en.wikipedia.org/wiki/Tor_(network))
(in den Medien auch „Darknet“ oder „Darkweb”) ist ein Werkzeug gegen
Überwachung und Zensur und für Anonymität im Internet. Zusätzlich zu den Funktionen zur
Verbesserung der Privätsphäre bietet das Tor-Netzwerk noch einen weiteren Vorteil:
es können sog. Hidden Services bereitgestellt werden, die außerhalb des Tor-Netwerks (also
im „Clear Web“) nicht erreichbar sind und ohne unverhältmäßig großen Aufwand nicht zensiert
bzw. zwangsabgeschaltet werden können.',
        ],
        'Usenet' => [
            'r/usenet Wiki' => [
                'url' => 'https://www.reddit.com/r/usenet/wiki/index/',
            ],
            'Usenet Starter Guide' => [
                'url' => 'https://www.reddit.com/r/usenet/comments/18q7r0f/usenet_starter_guide/',
            ],
            '_' => 'Das [Usenet](https://en.wikipedia.org/wiki/Usenet) ist im Prinzip
ein dezentrales Forum, das datenpersistent ist und an dem man anonym teilnehmen kann
(wenn man sich bestimmt verhält). Es war in den 90er Jahren besonders populär, heute
wird es eigentlich nur noch für den Austausch von Dateien (mitunter auch nicht-lizensiert,
z.B. Filme & Serien) verwendet.',
        ],
    ],
    'Software' => [
        'Notizen/Annotation' => [
            'Xournal++' => [
                'url' => 'https://github.com/xournalpp/xournalpp',
                'description' => 'handgeschriebene Notizen & PDF-Annotationen',
            ],
            'Stylus Labs Write' => [
                'url' => 'https://github.com/styluslabs/Write',
                'description' => 'handgeschriebene Notizen',
            ],
        ],
        'Self-Hosting' => [
            'Coolify' => [
                'url' => 'https://coolify.io/',
                'description' => 'containerisierte Apps bequem selber hosten',
            ],
            'SyncThing' => [
                'url' => 'https://syncthing.net/',
                'description' => 'Sync-Server für Dateien/Verzeichnisse',
            ],
            'Stalwart' => [
                'url' => 'https://github.com/stalwartlabs/stalwart',
                'description' => 'OSS Mailserver (mit Unterstützung für JMAP)',
            ],
            'Vaultwarden' => [
                'url' => 'https://github.com/dani-garcia/vaultwarden',
                'description' => 'alternative OSS-Implementierung zu Bitwarden',
            ],
            'TINO' => [
                'url' => 'https://github.com/confirm/tino',
                'description' => 'Typst-Workspace selber hosten',
            ],
            'TeXlyre' => [
                'url' => 'https://github.com/texlyre/texlyre',
                'description' => 'Typst/LaTeX-Workspace selber hosten',
            ],
        ],
        'Web-Apps' => [
            'Haikei' => [
                'url' => 'https://app.haikei.app/',
                'description' => 'damit kann man coole [SVG](https://en.wikipedia.org/wiki/SVG)-Muster generieren',
            ],
            'JWT Debugger' => [
                'url' => 'https://www.jwt.io/',
                'description' => 'mit [JWT](https://en.wikipedia.org/wiki/JSON_Web_Token)s rumspielen',
            ],
            'CyberChef' => [
                'url' => 'https://cyberchef.org/',
                'description' => 'mit Encodings rumspielen',
            ],
            'JSFuck' => [
                'url' => 'https://jsfuck.com/',
                'description' => 'JavaScript Obfuscation-Tool',
            ],
            'Mermaid Live' => [
                'url' => 'https://mermaid.live/edit',
                'description' => 'Interaktive Umgebung für die Erstellung von [Mermaid](https://mermaid.js.org/)-Diagrammen',
            ],
        ],
        'nicht-Chromium-basierte Browser' => [
            'Firefox' => [
                'url' => 'https://firefox.com/',
                'description' => 'Gecko',
            ],
            'Safari' => [
                'url' => 'https://www.apple.com/safari/',
                'description' => 'WebKit',
            ],
            'Epiphany/GNOME Web' => [
                'url' => 'https://apps.gnome.org/Epiphany/',
                'description' => 'WebKitGTK',
            ],
            '_' => 'Es ist wichtig, nicht-Chromium-basierte Browser wie Firefox zu verwenden,
um das Machtmonopol von Google auf die Entwicklung der Web-Standards einzudämmen;
Chrome, Edge, Opera (GX), Vivaldi und Brave sind alle Beispiele für Chromium-basierte
Browser.',
        ],
        'Firefox-Erweiterungen' => [
            'uBlock Origin' => [
                'url' => 'https://ublockorigin.com/',
                'description' => 'Werbe-Blocker',
            ],
            'NoScript' => [
                'url' => 'https://noscript.net/',
                'description' => 'JavaScript-Blocker',
            ],
            'ClearURLs' => [
                'url' => 'https://addons.mozilla.org/en-US/firefox/addon/clearurls/',
                'description' => 'entfernt Tracking-Info aus URLs',
            ],
        ],
    ],
    'Lesenswerte Paper' => [
        'How NOT to review a paper – The tools and techniques of the adversarial reviewer' => [
            'url' => 'https://doi.org/10.1145/1519103.1519122',
        ],
        'Skillful writing of an awful research paper' => [
            'url' => 'https://doi.org/10.1021/ac2000169',
            'description' => 'Royce Murray',
        ],
        'Why Most Published Research Findings Are False' => [
            'url' => 'https://doi.org/10.1371/journal.pmed.0020124',
            'description' => 'John P. A. Ioannidis',
        ],
        'The computer for the 21st century' => [
            'url' => 'https://doi.org/10.1145/329124.329126',
            'description' => 'Mark Weiser',
        ],
        'Reflections on Trusting Trust' => [
            'url' => 'https://doi.org/10.1145/358198.358210',
            'description' => 'Ken Thompson',
        ],
    ],
    'Guckenswerte Videos' => [
        'How to Write a Paper in a Weekend' => [
            'url' => 'https://youtu.be/UY7sVKJPTMA',
            'description' => 'Prof. Pete Carr',
        ],
    ],
    'Lesenswerte Bücher' => [
        'Hochdeutschland' => [
            'url' => 'https://www.klett-cotta.de/produkt/alexander-schimmelbusch-hochdeutschland-9783608503807-t-2863',
            'description' => 'Alexander Schimmelbusch',
        ],
        'Geschichte eines Deutschen' => [
            'url' => 'https://de.wikipedia.org/wiki/Geschichte_eines_Deutschen',
            'description' => 'Sebastian Haffner',
        ],
        'No Place to Hide' => [
            'url' => 'https://en.wikipedia.org/wiki/No_Place_to_Hide_%28Greenwald_book%29',
            'description' => 'Glenn Greenwald',
        ],
        'Anleitung zur Selbstüberlistung' => [
            'url' => 'https://www.m-vg.de/yes/shop/article/24155-anleitung-zur-selbstueberlistung/',
            'description' => 'Christian Rieck',
        ],
        'The Pirate Book' => [
            'url' => 'https://thepiratebook.net/wp-content/uploads/The_Pirate_Book.pdf',
            'description' => 'Nicolas Maigret & Maria Roszkowska ([Backup](https://web.archive.org/web/20250201053201/http://thepiratebook.net/wp-content/uploads/The_Pirate_Book.pdf))',
        ],
    ],
    'Historisch interessant' => [
        'Mein Kampf' => [
            'url' => 'https://dn721608.ca.archive.org/0/items/Mein-Kampf2/HitlerAdolf-MeinKampf-Band1Und2855.Auflage1943818S..pdf',
            'description' => '1. u. 2. Band, digitale Nachschrift, unkommentiert',
        ],
        'Manifest der Kommunistischen Partei' => [
            'url' => 'https://www.ibiblio.org/ml/libri/e/EngelsFMarxKH_ManifestKommunistischen_p.pdf',
            'description' => 'Karl Marx & Friedrich Engels',
        ],
        '95 Thesen' => [
            'url' => 'https://upload.wikimedia.org/wikipedia/commons/a/a7/95_Thesen.pdf',
            'description' => 'Martin Luther',
        ],
        'Das Kapital' => [
            'url' => 'https://dn760104.eu.archive.org/0/items/daskapitalkritik67marx/daskapitalkritik67marx.pdf',
            'description' => 'Karl Marx',
        ],
        'Der Gesellschaftsvertrag' => [
            'url' => 'https://archive.org/download/bub_gb_msI_AAAAYAAJ/bub_gb_msI_AAAAYAAJ.pdf',
            'description' => 'Jean-Jacques Rousseau',
        ],
        'Der Fürst' => [
            'url' => 'https://www.gutenberg.org/files/39816/39816-pdf.pdf',
            'description' => 'Niccolò Machiavelli',
        ],
        'Leviathan' => [
            'url' => 'https://archive.org/download/hobbessleviathan00hobbuoft/hobbessleviathan00hobbuoft.pdf',
            'description' => 'Thomas Hobbes',
        ],
        'Zwei Abhandlungen über die Regierung' => [
            'url' => 'https://archive.org/download/twotreatisesofg00lockuoft/twotreatisesofg00lockuoft.pdf',
            'description' => 'John Locke',
        ],
        'Vom Geist der Gesetze Teil 1' => [
            'url' => 'https://dn720004.ca.archive.org/0/items/10770019bsb/10770019bsb_text.pdf',
            'description' => 'Montesquieu',
        ],
        'Vom Geist der Gesetze Teil 2' => [
            'url' => 'https://dn720806.ca.archive.org/0/items/10770020bsb/10770020bsb_text.pdf',
            'description' => 'Montesquieu',
        ],
        'Über die Freiheit' => [
            'url' => 'https://archive.org/download/onliberty00inmill/onliberty00inmill.pdf',
            'description' => 'John Stuart Mill',
        ],
        'Der Wohlstand der Nationen' => [
            'url' => 'https://archive.org/download/wealthofnations00smituoft/wealthofnations00smituoft.pdf',
            'description' => 'Adam Smith',
        ],
        'Gesammelte Aufsätze zur Religionssoziologie Teil 1' => [
            'url' => 'https://ttu-ir.tdl.org/items/f5083b6f-3f21-481e-8341-5ea70ca59c31',
            'description' => 'Max Weber',
        ],
        'Gesammelte Aufsätze zur Religionssoziologie Teil 1 (Leihverfahren)' => [
            'url' => 'https://archive.org/details/gesammelteaufstz0001webe',
            'description' => 'Max Weber',
        ],
        'Gesammelte Aufsätze zur Religionssoziologie Teil 2' => [
            'url' => 'https://archive.org/download/gesammelteaufstz00webe_0/gesammelteaufstz00webe_0.pdf',
            'description' => 'Max Weber',
        ],
        'Gesammelte Aufsätze zur Religionssoziologie Teil 3' => [
            'url' => 'https://archive.org/download/gesammelteaufs03webeuoft/gesammelteaufs03webeuoft.pdf',
            'description' => 'Max Weber',
        ],
        'Die protestantische Ethik und der Geist des Kapitalismus' => [
            'url' => 'https://archive.org/download/protestantethics00webe/protestantethics00webe.pdf',
            'description' => 'Max Weber',
        ],
        'Common Sense' => [
            'url' => 'https://archive.org/download/commonsense50pain/commonsense50pain.pdf',
            'description' => 'Thomas Paine',
        ],
        'Unabhängigkeitserklärung der USA' => [
            'url' => 'https://www.archives.gov/founding-docs/declaration-transcript',
            'description' => 'Kontinentalkongress',
        ],
        'Verfassung der USA' => [
            'url' => 'https://constitutioncenter.org/media/files/constitution.pdf',
            'description' => 'Verfassungskonvent von Philadelphia',
        ],
        'Bill of Rights' => [
            'url' => 'https://www.archives.gov/files/legislative/resources/education/bill-of-rights/images/handout-3.pdf',
            'description' => '1. Kongress der Vereinigten Staaten',
        ],
        'Erklärung der Menschen- und Bürgerrechte' => [
            'url' => 'https://www.conseil-constitutionnel.fr/sites/default/files/2019-02/20190218Erkl%C3%A4rung_der_Menschen.pdf',
            'description' => 'Französische Nationalversammlung',
        ],
        'Magna Carta' => [
            'url' => 'https://archive.org/download/MagnaCharta/MagnaCharta.pdf',
            'description' => 'König Johann von England',
        ],
        'The Federalist Papers' => [
            'url' => 'https://archive.org/download/federalistcollec00hami/federalistcollec00hami.pdf',
            'description' => 'Alexander Hamilton, James Madison & John Jay',
        ],
        'Staat und Revolution' => [
            'url' => 'https://dn720004.ca.archive.org/0/items/staatundrevoluti0000wile/staatundrevoluti0000wile.pdf',
            'description' => 'Wladimir Iljitsch Lenin',
        ],
        'Das kleine rote Buch' => [
            'url' => 'https://www.marxists.org/ebooks/mao/Quotations_from_Chairman_Mao_Tse-tung.pdf',
            'description' => 'Mao Zedong',
        ],
        'Der Geist des Faschismus' => [
            'url' => 'https://www.docdroid.net/file/download/Dg8yM3Y/der-geist-des-faschismus-von-benito-mussolini-pdf.pdf',
            'description' => 'Benito Mussolini & Giovanni Gentile',
        ],
        'Die Protokolle der Weisen von Zion' => [
            'url' => 'https://dn760003.eu.archive.org/0/items/die-protokolle-der-weisen-von-zion-und-die-juedische-weltpolitik/die_protokolle_der_weisen.pdf',
            'description' => 'antisemitisches Pamphlet, kommentiert',
        ],
        'Die Republik' => [
            'url' => 'https://archive.org/download/a604578400platuoft/a604578400platuoft.pdf',
            'description' => 'Platon',
        ],
        'Politik' => [
            'url' => 'https://archive.org/download/politicsrackh00arisuoft/politicsrackh00arisuoft_bw.pdf',
            'description' => 'Aristoteles',
        ],
        'Kritik der reinen Vernunft' => [
            'url' => 'https://ia801706.us.archive.org/27/items/kritikderreinenv19kant/kritikderreinenv19kant.pdf',
            'description' => 'Immanuel Kant',
        ],
        'Was ist Aufklärung?' => [
            'url' => 'https://www.rosalux.de/fileadmin/rls_uploads/pdfs/159_kant.pdf',
            'description' => 'Immanuel Kant',
        ],
        'Bibel' => [
            'url' => 'https://ia902909.us.archive.org/21/items/lutherbibel1535/Lutherbibel%201535.pdf',
            'description' => 'versch. Autoren, Martin Luther (Übers.)',
        ],
        'Koran' => [
            'url' => 'https://dn760003.eu.archive.org/0/items/derkoran00henn/derkoran00henn_bw.pdf',
            'description' => 'islam. Überlieferung, Max Henning (Übers.)',
        ],
        'Analekten' => [
            'url' => 'https://archive.org/download/theanalectsofcon00sootuoft/theanalectsofcon00sootuoft.pdf',
            'description' => 'Konfuzius (engl.)',
        ],
        'The Utopia' => [
            'url' => 'https://archive.org/download/TheUtopia/TheUtopia.pdf',
            'description' => 'Thomas Morus',
        ],
        'The Origin of Species' => [
            'url' => 'https://darwin-online.org.uk/converted/pdf/1861_OriginNY_F382.pdf',
            'description' => 'Charles Darwin',
        ],
        '_' => 'Hier sind auch einige „heikle“ Werke mit aufgelistet. Ich übernehme keinerlei Verantwortung für die unter den Links
auffindbaren Inhalte, empfehle ein Durchstöbern aber ausdrücklich.',
    ],
    'Fußballtheorie' => [
        'Leitfaden für eine Taktikanalyse' => [
            'url' => 'https://spielverlagerung.de/wp-content/uploads/2015/02/Leitfaden-f%C3%BCr-eine-Taktikanalyse.pdf',
        ],
        'DFB-Akademie – Taktik & Spielanalyse' => [
            'url' => 'https://www.dfb-akademie.de/taktik-spielanalyse/-/id-11008483/',
            'description' => 'Kurze Infos über Studien zu Einzelthemen',
        ],
        'Understanding core principles of play' => [
            'url' => 'https://www.fifatrainingcentre.com/en/game/game-analysis/landing-page-core-principles.php',
        ],
        'World-Class Tactics' => [
            'url' => 'https://www.fifatrainingcentre.com/en/game/game-analysis/world-class-tactics/world-class-tactics-home.php',
        ],
        'Using the goalkeeper for successful build-up' => [
            'url' => 'https://www.fifatrainingcentre.com/en/practice/elite-sessions/in-possession/building_from_the_back_skinner.php',
        ],
        'The mid-block and compactness' => [
            'url' => 'https://www.fifatrainingcentre.com/en/fwc2022/technical-and-tactical-analysis/controlling-the-game-without-the-ball--the-mid-block-and-compactness.php',
        ],
        'Übersichten' => [
            'Taktik (Fußball)' => [
                'url' => 'https://de.wikipedia.org/wiki/Taktik_(Fu%C3%9Fball)',
            ],
            'Spielsystem (Fußball)' => [
                'url' => 'https://de.wikipedia.org/wiki/Spielsystem_(Fu%C3%9Fball)',
            ],
            'Spielverlagerung für Einsteiger' => [
                'url' => 'https://spielverlagerung.de/2012/06/11/spielverlagerung-fur-dummies/',
            ],
            'Spielverlagerung Taktiktheorie' => [
                'url' => 'https://spielverlagerung.de/taktiktheorie/',
            ],
        ],
        'Grundlagen' => [
            'Halbräume' => [
                'url' => 'https://spielverlagerung.de/2014/09/06/die-halbraume/',
            ],
            'Raumdeckung' => [
                'url' => 'https://spielverlagerung.de/2013/01/02/die-raumdeckung/',
            ],
            'Manndeckung' => [
                'url' => 'https://spielverlagerung.de/2012/12/31/die-manndeckung/',
            ],
            'Gegenpressing' => [
                'url' => 'https://spielverlagerung.de/2015/07/22/taktiktheorie-das-gegenpressing/',
            ],
            'Unterschiede und Deckungsarten im Gegenpressing' => [
                'url' => 'https://spielverlagerung.de/2013/01/04/unterschiede-und-deckungsarten-im-gegenpressing/',
            ],
            'Ballbesitz' => [
                'url' => 'https://spielverlagerung.de/2013/08/07/ballbesitz-ein-taktiktheoretischer-diskurs/',
            ],
            'Deckungsschatten' => [
                'url' => 'https://spielverlagerung.de/deckungsschatten/',
            ],
            'Raumverknappung' => [
                'url' => 'https://spielverlagerung.de/raumverknappung/',
            ],
        ],
    ],
    'Musik(theorie)' => [
        'Musipedia' => [
            'url' => 'https://www.musipedia.org/',
            'description' => 'Musik-Wiki (und -Suchmaschine)',
        ],
        'Musiktheorie-Quiz für D1 (Bronze)' => [
            'url' => 'https://musiktheorie.linus-gnan.de/',
        ],
    ],
    'Übersetzer/Nachschlagewerke' => [
        'Frag Cäsar' => [
            'url' => 'https://www.frag-caesar.de/',
            'description' => 'Latein-Nachschlagwerk',
        ],
        'DeepL' => [
            'url' => 'https://www.deepl.com/de/translator',
            'description' => 'Kombination aus [Seq2Seq](https://en.wikipedia.org/wiki/Seq2seq) & [LLM(s)](https://de.wikipedia.org/wiki/Large_Language_Model)',
        ],
    ],
    'Amüsantes' => [
        'XKCD' => [
            'url' => 'http://xkcd.com/',
        ],
        'Kamelopedia' => [
            'url' => 'http://kamelopedia.net/wiki/Kamelopedia:Hauptseite',
        ],
        'Der Postillon' => [
            'url' => 'https://www.der-postillon.com/',
            'description' => 'satirische politische Nachrichten',
        ],
        'Die Tagespresse' => [
            'url' => 'https://dietagespresse.com/',
            'description' => 'wie Postillon, nur besser und für Schluchtenscheißer',
        ],
        'NICHTLUSTIG' => [
            'url' => 'http://nichtlustig.de',
            'description' => 'nicht lustig',
        ],
        'ibash' => [
            'url' => 'http://ibash.de/top_1.html',
            'description' => 'hauptsächlich alte IRC Konversationsausschnitte; eigentlich nicht lustig',
        ],
    ],
    'Sonstiges Interessantes' => [
        'OpenTrafficMap' => [
            'url' => 'https://opentrafficmap.org/',
            'description' => 'Live-Verkehrsdaten',
        ],
        'Messerinzidenz' => [
            'url' => 'https://messerinzidenz.de/',
            'description' => 'Tracker für Messerdelikte im deutschen Inland',
        ],
        'Wetterochs' => [
            'url' => 'https://www.wetterochs.de/',
            'description' => 'Detaillierte meteorologische Berichte für das Einzugsgebiet der Regnitz',
        ],
        'Weitere Linksammlungen' => [
            'Linksammlung von Philip KALUĐERČIĆ' => [
                'url' => 'https://wwwcip.cs.fau.de/~oj14ozun/links.html',
                'description' => '([Backup](https://web.archive.org/web/20260211034245/https://wwwcip.cs.fau.de/~oj14ozun/links.html))',
            ],
            'Linksammlung(en) des BKA' => [
                'url' => 'https://www.bka.de/DE/IhreSicherheit/WichtigeLinks/wichtigelinks_node.html',
            ],
            'BSI Home-Office Check' => [
                'url' => 'https://www.bsi.bund.de/SharedDocs/Downloads/DE/BSI/Cyber-Sicherheit/Themen/checkliste-home-office_linkliste.pdf?__blob=publicationFile&v=5',
            ],
        ],
    ],
];

function h(string $value): string
{
    return htmlspecialchars(
        $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}


function is_link_record(array $value): bool
{
    return
        array_key_exists('url', $value) &&
        !is_array($value['url']);
}

function path_id(array $path): string
{
    $value = implode('_', $path);

    $value = preg_replace(
        '/[^\pL\pN]+/u',
        '-',
        $value
    ) ?? '';

    $value = strtolower(trim($value, '-'));

    if ($value !== '') {
        return $value;
    }

    return 'section-' . substr(
        hash('sha256', implode('/', $path)),
        0,
        10
    );
}


function safe_url(string $url): string
{
    /*
     * Allow local links.
     */
    if (str_starts_with($url, '/')) {
        return $url;
    }

    $scheme = strtolower(
        (string) parse_url($url, PHP_URL_SCHEME)
    );

    if (in_array($scheme, ['http', 'https'], true)) {
        return $url;
    }

    return '#';
}


/*
 * Small Markdown-like formatter for explanatory text and
 * descriptions.
 *
 * Supported:
 *
 *   **bold**
 *   *italic* or _italic_
 *   `code`
 *   [link](https://example.org/)
 */
function inline_markdown(string $text): string
{
    $text = h($text);

    $text = preg_replace_callback(
        '/`([^`]+)`/',
        static fn(array $m): string =>
            '<code>' . $m[1] . '</code>',
        $text
    ) ?? $text;

    $text = preg_replace(
        '/\*\*([^*]+)\*\*/',
        '<strong>$1</strong>',
        $text
    ) ?? $text;

    $text = preg_replace(
        '/(?<!\*)\*([^*]+)\*(?!\*)/',
        '<em>$1</em>',
        $text
    ) ?? $text;

    $text = preg_replace(
        '/(?<![\pL\pN_])_([^_]+)_(?![\pL\pN_])/u',
        '<em>$1</em>',
        $text
    ) ?? $text;

    $text = preg_replace_callback(
        '/\[([^\]]+)\]\(([^)]+)\)/',
        static function (array $m): string {
            $url = htmlspecialchars_decode(
                $m[2],
                ENT_QUOTES
            );

            return
                '<a href="' .
                h(safe_url($url)) .
                '" rel="noopener noreferrer">' .
                $m[1] .
                '</a>';
        },
        $text
    ) ?? $text;

    return $text;
}


/*
 * Markdown-like block formatter used for the "_" entries.
 *
 * Supported:
 *
 *   normal paragraphs
 *   > blockquotes
 *   ---
 */
function markdown_block(string $text): string
{
    $lines = preg_split(
        '/\R/',
        trim($text)
    ) ?: [];

    $html = '';

    $paragraph = [];
    $quote = [];

    $flushParagraph =
        static function () use (&$html, &$paragraph): void {
            if ($paragraph === []) {
                return;
            }

            $html .=
                '<p>' .
                inline_markdown(
                    implode(' ', $paragraph)
                ) .
                "</p>\n";

            $paragraph = [];
        };

    $flushQuote =
        static function () use (&$html, &$quote): void {
            if ($quote === []) {
                return;
            }

            $html .=
                '<blockquote><p>' .
                inline_markdown(
                    implode(' ', $quote)
                ) .
                "</p></blockquote>\n";

            $quote = [];
        };

    foreach ($lines as $line) {
        $trim = trim($line);

        if ($trim === '---') {
            $flushParagraph();
            $flushQuote();

            $html .= "<hr>\n";

            continue;
        }

        if (str_starts_with($trim, '> ')) {
            $flushParagraph();

            $quote[] = substr($trim, 2);

            continue;
        }

        if ($trim === '') {
            $flushParagraph();
            $flushQuote();

            continue;
        }

        $flushQuote();

        $paragraph[] = $trim;
    }

    $flushParagraph();
    $flushQuote();

    return $html;
}


function link_name(string $name, string $url): string
{
    $urlWithoutQuery = explode(
        '?',
        $url,
        2
    )[0];

    if (
        str_ends_with(
            strtolower($urlWithoutQuery),
            '.pdf'
        )
    ) {
        $name = '[PDF] ' . $name;
    } elseif (
        str_contains($url, 'github.com')
    ) {
        $name = '[GitHub] ' . $name;
    } elseif (
        str_contains($url, 'doi.org')
    ) {
        $name = '[DOI] ' . $name;
    } elseif (
        str_contains($url, 'pastebin.')
    ) {
        $name = '[PasteBin] ' . $name;
    } elseif (
        str_contains($url, 'reddit.')
    ) {
        $name = '[Reddit] ' . $name;
    } elseif (
        str_contains($url, 'youtube.') ||
        str_contains($url, 'youtu.be')
    ) {
        $name = '[YouTube] ' . $name;
    } elseif (
        str_contains($url, 'wikipedia.')
    ) {
        $name = '[Wiki] ' . $name;
    }

    return $name;
}


function toc_html(
    array $links,
    array $path = []
): string {
    $categories = [];

    foreach ($links as $name => $value) {
        if (
            $name !== '_' &&
            is_array($value) &&
            !is_link_record($value) &&
            $value !== []
        ) {
            $categories[$name] = $value;
        }
    }

    if ($categories === []) {
        return '';
    }

    $html = "<ul>\n";

    foreach ($categories as $name => $value) {
        $catPath = [
            ...$path,
            (string) $name,
        ];

        $id = path_id($catPath);

        $html .=
            '<li><a href="#' .
            h($id) .
            '" rel="noopener noreferrer">' .
            h((string) $name) .
            '</a>';

        $html .= toc_html(
            $value,
            $catPath
        );

        $html .= "</li>\n";
    }

    $html .= "</ul>\n";

    return $html;
}


function links_html(
    array $links,
    array $path = []
): string {
    $depth = count($path);
    $html = '';

    if (
        isset($links['_']) &&
        is_string($links['_']) &&
        trim($links['_']) !== ''
    ) {
        $html .= markdown_block($links['_']);
    }

    $directLinks = [];
    $categories = [];

    foreach ($links as $name => $value) {
        if ($name === '_') {
            continue;
        }

        if (is_array($value) && is_link_record($value)) {
            $directLinks[$name] = $value;
        } elseif (is_array($value)) {
            $categories[$name] = $value;
        }
    }

    if ($directLinks !== []) {
        $html .= "<ul>\n";

        foreach ($directLinks as $name => $link) {
            $target = $link['url'];
            $description = $link['description'] ?? null;

            $html .=
                '<li><a href="' .
                h(safe_url($target)) .
                '" rel="noopener noreferrer">' .
                h(link_name((string) $name, $target)) .
                '</a>';

            if ($description !== null && $description !== '') {
                $html .=
                    ' -- ' .
                    inline_markdown($description);
            }

            $html .= "</li>\n";
        }

        $html .= "</ul>\n";
    }

    foreach ($categories as $name => $children) {
        if ($children === []) {
            continue;
        }

        $catPath = [...$path, (string) $name];
        $heading = min($depth + 2, 6);

        $html .=
            '<h' .
            $heading .
            ' id="' .
            h(path_id($catPath)) .
            '">' .
            h((string) $name) .
            '</h' .
            $heading .
            ">\n";

        $html .= links_html($children, $catPath);
    }

    return $html;
}

?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >
    <title>Linksammlung</title>

    <link rel="stylesheet" href="style.css">

    <style>
        ol > li + li,
        ul > li + li {
            margin-block-start: initial;
        }
    </style>
</head>

<body>

<h1>Linksammlung</h1>

<p>
    Hier findest du Links, die ich nützlich oder
    interessant finde und deshalb einfach irgendwo
    abspeichern wollte, damit ich sie jederzeit
    wiederfinden kann.
</p>

<h2>Inhaltsverzeichnis</h2>

<?= toc_html($links) ?>

<?= links_html($links) ?>

</body>
</html>
