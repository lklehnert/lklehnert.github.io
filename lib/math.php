<?php

/**
 * Standalone server-side TeX/KaTeX-ish renderer.
 *
 * Public API (and the only user-defined function in this file):
 *
 *     math(string $tex, bool $display = false): string
 *
 * Examples:
 *     <?= math('\\pi = 3.1415926535\\dots') ?>
 *     <?= math('\\frac{-b \\pm \\sqrt{b^2-4ac}}{2a}') ?>
 *     <?= math('\\int_0^\\infty e^{-x^2}\\,dx', true) ?>
 *
 * Browser-side requirement: katex.min.css. That stylesheet normally references
 * the KaTeX font files, so keep those font assets where the CSS expects them.
 * No KaTeX JavaScript, Composer package, extension, autoloader, or other PHP
 * dependency is needed.
 *
 * This is a broad TeX/KaTeX subset, not a complete TeX engine. Unknown commands
 * are emitted safely in red instead of ever becoming executable HTML.
 */
function math(string $tex, bool $display = false): string
{
    // Recursion is deliberately routed back through this same function so this
    // module can remain literally one user-defined function.
    static $depth = 0;
    static $fontStack = [];

    static $symbols = [
        // Greek
        'Alpha'=>'Α','Beta'=>'Β','Gamma'=>'Γ','Delta'=>'Δ','Epsilon'=>'Ε','Zeta'=>'Ζ','Eta'=>'Η','Theta'=>'Θ',
        'Iota'=>'Ι','Kappa'=>'Κ','Lambda'=>'Λ','Mu'=>'Μ','Nu'=>'Ν','Xi'=>'Ξ','Omicron'=>'Ο','Pi'=>'Π','Rho'=>'Ρ',
        'Sigma'=>'Σ','Tau'=>'Τ','Upsilon'=>'Υ','Phi'=>'Φ','Chi'=>'Χ','Psi'=>'Ψ','Omega'=>'Ω',
        'alpha'=>'α','beta'=>'β','gamma'=>'γ','delta'=>'δ','epsilon'=>'ϵ','varepsilon'=>'ε','zeta'=>'ζ','eta'=>'η',
        'theta'=>'θ','vartheta'=>'ϑ','iota'=>'ι','kappa'=>'κ','varkappa'=>'ϰ','lambda'=>'λ','mu'=>'μ','nu'=>'ν',
        'xi'=>'ξ','omicron'=>'ο','pi'=>'π','varpi'=>'ϖ','rho'=>'ρ','varrho'=>'ϱ','sigma'=>'σ','varsigma'=>'ς',
        'tau'=>'τ','upsilon'=>'υ','phi'=>'ϕ','varphi'=>'φ','chi'=>'χ','psi'=>'ψ','omega'=>'ω','digamma'=>'ϝ',

        // Binary operators
        'pm'=>'±','mp'=>'∓','times'=>'×','div'=>'÷','cdot'=>'⋅','cdotp'=>'·','ast'=>'∗','star'=>'⋆','circ'=>'∘',
        'bullet'=>'∙','diamond'=>'⋄','bigtriangleup'=>'△','bigtriangledown'=>'▽','triangleleft'=>'◃','triangleright'=>'▹',
        'lhd'=>'◁','rhd'=>'▷','unlhd'=>'⊴','unrhd'=>'⊵','oplus'=>'⊕','ominus'=>'⊖','otimes'=>'⊗','oslash'=>'⊘',
        'odot'=>'⊙','bigcirc'=>'◯','dagger'=>'†','ddagger'=>'‡','amalg'=>'⨿','cap'=>'∩','cup'=>'∪','uplus'=>'⊎',
        'sqcap'=>'⊓','sqcup'=>'⊔','vee'=>'∨','lor'=>'∨','wedge'=>'∧','land'=>'∧','setminus'=>'∖','smallsetminus'=>'∖',
        'wr'=>'≀','circledast'=>'⊛','circledcirc'=>'⊚','circleddash'=>'⊝','boxplus'=>'⊞','boxminus'=>'⊟','boxtimes'=>'⊠',
        'boxdot'=>'⊡','intercal'=>'⊺','veebar'=>'⊻','barwedge'=>'⊼','doublebarwedge'=>'⩞',

        // Relations
        'eq'=>'=','ne'=>'≠','neq'=>'≠','lt'=>'<','gt'=>'>','le'=>'≤','leq'=>'≤','ge'=>'≥','geq'=>'≥','leqslant'=>'⩽',
        'geqslant'=>'⩾','equiv'=>'≡','sim'=>'∼','simeq'=>'≃','approx'=>'≈','approxeq'=>'≊','cong'=>'≅','asymp'=>'≍',
        'propto'=>'∝','doteq'=>'≐','doteqdot'=>'≑','fallingdotseq'=>'≒','risingdotseq'=>'≓','triangleq'=>'≜','circeq'=>'≗',
        'bumpeq'=>'≏','Bumpeq'=>'≎','prec'=>'≺','succ'=>'≻','preceq'=>'⪯','succeq'=>'⪰','ll'=>'≪','gg'=>'≫','lll'=>'⋘',
        'ggg'=>'⋙','subset'=>'⊂','supset'=>'⊃','subseteq'=>'⊆','supseteq'=>'⊇','subsetneq'=>'⊊','supsetneq'=>'⊋',
        'sqsubset'=>'⊏','sqsupset'=>'⊐','sqsubseteq'=>'⊑','sqsupseteq'=>'⊒','in'=>'∈','notin'=>'∉','ni'=>'∋','owns'=>'∋',
        'parallel'=>'∥','nparallel'=>'∦','perp'=>'⊥','mid'=>'∣','nmid'=>'∤','models'=>'⊨','vDash'=>'⊨','Vdash'=>'⊩',
        'Vvdash'=>'⊪','vdash'=>'⊢','dashv'=>'⊣','smile'=>'⌣','frown'=>'⌢','bowtie'=>'⋈','Join'=>'⋈','pitchfork'=>'⋔',
        'between'=>'≬','therefore'=>'∴','because'=>'∵',

        // Arrows
        'leftarrow'=>'←','gets'=>'←','rightarrow'=>'→','to'=>'→','leftrightarrow'=>'↔','Leftarrow'=>'⇐','Rightarrow'=>'⇒',
        'Leftrightarrow'=>'⇔','mapsto'=>'↦','longleftarrow'=>'⟵','longrightarrow'=>'⟶','longleftrightarrow'=>'⟷',
        'Longleftarrow'=>'⟸','Longrightarrow'=>'⟹','Longleftrightarrow'=>'⟺','longmapsto'=>'⟼','uparrow'=>'↑','downarrow'=>'↓',
        'updownarrow'=>'↕','Uparrow'=>'⇑','Downarrow'=>'⇓','Updownarrow'=>'⇕','nearrow'=>'↗','searrow'=>'↘','swarrow'=>'↙',
        'nwarrow'=>'↖','hookleftarrow'=>'↩','hookrightarrow'=>'↪','leftharpoonup'=>'↼','leftharpoondown'=>'↽',
        'rightharpoonup'=>'⇀','rightharpoondown'=>'⇁','rightleftharpoons'=>'⇌','leftrightharpoons'=>'⇋','leadsto'=>'⇝',
        'rightsquigarrow'=>'⇝','twoheadleftarrow'=>'↞','twoheadrightarrow'=>'↠','leftleftarrows'=>'⇇','rightrightarrows'=>'⇉',
        'upuparrows'=>'⇈','downdownarrows'=>'⇊','rightleftarrows'=>'⇄','leftrightarrows'=>'⇆','curvearrowleft'=>'↶',
        'curvearrowright'=>'↷','circlearrowleft'=>'↺','circlearrowright'=>'↻',

        // Logic, sets, constants, miscellaneous
        'forall'=>'∀','exists'=>'∃','nexists'=>'∄','neg'=>'¬','lnot'=>'¬','top'=>'⊤','bot'=>'⊥','emptyset'=>'∅','varnothing'=>'∅',
        'infty'=>'∞','aleph'=>'ℵ','beth'=>'ℶ','gimel'=>'ℷ','daleth'=>'ℸ','hbar'=>'ℏ','hslash'=>'ℏ','ell'=>'ℓ','wp'=>'℘',
        'Re'=>'ℜ','Im'=>'ℑ','partial'=>'∂','nabla'=>'∇','angle'=>'∠','measuredangle'=>'∡','sphericalangle'=>'∢','triangle'=>'△',
        'prime'=>'′','backprime'=>'‵','surd'=>'√','degree'=>'°','mho'=>'℧','eth'=>'ð','Finv'=>'Ⅎ','Game'=>'⅁','complement'=>'∁',
        'dots'=>'…','ldots'=>'…','cdots'=>'⋯','vdots'=>'⋮','ddots'=>'⋱','dotsb'=>'⋯','dotsc'=>'…','dotsi'=>'⋯','dotsm'=>'⋯','dotso'=>'…',
        'colon'=>':','Colon'=>'∷','ldotp'=>'.','pounds'=>'£','yen'=>'¥','euro'=>'€','copyright'=>'©','registered'=>'®',
        'flat'=>'♭','natural'=>'♮','sharp'=>'♯','clubsuit'=>'♣','diamondsuit'=>'♢','heartsuit'=>'♡','spadesuit'=>'♠',
        'checkmark'=>'✓','maltese'=>'✠','lozenge'=>'◊','blacklozenge'=>'⧫','square'=>'□','blacksquare'=>'■',

        // Delimiters as ordinary named symbols
        'langle'=>'⟨','rangle'=>'⟩','lang'=>'⟨','rang'=>'⟩','lceil'=>'⌈','rceil'=>'⌉','lfloor'=>'⌊','rfloor'=>'⌋',
        'lbrace'=>'{','rbrace'=>'}','lbrack'=>'[','rbrack'=>']','lparen'=>'(','rparen'=>')','vert'=>'|','lvert'=>'|','rvert'=>'|',
        'Vert'=>'‖','lVert'=>'‖','rVert'=>'‖','backslash'=>'\\','slash'=>'/','ulcorner'=>'⌜','urcorner'=>'⌝','llcorner'=>'⌞','lrcorner'=>'⌟',
    ];

    static $symbolClass = [
        // Binary
        'pm'=>'mbin','mp'=>'mbin','times'=>'mbin','div'=>'mbin','cdot'=>'mbin','ast'=>'mbin','star'=>'mbin',
        'circ'=>'mbin','bullet'=>'mbin','diamond'=>'mbin','oplus'=>'mbin','ominus'=>'mbin','otimes'=>'mbin','oslash'=>'mbin','odot'=>'mbin',
        'cap'=>'mbin','cup'=>'mbin','uplus'=>'mbin','sqcap'=>'mbin','sqcup'=>'mbin','vee'=>'mbin','lor'=>'mbin','wedge'=>'mbin','land'=>'mbin',
        'setminus'=>'mbin','smallsetminus'=>'mbin','wr'=>'mbin','dagger'=>'mbin','ddagger'=>'mbin','amalg'=>'mbin','boxplus'=>'mbin',
        'boxminus'=>'mbin','boxtimes'=>'mbin','boxdot'=>'mbin','circledast'=>'mbin','circledcirc'=>'mbin','circleddash'=>'mbin',
        // Relations
        'eq'=>'mrel','ne'=>'mrel','neq'=>'mrel','lt'=>'mrel','gt'=>'mrel','le'=>'mrel','leq'=>'mrel','ge'=>'mrel','geq'=>'mrel',
        'leqslant'=>'mrel','geqslant'=>'mrel','equiv'=>'mrel','sim'=>'mrel','simeq'=>'mrel','approx'=>'mrel','approxeq'=>'mrel','cong'=>'mrel',
        'asymp'=>'mrel','propto'=>'mrel','doteq'=>'mrel','prec'=>'mrel','succ'=>'mrel','preceq'=>'mrel','succeq'=>'mrel','ll'=>'mrel','gg'=>'mrel',
        'lll'=>'mrel','ggg'=>'mrel','subset'=>'mrel','supset'=>'mrel','subseteq'=>'mrel','supseteq'=>'mrel','subsetneq'=>'mrel','supsetneq'=>'mrel',
        'sqsubset'=>'mrel','sqsupset'=>'mrel','sqsubseteq'=>'mrel','sqsupseteq'=>'mrel','in'=>'mrel','notin'=>'mrel','ni'=>'mrel','owns'=>'mrel',
        'parallel'=>'mrel','nparallel'=>'mrel','perp'=>'mrel','mid'=>'mrel','nmid'=>'mrel','models'=>'mrel','vDash'=>'mrel','Vdash'=>'mrel',
        'Vvdash'=>'mrel','vdash'=>'mrel','dashv'=>'mrel','smile'=>'mrel','frown'=>'mrel','bowtie'=>'mrel','Join'=>'mrel','pitchfork'=>'mrel',
        'therefore'=>'mrel','because'=>'mrel',
        // Arrows are relations
        'leftarrow'=>'mrel','gets'=>'mrel','rightarrow'=>'mrel','to'=>'mrel','leftrightarrow'=>'mrel','Leftarrow'=>'mrel','Rightarrow'=>'mrel',
        'Leftrightarrow'=>'mrel','mapsto'=>'mrel','longleftarrow'=>'mrel','longrightarrow'=>'mrel','longleftrightarrow'=>'mrel','Longleftarrow'=>'mrel',
        'Longrightarrow'=>'mrel','Longleftrightarrow'=>'mrel','longmapsto'=>'mrel','hookleftarrow'=>'mrel','hookrightarrow'=>'mrel',
        'leftharpoonup'=>'mrel','leftharpoondown'=>'mrel','rightharpoonup'=>'mrel','rightharpoondown'=>'mrel','rightleftharpoons'=>'mrel',
        'leftrightharpoons'=>'mrel','leadsto'=>'mrel','rightsquigarrow'=>'mrel','twoheadleftarrow'=>'mrel','twoheadrightarrow'=>'mrel',
        // Delimiter/punctuation classes
        'colon'=>'mpunct','cdotp'=>'mpunct','ldotp'=>'mpunct','langle'=>'mopen','lang'=>'mopen','lceil'=>'mopen','lfloor'=>'mopen','lbrace'=>'mopen','lbrack'=>'mopen','lparen'=>'mopen',
        'rangle'=>'mclose','rang'=>'mclose','rceil'=>'mclose','rfloor'=>'mclose','rbrace'=>'mclose','rbrack'=>'mclose','rparen'=>'mclose',
        // Ellipses are inner atoms in KaTeX, except for the vertical form.
        'dots'=>'minner','ldots'=>'minner','cdots'=>'minner','ddots'=>'minner','dotsb'=>'minner',
        'dotsc'=>'minner','dotsi'=>'minner','dotsm'=>'minner','dotso'=>'minner',
    ];

    static $bigOps = [
        'sum'=>'∑','prod'=>'∏','coprod'=>'∐','int'=>'∫','iint'=>'∬','iiint'=>'∭','iiiint'=>'⨌','oint'=>'∮','oiint'=>'∯','oiiint'=>'∰',
        'bigcap'=>'⋂','bigcup'=>'⋃','bigsqcup'=>'⨆','bigvee'=>'⋁','bigwedge'=>'⋀','bigodot'=>'⨀','bigotimes'=>'⨂','bigoplus'=>'⨁','biguplus'=>'⨄',
    ];

    static $operators = [
        'arccos'=>'arccos','arcsin'=>'arcsin','arctan'=>'arctan','arg'=>'arg','cos'=>'cos','cosh'=>'cosh','cot'=>'cot','coth'=>'coth',
        'csc'=>'csc','deg'=>'deg','det'=>'det','dim'=>'dim','exp'=>'exp','gcd'=>'gcd','hom'=>'hom','inf'=>'inf','ker'=>'ker','lg'=>'lg',
        'lim'=>'lim','liminf'=>'lim inf','limsup'=>'lim sup','ln'=>'ln','log'=>'log','max'=>'max','min'=>'min','Pr'=>'Pr','sec'=>'sec',
        'sin'=>'sin','sinh'=>'sinh','sup'=>'sup','tan'=>'tan','tanh'=>'tanh','argmax'=>'arg max','argmin'=>'arg min','injlim'=>'inj lim',
        'projlim'=>'proj lim','varinjlim'=>'lim','varprojlim'=>'lim','varliminf'=>'lim inf','varlimsup'=>'lim sup',
    ];

    static $accents = [
        'acute'=>'´','grave'=>'`','ddot'=>'¨','dddot'=>'⃛','ddddot'=>'⃜','tilde'=>'˜','bar'=>'¯','breve'=>'˘','check'=>'ˇ',
        'hat'=>'ˆ','vec'=>'→','dot'=>'˙','mathring'=>'˚','widehat'=>'ˆ','widetilde'=>'˜','widecheck'=>'ˇ',
        'overrightarrow'=>'→','overleftarrow'=>'←','overleftrightarrow'=>'↔','overrightharpoon'=>'⇀','overleftharpoon'=>'↼',
    ];

    // KaTeX decomposes precomposed umlauts and positions the diaeresis over
    // the italic base glyph. Its Math font has no suitable precomposed glyph.
    static $unicodeDiaeresis = [
        'ä'=>['a','.6679em','-3em','-.25em',''],
        'ö'=>['o','.6679em','-3em','-.1944em',''],
        'ü'=>['u','.6679em','-3em','-.2222em',''],
        'Ä'=>['A','.9202em','-3.2523em','-.1111em',''],
        'Ö'=>['O','.9202em','-3.2523em','-.1667em','.02778em'],
        'Ü'=>['U','.9202em','-3.2523em','-.2222em','.10903em'],
    ];
    static $diaeresisCompositions = ['a'=>'ä','o'=>'ö','u'=>'ü','A'=>'Ä','O'=>'Ö','U'=>'Ü'];

    static $fonts = [
        'mathrm'=>'mathrm','textrm'=>'mathrm','rm'=>'mathrm','mathit'=>'mathit','textit'=>'mathit','mathnormal'=>'mathnormal',
        'mathbf'=>'mathbf','textbf'=>'mathbf','bf'=>'mathbf','bold'=>'mathbf','boldsymbol'=>'boldsymbol','bm'=>'boldsymbol',
        'mathsf'=>'mathsf','textsf'=>'mathsf','sf'=>'mathsf','mathsfit'=>'mathsf','mathtt'=>'mathtt','texttt'=>'mathtt',
        'mathbb'=>'mathbb','Bbb'=>'mathbb','mathfrak'=>'mathfrak','frak'=>'mathfrak','mathcal'=>'mathcal','cal'=>'mathcal','mathscr'=>'mathscr',
    ];

    static $sizes = [
        'tiny'=>'.60em','scriptsize'=>'.70em','footnotesize'=>'.80em','small'=>'.90em','normalsize'=>'1em',
        'large'=>'1.20em','Large'=>'1.44em','LARGE'=>'1.73em','huge'=>'2.07em','Huge'=>'2.49em',
    ];

    static $spaces = [
        ','=>'.1667em', ':'=>'.2222em', ';'=>'.2778em', '!'=>'-.1667em',
        'thinspace'=>'.1667em','medspace'=>'.2222em','thickspace'=>'.2778em','negthinspace'=>'-.1667em',
        'enspace'=>'.5em','quad'=>'1em','qquad'=>'2em','space'=>'.3333em',' '=>'.3333em',
    ];

    // KaTeX's math-mode letter commands use the Math italic font. Uppercase
    // Greek remains upright unless an explicit font command says otherwise.
    static $mathItalicCommands = [
        'alpha'=>true,'beta'=>true,'gamma'=>true,'delta'=>true,'epsilon'=>true,'varepsilon'=>true,'zeta'=>true,'eta'=>true,
        'theta'=>true,'vartheta'=>true,'iota'=>true,'kappa'=>true,'varkappa'=>true,'lambda'=>true,'mu'=>true,'nu'=>true,
        'xi'=>true,'omicron'=>true,'pi'=>true,'varpi'=>true,'rho'=>true,'varrho'=>true,'sigma'=>true,'varsigma'=>true,
        'tau'=>true,'upsilon'=>true,'phi'=>true,'varphi'=>true,'chi'=>true,'psi'=>true,'omega'=>true,'digamma'=>true,
    ];

    // KaTeX's normal (non-tight) atom-spacing table. Values are 3mu, 4mu,
    // and 5mu respectively, converted to em exactly as KaTeX does.
    static $atomSpacings = [
        'mord'   => ['mop'=>'.1667em','mbin'=>'.2222em','mrel'=>'.2778em','minner'=>'.1667em'],
        'mop'    => ['mord'=>'.1667em','mop'=>'.1667em','mrel'=>'.2778em','minner'=>'.1667em'],
        'mbin'   => ['mord'=>'.2222em','mop'=>'.2222em','mopen'=>'.2222em','minner'=>'.2222em'],
        'mrel'   => ['mord'=>'.2778em','mop'=>'.2778em','mopen'=>'.2778em','minner'=>'.2778em'],
        'mopen'  => [],
        'mclose' => ['mop'=>'.1667em','mbin'=>'.2222em','mrel'=>'.2778em','minner'=>'.1667em'],
        'mpunct' => ['mord'=>'.1667em','mop'=>'.1667em','mrel'=>'.2778em','mopen'=>'.1667em','mclose'=>'.1667em','mpunct'=>'.1667em','minner'=>'.1667em'],
        'minner' => ['mord'=>'.1667em','mop'=>'.1667em','mbin'=>'.2222em','mrel'=>'.2778em','mopen'=>'.1667em','mpunct'=>'.1667em','minner'=>'.1667em'],
    ];

    static $delimiters = [
        '.'=>'', '('=>'(',')'=>')','['=>'[',']'=>']','{'=>'{','}'=>'}','|'=>'|','/'=>'/','\\'=>'\\',
        'lparen'=>'(','rparen'=>')','lbrack'=>'[','rbrack'=>']','lbrace'=>'{','rbrace'=>'}',
        'langle'=>'⟨','rangle'=>'⟩','lang'=>'⟨','rang'=>'⟩','lceil'=>'⌈','rceil'=>'⌉','lfloor'=>'⌊','rfloor'=>'⌋',
        'vert'=>'|','lvert'=>'|','rvert'=>'|','Vert'=>'‖','lVert'=>'‖','rVert'=>'‖','backslash'=>'\\',
        'uparrow'=>'↑','downarrow'=>'↓','updownarrow'=>'↕','Uparrow'=>'⇑','Downarrow'=>'⇓','Updownarrow'=>'⇕',
        'ulcorner'=>'⌜','urcorner'=>'⌝','llcorner'=>'⌞','lrcorner'=>'⌟',
    ];

    static $notMap = [
        '='=>'≠','<'=>'≮','>'=>'≯','le'=>'≰','leq'=>'≰','ge'=>'≱','geq'=>'≱','equiv'=>'≢','sim'=>'≁','simeq'=>'≄',
        'approx'=>'≉','cong'=>'≇','in'=>'∉','ni'=>'∌','owns'=>'∌','subset'=>'⊄','supset'=>'⊅','subseteq'=>'⊈','supseteq'=>'⊉',
        'parallel'=>'∦','mid'=>'∤','models'=>'⊭','vdash'=>'⊬','Vdash'=>'⊮','vDash'=>'⊭','prec'=>'⊀','succ'=>'⊁',
    ];

    $depth++;
    $topLevel = ($depth === 1);
    $activeFont = $fontStack ? $fontStack[count($fontStack) - 1] : null;

    // A recursive PCRE group gives us balanced {...} arguments without needing
    // a helper function. Backslash escapes are treated atomically.
    $groupPattern = '~\G(?<g>\{(?:\\\\.|[^{}\\\\]+|(?&g))*\})~s';
    $bracketPattern = '~\G\[(?<b>(?:\\\\.|[^\]\\\\])*)\]~s';

    $tex = trim($tex);
    if ($topLevel && strlen($tex) >= 4 && substr($tex, 0, 2) === '$$' && substr($tex, -2) === '$$') {
        $display = true;
        $tex = substr($tex, 2, -2);
    } elseif ($topLevel && strlen($tex) >= 2 && $tex[0] === '$' && substr($tex, -1) === '$') {
        $tex = substr($tex, 1, -1);
    }

    $nodes = [];
    $i = 0;
    $len = strlen($tex);

    while ($i < $len) {
        // Normal whitespace is ignored in math mode, exactly as TeX users expect.
        if (ctype_space($tex[$i])) {
            $i++;
            continue;
        }

        // Superscript/subscript attachment.
        if (($tex[$i] === '^' || $tex[$i] === '_') && $nodes) {
            $kind = $tex[$i] === '^' ? 'sup' : 'sub';
            $i++;
            while ($i < $len && ctype_space($tex[$i])) $i++;

            $raw = '';
            if ($i < $len && $tex[$i] === '{' && preg_match($groupPattern, $tex, $m, 0, $i)) {
                $raw = substr($m['g'], 1, -1);
                $i += strlen($m['g']);
            } elseif ($i < $len && $tex[$i] === '\\') {
                $start = $i;
                $i++;
                if (preg_match('/\G([A-Za-z@]+|.)/us', $tex, $m, 0, $i)) {
                    $cmd0 = $m[1];
                    $i += strlen($m[0]);
                    // Preserve one complete argument-bearing atom for common
                    // script constructs such as ^\sqrt{2} or ^\frac{a}{b}.
                    $argCount = in_array($cmd0, ['frac','dfrac','tfrac','cfrac','binom','dbinom','tbinom','overset','underset','stackrel'], true) ? 2
                        : (in_array($cmd0, ['sqrt','text','mathrm','mathbf','mathit','mathbb','mathfrak','mathcal','mathsf','mathtt','operatorname'], true) ? 1 : 0);
                    if ($cmd0 === 'sqrt') {
                        while ($i < $len && ctype_space($tex[$i])) $i++;
                        if ($i < $len && $tex[$i] === '[' && preg_match($bracketPattern, $tex, $om, 0, $i)) {
                            $i += strlen($om[0]);
                        }
                    }
                    for ($a = 0; $a < $argCount; $a++) {
                        while ($i < $len && ctype_space($tex[$i])) $i++;
                        if ($i < $len && $tex[$i] === '{' && preg_match($groupPattern, $tex, $gm, 0, $i)) {
                            $i += strlen($gm['g']);
                        } elseif ($i < $len) {
                            if ($tex[$i] === '\\') {
                                $i++;
                                if (preg_match('/\G([A-Za-z@]+|.)/us', $tex, $xm, 0, $i)) $i += strlen($xm[0]);
                            } elseif (preg_match('/\G./us', $tex, $xm, 0, $i)) {
                                $i += strlen($xm[0]);
                            }
                        }
                    }
                }
                $raw = substr($tex, $start, $i - $start);
            } elseif ($i < $len && preg_match('/\G./us', $tex, $m, 0, $i)) {
                $raw = $m[0];
                $i += strlen($m[0]);
            }

            $nodes[count($nodes)-1][$kind] = math($raw, false);
            continue;
        }

        // TeX prime shorthand x', x'', ...
        if ($tex[$i] === "'" && $nodes) {
            $count = 0;
            while ($i < $len && $tex[$i] === "'") {
                $count++;
                $i++;
            }
            $idx = count($nodes) - 1;
            $nodes[$idx]['sup'] = ($nodes[$idx]['sup'] ?? '') . '<span class="mord">' . str_repeat('′', $count) . '</span>';
            continue;
        }

        // A plain {...} group.
        if ($tex[$i] === '{' && preg_match($groupPattern, $tex, $m, 0, $i)) {
            $i += strlen($m['g']);
            $nodes[] = ['html'=>math(substr($m['g'], 1, -1), $display),'class'=>'mord','sup'=>null,'sub'=>null,'limits'=>false];
            continue;
        }

        // Optional outer math delimiters inside nested calls are harmless.
        if ($tex[$i] === '$') {
            $i++;
            continue;
        }

        // Plain character atom.
        if ($tex[$i] !== '\\') {
            if (!preg_match('/\G./us', $tex, $m, 0, $i)) {
                $i++;
                continue;
            }
            $c = $m[0];
            $i += strlen($c);

            $diaeresis = $unicodeDiaeresis[$c] ?? null;
            if ($diaeresis === null && isset($diaeresisCompositions[$c])
                && preg_match('/\G\x{0308}/u', $tex, $dm, 0, $i)) {
                $diaeresis = $unicodeDiaeresis[$diaeresisCompositions[$c]];
                $i += strlen($dm[0]);
            }
            if ($diaeresis !== null) {
                [$base, $height, $accentTop, $accentLeft, $italicCorrection] = $diaeresis;
                $fontClass = $activeFont ?? 'mathnormal';
                $accentClass = $activeFont === null ? 'mord' : 'mord ' . $activeFont;
                $baseStyle = $italicCorrection === '' ? '' : ' style="margin-right:' . $italicCorrection . '"';
                $html = '<span class="vlist-t"><span class="vlist-r"><span class="vlist" style="height:' . $height . '">'
                    . '<span style="top:-3em"><span class="pstrut" style="height:3em"></span><span class="mord ' . $fontClass . '"' . $baseStyle . '>' . $base . '</span></span>'
                    . '<span style="top:' . $accentTop . '"><span class="pstrut" style="height:3em"></span><span class="accent-body" style="left:' . $accentLeft . '"><span class="' . $accentClass . '">¨</span></span></span>'
                    . '</span></span></span>';
                $nodes[] = ['html'=>$html,'class'=>'mord accent','sup'=>null,'sub'=>null,'limits'=>false];
                continue;
            }
            $class = 'mord';
            $symbolCommand = array_search($c, $symbols, true);
            if ($c === '-') {
                $c = '−';
                $class = 'mbin';
            } elseif ($c === '*') {
                $c = '∗';
                $class = 'mbin';
            } elseif (in_array($c, ['+','−','×','÷','⋅'], true)) $class = 'mbin';
            elseif (in_array($c, ['=','<','>',':'], true)) $class = 'mrel';
            elseif (in_array($c, ['(', '[', '{', '⟨', '⌈', '⌊'], true)) $class = 'mopen';
            elseif (in_array($c, [')', ']', '}', '⟩', '⌉', '⌋', '!', '?'], true)) $class = 'mclose';
            elseif (in_array($c, [',',';'], true)) $class = 'mpunct';
            elseif ($symbolCommand !== false && isset($symbolClass[$symbolCommand])) $class = $symbolClass[$symbolCommand];
            elseif ($activeFont !== null && preg_match('/^[\p{L}\p{N}]$/u', $c)) $class = 'mord ' . $activeFont;
            elseif (preg_match('/^\p{L}$/u', $c)
                && !(preg_match('/^\p{Greek}$/u', $c) && preg_match('/^\p{Lu}$/u', $c))) {
                $class = 'mord mathnormal';
            }
            $nodes[] = ['html'=>htmlspecialchars($c, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),'class'=>$class,'sup'=>null,'sub'=>null,'limits'=>false];
            continue;
        }

        // Command token.
        $i++;
        if (!preg_match('/\G([A-Za-z@]+|.)/us', $tex, $m, 0, $i)) {
            break;
        }
        $cmd = $m[1];
        $i += strlen($m[0]);

        if (in_array($cmd, ['{','}','%','#','_','$','&'], true)) {
            $nodes[] = ['html'=>htmlspecialchars($cmd, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),'class'=>'mord','sup'=>null,'sub'=>null,'limits'=>false];
            continue;
        }

        if (isset($spaces[$cmd])) {
            $nodes[] = ['html'=>'<span class="mspace" style="margin-right:' . $spaces[$cmd] . '"></span>','class'=>'mspace','sup'=>null,'sub'=>null,'limits'=>false];
            continue;
        }

        if ($cmd === '\\' || $cmd === 'newline') {
            $nodes[] = ['html'=>'<br>','class'=>'newline','sup'=>null,'sub'=>null,'limits'=>false];
            continue;
        }

        if ($cmd === 'not') {
            while ($i < $len && ctype_space($tex[$i])) $i++;
            $key = '';
            $fallback = '';
            if ($i < $len && $tex[$i] === '\\') {
                $i++;
                if (preg_match('/\G([A-Za-z@]+|.)/us', $tex, $nm, 0, $i)) {
                    $key = $nm[1];
                    $i += strlen($nm[0]);
                    $fallback = $symbols[$key] ?? $key;
                }
            } elseif ($i < $len && preg_match('/\G./us', $tex, $nm, 0, $i)) {
                $key = $nm[0];
                $fallback = $key;
                $i += strlen($nm[0]);
            }
            if (isset($notMap[$key])) {
                $html = htmlspecialchars($notMap[$key], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            } else {
                $html = '<span style="position:relative;display:inline-block"><span>' . htmlspecialchars($fallback, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</span><span style="position:absolute;left:50%;top:50%;transform:translate(-50%,-50%) rotate(-18deg)">/</span></span>';
            }
            $nodes[] = ['html'=>$html,'class'=>'mrel','sup'=>null,'sub'=>null,'limits'=>false];
            continue;
        }

        if (isset($symbols[$cmd])) {
            $symbolAtomClass = $symbolClass[$cmd] ?? 'mord';
            if ($symbolAtomClass === 'mord' && $activeFont !== null
                && preg_match('/^\p{L}$/u', $symbols[$cmd])) {
                $symbolAtomClass .= ' ' . $activeFont;
            } elseif ($symbolAtomClass === 'mord' && isset($mathItalicCommands[$cmd])) {
                $symbolAtomClass .= ' mathnormal';
            }
            $nodes[] = [
                'html'=>htmlspecialchars($symbols[$cmd], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
                'class'=>$symbolAtomClass,'sup'=>null,'sub'=>null,'limits'=>false
            ];
            continue;
        }

        if (isset($bigOps[$cmd])) {
            $style = $display ? 'font-size:1.35em;line-height:.9' : 'font-size:1.08em;line-height:.9';
            $nodes[] = [
                'html'=>'<span class="op-symbol large-op" style="' . $style . '">' . htmlspecialchars($bigOps[$cmd], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</span>',
                'class'=>'mop op-limits','sup'=>null,'sub'=>null,'limits'=>true
            ];
            continue;
        }

        if (isset($operators[$cmd])) {
            $limits = in_array($cmd, ['lim','liminf','limsup','inf','sup','max','min','det','gcd','argmax','argmin','injlim','projlim','varinjlim','varprojlim','varliminf','varlimsup'], true);
            $nodes[] = [
                'html'=>'<span class="mathrm">' . htmlspecialchars($operators[$cmd], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</span>',
                'class'=>'mop' . ($limits ? ' op-limits' : ''),'sup'=>null,'sub'=>null,'limits'=>$limits
            ];
            continue;
        }

        if ($cmd === 'bmod' || $cmd === 'mod') {
            $nodes[] = ['html'=>'<span class="mathrm">mod</span>','class'=>$cmd === 'bmod' ? 'mbin' : 'mop','sup'=>null,'sub'=>null,'limits'=>false];
            continue;
        }
        if ($cmd === 'pmod') {
            while ($i < $len && ctype_space($tex[$i])) $i++;
            $raw = '';
            if ($i < $len && $tex[$i] === '{' && preg_match($groupPattern, $tex, $gm, 0, $i)) {
                $raw = substr($gm['g'], 1, -1);
                $i += strlen($gm['g']);
            }
            $nodes[] = ['html'=>'<span class="mopen">(</span><span class="mathrm">mod</span><span class="mspace" style="display:inline-block;width:.3333em"></span>' . math($raw, false) . '<span class="mclose">)</span>','class'=>'mord','sup'=>null,'sub'=>null,'limits'=>false];
            continue;
        }

        // Fractions.
        if (in_array($cmd, ['frac','dfrac','tfrac','cfrac'], true)) {
            $args = [];
            for ($a = 0; $a < 2; $a++) {
                while ($i < $len && ctype_space($tex[$i])) $i++;
                if ($i < $len && $tex[$i] === '{' && preg_match($groupPattern, $tex, $gm, 0, $i)) {
                    $args[] = substr($gm['g'], 1, -1);
                    $i += strlen($gm['g']);
                } elseif ($i < $len && $tex[$i] === '\\') {
                    $start = $i++;
                    if (preg_match('/\G([A-Za-z@]+|.)/us', $tex, $xm, 0, $i)) $i += strlen($xm[0]);
                    $args[] = substr($tex, $start, $i - $start);
                } elseif ($i < $len && preg_match('/\G./us', $tex, $xm, 0, $i)) {
                    $args[] = $xm[0];
                    $i += strlen($xm[0]);
                } else {
                    $args[] = '';
                }
            }
            $num = math($args[0], $display);
            $den = math($args[1], $display);
            $scale = ($cmd === 'tfrac') ? '.78em' : (($cmd === 'dfrac' || $display) ? '1em' : '.92em');
            $html = '<span class="mfrac" style="display:inline-flex;flex-direction:column;vertical-align:middle;text-align:center;line-height:1;font-size:' . $scale . ';margin:0 .08em">'
                . '<span style="display:block;padding:0 .12em .10em">' . $num . '</span>'
                . '<span style="display:block;border-top:.06em solid currentColor;padding:.10em .12em 0">' . $den . '</span></span>';
            $nodes[] = ['html'=>$html,'class'=>'mord','sup'=>null,'sub'=>null,'limits'=>false];
            continue;
        }

        // Binomial coefficients.
        if (in_array($cmd, ['binom','dbinom','tbinom'], true)) {
            $args = [];
            for ($a = 0; $a < 2; $a++) {
                while ($i < $len && ctype_space($tex[$i])) $i++;
                if ($i < $len && $tex[$i] === '{' && preg_match($groupPattern, $tex, $gm, 0, $i)) {
                    $args[] = substr($gm['g'], 1, -1);
                    $i += strlen($gm['g']);
                } else {
                    $args[] = '';
                }
            }
            $scale = ($cmd === 'tbinom') ? '.78em' : (($cmd === 'dbinom' || $display) ? '1em' : '.92em');
            $stack = '<span style="display:inline-flex;flex-direction:column;vertical-align:middle;text-align:center;line-height:1;font-size:' . $scale . '">'
                . '<span style="padding:0 .12em .08em">' . math($args[0], $display) . '</span>'
                . '<span style="padding:.08em .12em 0">' . math($args[1], $display) . '</span></span>';
            $nodes[] = ['html'=>'<span class="mopen">(</span>' . $stack . '<span class="mclose">)</span>','class'=>'minner','sup'=>null,'sub'=>null,'limits'=>false];
            continue;
        }

        // Square roots with optional index.
        if ($cmd === 'sqrt') {
            while ($i < $len && ctype_space($tex[$i])) $i++;
            $indexRaw = null;
            if ($i < $len && $tex[$i] === '[' && preg_match($bracketPattern, $tex, $om, 0, $i)) {
                $indexRaw = $om['b'];
                $i += strlen($om[0]);
            }
            while ($i < $len && ctype_space($tex[$i])) $i++;
            $radRaw = '';
            if ($i < $len && $tex[$i] === '{' && preg_match($groupPattern, $tex, $gm, 0, $i)) {
                $radRaw = substr($gm['g'], 1, -1);
                $i += strlen($gm['g']);
            } elseif ($i < $len && $tex[$i] === '\\') {
                $start = $i++;
                if (preg_match('/\G([A-Za-z@]+|.)/us', $tex, $xm, 0, $i)) $i += strlen($xm[0]);
                $radRaw = substr($tex, $start, $i - $start);
            } elseif ($i < $len && preg_match('/\G./us', $tex, $xm, 0, $i)) {
                $radRaw = $xm[0];
                $i += strlen($xm[0]);
            }
            $index = $indexRaw === null ? '' : '<span class="root" style="font-size:.62em;align-self:flex-start;margin-right:-.18em;margin-top:-.1em">' . math($indexRaw, false) . '</span>';
            $html = '<span class="sqrt" style="display:inline-flex;align-items:flex-start;vertical-align:middle">' . $index
                . '<span class="sqrt-sign" style="font-size:1.18em;line-height:1.05">√</span>'
                . '<span class="sqrt-line" style="display:inline-block;border-top:.06em solid currentColor;padding:.08em .08em 0 .06em">' . math($radRaw, $display) . '</span></span>';
            $nodes[] = ['html'=>$html,'class'=>'mord','sup'=>null,'sub'=>null,'limits'=>false];
            continue;
        }

        // \left ... \right.
        if ($cmd === 'left') {
            while ($i < $len && ctype_space($tex[$i])) $i++;
            $left = '';
            if ($i < $len && $tex[$i] === '\\') {
                $i++;
                if (preg_match('/\G([A-Za-z@]+|.)/us', $tex, $dm, 0, $i)) {
                    $key = $dm[1];
                    $i += strlen($dm[0]);
                    $left = $delimiters[$key] ?? $key;
                }
            } elseif ($i < $len && preg_match('/\G./us', $tex, $dm, 0, $i)) {
                $key = $dm[0];
                $i += strlen($dm[0]);
                $left = $delimiters[$key] ?? $key;
            }

            $bodyStart = $i;
            $scan = $i;
            $nest = 1;
            $bodyRaw = substr($tex, $bodyStart);
            $foundRight = false;
            while ($scan < $len) {
                $slash = strpos($tex, '\\', $scan);
                if ($slash === false) break;
                $afterSlash = $slash + 1;
                if (!preg_match('/\G([A-Za-z@]+|.)/us', $tex, $cm, 0, $afterSlash)) break;
                $name = $cm[1];
                $afterCmd = $afterSlash + strlen($cm[0]);
                if ($name === 'left') {
                    $nest++;
                } elseif ($name === 'right') {
                    $nest--;
                    if ($nest === 0) {
                        $bodyRaw = substr($tex, $bodyStart, $slash - $bodyStart);
                        $i = $afterCmd;
                        $foundRight = true;
                        break;
                    }
                }
                $scan = $afterCmd;
            }
            if (!$foundRight) $i = $len;

            $right = '';
            if ($foundRight) {
                while ($i < $len && ctype_space($tex[$i])) $i++;
                if ($i < $len && $tex[$i] === '\\') {
                    $i++;
                    if (preg_match('/\G([A-Za-z@]+|.)/us', $tex, $dm, 0, $i)) {
                        $key = $dm[1];
                        $i += strlen($dm[0]);
                        $right = $delimiters[$key] ?? $key;
                    }
                } elseif ($i < $len && preg_match('/\G./us', $tex, $dm, 0, $i)) {
                    $key = $dm[0];
                    $i += strlen($dm[0]);
                    $right = $delimiters[$key] ?? $key;
                }
            }

            $scale = 1.0;
            if (preg_match('/\\\\(?:d?frac|sqrt|begin|sum|prod|int)/', $bodyRaw)) $scale = 1.45;
            if (substr_count($bodyRaw, '\\frac') + substr_count($bodyRaw, '\\dfrac') > 1) $scale = 1.75;
            $ds = 'display:inline-block;line-height:1;transform:scaleY(' . $scale . ');transform-origin:center';
            $lh = $left === '' ? '' : '<span class="mopen delim-size" style="' . $ds . '">' . htmlspecialchars($left, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</span>';
            $rh = $right === '' ? '' : '<span class="mclose delim-size" style="' . $ds . '">' . htmlspecialchars($right, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</span>';
            $nodes[] = ['html'=>$lh . '<span class="minner">' . math($bodyRaw, $display) . '</span>' . $rh,'class'=>'minner','sup'=>null,'sub'=>null,'limits'=>false];
            continue;
        }

        if ($cmd === 'right' || $cmd === 'middle') {
            while ($i < $len && ctype_space($tex[$i])) $i++;
            $d = '';
            if ($i < $len && $tex[$i] === '\\') {
                $i++;
                if (preg_match('/\G([A-Za-z@]+|.)/us', $tex, $dm, 0, $i)) {
                    $key = $dm[1];
                    $i += strlen($dm[0]);
                    $d = $delimiters[$key] ?? $key;
                }
            } elseif ($i < $len && preg_match('/\G./us', $tex, $dm, 0, $i)) {
                $key = $dm[0];
                $i += strlen($dm[0]);
                $d = $delimiters[$key] ?? $key;
            }
            $nodes[] = ['html'=>'<span style="display:inline-block;transform:scaleY(1.35)">' . htmlspecialchars($d, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</span>','class'=>$cmd === 'right' ? 'mclose' : 'mrel','sup'=>null,'sub'=>null,'limits'=>false];
            continue;
        }

        // Manual delimiter sizing.
        if (in_array($cmd, ['big','bigl','bigm','bigr','Big','Bigl','Bigm','Bigr','bigg','biggl','biggm','biggr','Bigg','Biggl','Biggm','Biggr'], true)) {
            while ($i < $len && ctype_space($tex[$i])) $i++;
            $d = '';
            if ($i < $len && $tex[$i] === '\\') {
                $i++;
                if (preg_match('/\G([A-Za-z@]+|.)/us', $tex, $dm, 0, $i)) {
                    $key = $dm[1];
                    $i += strlen($dm[0]);
                    $d = $delimiters[$key] ?? $key;
                }
            } elseif ($i < $len && preg_match('/\G./us', $tex, $dm, 0, $i)) {
                $key = $dm[0];
                $i += strlen($dm[0]);
                $d = $delimiters[$key] ?? $key;
            }
            $scale = strpos($cmd, 'Bigg') === 0 ? 2.05 : (strpos($cmd, 'bigg') === 0 ? 1.78 : (strpos($cmd, 'Big') === 0 ? 1.52 : 1.28));
            $last = substr($cmd, -1);
            $class = $last === 'l' ? 'mopen' : ($last === 'r' ? 'mclose' : ($last === 'm' ? 'mrel' : 'mord'));
            $nodes[] = ['html'=>'<span style="display:inline-block;line-height:1;transform:scaleY(' . $scale . ')">' . htmlspecialchars($d, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</span>','class'=>$class,'sup'=>null,'sub'=>null,'limits'=>false];
            continue;
        }

        // Environments: matrices, cases, aligned/gathered/split.
        if ($cmd === 'begin') {
            while ($i < $len && ctype_space($tex[$i])) $i++;
            $env = '';
            if ($i < $len && $tex[$i] === '{' && preg_match($groupPattern, $tex, $gm, 0, $i)) {
                $env = trim(substr($gm['g'], 1, -1));
                $i += strlen($gm['g']);
            }

            $needleBegin = '\\begin{' . $env . '}';
            $needleEnd = '\\end{' . $env . '}';
            $bodyStart = $i;
            $scan = $i;
            $nest = 1;
            $body = substr($tex, $bodyStart);
            while ($scan < $len) {
                $pb = strpos($tex, $needleBegin, $scan);
                $pe = strpos($tex, $needleEnd, $scan);
                if ($pe === false) {
                    $i = $len;
                    break;
                }
                if ($pb !== false && $pb < $pe) {
                    $nest++;
                    $scan = $pb + strlen($needleBegin);
                    continue;
                }
                $nest--;
                if ($nest === 0) {
                    $body = substr($tex, $bodyStart, $pe - $bodyStart);
                    $i = $pe + strlen($needleEnd);
                    break;
                }
                $scan = $pe + strlen($needleEnd);
            }

            if ($env === 'array') {
                $bp = 0;
                while ($bp < strlen($body) && ctype_space($body[$bp])) $bp++;
                if ($bp < strlen($body) && $body[$bp] === '{' && preg_match($groupPattern, $body, $pm, 0, $bp)) {
                    $body = substr($body, $bp + strlen($pm['g']));
                }
            }

            // Split top-level cells/rows. Braced \ and & are left untouched.
            $rows = [[]];
            $cell = '';
            $brace = 0;
            $blen = strlen($body);
            for ($j = 0; $j < $blen; $j++) {
                $bc = $body[$j];
                if ($bc === '{') {
                    $brace++;
                    $cell .= $bc;
                    continue;
                }
                if ($bc === '}') {
                    $brace = max(0, $brace - 1);
                    $cell .= $bc;
                    continue;
                }
                if ($brace === 0 && $bc === '&') {
                    $rows[count($rows)-1][] = $cell;
                    $cell = '';
                    continue;
                }
                if ($brace === 0 && $bc === '\\' && $j + 1 < $blen && $body[$j+1] === '\\') {
                    $rows[count($rows)-1][] = $cell;
                    $rows[] = [];
                    $cell = '';
                    $j++;
                    if ($j + 1 < $blen && $body[$j+1] === '[') {
                        $j += 2;
                        while ($j < $blen && $body[$j] !== ']') $j++;
                    }
                    continue;
                }
                $cell .= $bc;
            }
            $rows[count($rows)-1][] = $cell;
            if (count($rows) > 1) {
                $lastRow = $rows[count($rows)-1];
                if (count($lastRow) === 1 && trim($lastRow[0]) === '') array_pop($rows);
            }

            $matrixEnvs = ['matrix','pmatrix','bmatrix','Bmatrix','vmatrix','Vmatrix','smallmatrix','array','subarray'];
            if (in_array($env, $matrixEnvs, true)) {
                $table = '<span class="mtable" style="display:inline-table;vertical-align:middle;border-collapse:separate;border-spacing:.5em .15em">';
                foreach ($rows as $row) {
                    $table .= '<span style="display:table-row">';
                    foreach ($row as $cell0) {
                        $table .= '<span style="display:table-cell;text-align:center;white-space:nowrap">' . math(trim($cell0), $display) . '</span>';
                    }
                    $table .= '</span>';
                }
                $table .= '</span>';
                $pairs = ['pmatrix'=>['(',')'],'bmatrix'=>['[',']'],'Bmatrix'=>['{','}'],'vmatrix'=>['|','|'],'Vmatrix'=>['‖','‖']];
                if (isset($pairs[$env])) {
                    $table = '<span class="mopen" style="display:inline-block;transform:scaleY(1.45)">' . $pairs[$env][0] . '</span>' . $table
                        . '<span class="mclose" style="display:inline-block;transform:scaleY(1.45)">' . $pairs[$env][1] . '</span>';
                }
                if ($env === 'smallmatrix') $table = '<span style="font-size:.75em">' . $table . '</span>';
                $nodes[] = ['html'=>$table,'class'=>'minner','sup'=>null,'sub'=>null,'limits'=>false];
                continue;
            }

            if (in_array($env, ['cases','dcases','rcases','drcases'], true)) {
                $table = '<span class="mtable" style="display:inline-table;vertical-align:middle;border-spacing:.45em .12em">';
                foreach ($rows as $row) {
                    $table .= '<span style="display:table-row">';
                    foreach ($row as $ci=>$cell0) {
                        $table .= '<span style="display:table-cell;text-align:' . ($ci === 0 ? 'right' : 'left') . ';white-space:nowrap">' . math(trim($cell0), $display) . '</span>';
                    }
                    $table .= '</span>';
                }
                $table .= '</span>';
                $rightCase = in_array($env, ['rcases','drcases'], true);
                $braceHtml = '<span style="display:inline-block;font-size:1.5em;transform:scaleY(1.45);line-height:1">' . ($rightCase ? '}' : '{') . '</span>';
                $nodes[] = ['html'=>$rightCase ? ($table . $braceHtml) : ($braceHtml . $table),'class'=>'minner','sup'=>null,'sub'=>null,'limits'=>false];
                continue;
            }

            if (in_array($env, ['aligned','alignedat','gathered','split'], true)) {
                $table = '<span class="mtable" style="display:inline-table;vertical-align:middle;border-spacing:.28em .12em">';
                foreach ($rows as $row) {
                    $table .= '<span style="display:table-row">';
                    foreach ($row as $ci=>$cell0) {
                        $align = $env === 'gathered' ? 'center' : (($ci % 2 === 0) ? 'right' : 'left');
                        $table .= '<span style="display:table-cell;text-align:' . $align . ';white-space:nowrap">' . math(trim($cell0), $display) . '</span>';
                    }
                    $table .= '</span>';
                }
                $table .= '</span>';
                $nodes[] = ['html'=>$table,'class'=>'minner','sup'=>null,'sub'=>null,'limits'=>false];
                continue;
            }

            $nodes[] = ['html'=>math($body, $display),'class'=>'minner','sup'=>null,'sub'=>null,'limits'=>false];
            continue;
        }

        // Text mode.
        if (in_array($cmd, ['text','textnormal','textup','textmd'], true)) {
            while ($i < $len && ctype_space($tex[$i])) $i++;
            $raw = '';
            if ($i < $len && $tex[$i] === '{' && preg_match($groupPattern, $tex, $gm, 0, $i)) {
                $raw = substr($gm['g'], 1, -1);
                $i += strlen($gm['g']);
            }
            $raw = str_replace(['\\%','\\#','\\&','\\_','\\{','\\}','\\$'], ['%','#','&','_','{','}','$'], $raw);
            $nodes[] = ['html'=>'<span class="mord text"><span class="mathrm" style="white-space:pre">' . htmlspecialchars($raw, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</span></span>','class'=>'mord','sup'=>null,'sub'=>null,'limits'=>false];
            continue;
        }

        // Fonts. Braced form is functional; unbraced form acts as a TeX declaration
        // over the rest of the current group (e.g. {\bf AB}).
        if (isset($fonts[$cmd])) {
            while ($i < $len && ctype_space($tex[$i])) $i++;
            if ($i < $len && $tex[$i] === '{' && preg_match($groupPattern, $tex, $gm, 0, $i)) {
                $raw = substr($gm['g'], 1, -1);
                $i += strlen($gm['g']);
            } else {
                $raw = substr($tex, $i);
                $i = $len;
            }
            $fontStack[] = $fonts[$cmd];
            try {
                $fontHtml = math($raw, $display);
            } finally {
                array_pop($fontStack);
            }
            $nodes[] = ['html'=>$fontHtml,'class'=>'mord','sup'=>null,'sub'=>null,'limits'=>false];
            continue;
        }

        // Size declarations also accept the convenient functional form \Large{...}.
        if (isset($sizes[$cmd])) {
            while ($i < $len && ctype_space($tex[$i])) $i++;
            if ($i < $len && $tex[$i] === '{' && preg_match($groupPattern, $tex, $gm, 0, $i)) {
                $raw = substr($gm['g'], 1, -1);
                $i += strlen($gm['g']);
            } else {
                $raw = substr($tex, $i);
                $i = $len;
            }
            $nodes[] = ['html'=>'<span class="sizing" style="font-size:' . $sizes[$cmd] . '">' . math($raw, $display) . '</span>','class'=>'mord','sup'=>null,'sub'=>null,'limits'=>false];
            continue;
        }

        if ($cmd === 'operatorname') {
            $star = ($i < $len && $tex[$i] === '*');
            if ($star) $i++;
            while ($i < $len && ctype_space($tex[$i])) $i++;
            $raw = '';
            if ($i < $len && $tex[$i] === '{' && preg_match($groupPattern, $tex, $gm, 0, $i)) {
                $raw = substr($gm['g'], 1, -1);
                $i += strlen($gm['g']);
            }
            $nodes[] = ['html'=>'<span class="mathrm">' . htmlspecialchars($raw, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</span>','class'=>'mop' . ($star ? ' op-limits' : ''),'sup'=>null,'sub'=>null,'limits'=>$star];
            continue;
        }

        // Accents.
        if (isset($accents[$cmd])) {
            while ($i < $len && ctype_space($tex[$i])) $i++;
            $raw = '';
            if ($i < $len && $tex[$i] === '{' && preg_match($groupPattern, $tex, $gm, 0, $i)) {
                $raw = substr($gm['g'], 1, -1);
                $i += strlen($gm['g']);
            }
            $html = '<span class="accent" style="display:inline-flex;flex-direction:column;align-items:center;vertical-align:middle;line-height:1">'
                . '<span style="height:.42em;line-height:.42em;font-size:.82em;min-width:100%;text-align:center">' . htmlspecialchars($accents[$cmd], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</span>'
                . '<span>' . math($raw, $display) . '</span></span>';
            $nodes[] = ['html'=>$html,'class'=>'mord','sup'=>null,'sub'=>null,'limits'=>false];
            continue;
        }

        if (in_array($cmd, ['overline','underline','underbar'], true)) {
            while ($i < $len && ctype_space($tex[$i])) $i++;
            $raw = '';
            if ($i < $len && $tex[$i] === '{' && preg_match($groupPattern, $tex, $gm, 0, $i)) {
                $raw = substr($gm['g'], 1, -1);
                $i += strlen($gm['g']);
            }
            $style = $cmd === 'overline' ? 'border-top:.06em solid currentColor;padding-top:.08em' : 'border-bottom:.06em solid currentColor;padding-bottom:.08em';
            $nodes[] = ['html'=>'<span style="display:inline-block;' . $style . '">' . math($raw, $display) . '</span>','class'=>'mord','sup'=>null,'sub'=>null,'limits'=>false];
            continue;
        }

        if (in_array($cmd, ['overbrace','underbrace'], true)) {
            while ($i < $len && ctype_space($tex[$i])) $i++;
            $raw = '';
            if ($i < $len && $tex[$i] === '{' && preg_match($groupPattern, $tex, $gm, 0, $i)) {
                $raw = substr($gm['g'], 1, -1);
                $i += strlen($gm['g']);
            }
            if ($cmd === 'overbrace') {
                $html = '<span style="display:inline-flex;flex-direction:column;align-items:center;line-height:1"><span style="transform:scaleX(1.25)">⏞</span><span>' . math($raw, $display) . '</span></span>';
            } else {
                $html = '<span style="display:inline-flex;flex-direction:column;align-items:center;line-height:1"><span>' . math($raw, $display) . '</span><span style="transform:scaleX(1.25)">⏟</span></span>';
            }
            $nodes[] = ['html'=>$html,'class'=>'mord','sup'=>null,'sub'=>null,'limits'=>false];
            continue;
        }

        // Stacking commands.
        if (in_array($cmd, ['overset','stackrel','underset'], true)) {
            $args = [];
            for ($a = 0; $a < 2; $a++) {
                while ($i < $len && ctype_space($tex[$i])) $i++;
                if ($i < $len && $tex[$i] === '{' && preg_match($groupPattern, $tex, $gm, 0, $i)) {
                    $args[] = substr($gm['g'], 1, -1);
                    $i += strlen($gm['g']);
                } else {
                    $args[] = '';
                }
            }
            if ($cmd === 'underset') {
                $html = '<span style="display:inline-flex;flex-direction:column;align-items:center;line-height:1"><span>' . math($args[1], $display) . '</span><span class="sizing reset-size6 size3 mtight">' . math($args[0], false) . '</span></span>';
            } else {
                $html = '<span style="display:inline-flex;flex-direction:column;align-items:center;line-height:1"><span class="sizing reset-size6 size3 mtight">' . math($args[0], false) . '</span><span>' . math($args[1], $display) . '</span></span>';
            }
            $nodes[] = ['html'=>$html,'class'=>'mrel','sup'=>null,'sub'=>null,'limits'=>false];
            continue;
        }

        if ($cmd === 'substack') {
            while ($i < $len && ctype_space($tex[$i])) $i++;
            $raw = '';
            if ($i < $len && $tex[$i] === '{' && preg_match($groupPattern, $tex, $gm, 0, $i)) {
                $raw = substr($gm['g'], 1, -1);
                $i += strlen($gm['g']);
            }
            $parts = preg_split('/\\\\\\\\/', $raw) ?: [$raw];
            $html = '<span class="sizing reset-size6 size3 mtight" style="display:inline-flex;flex-direction:column;align-items:center;line-height:1.05">';
            foreach ($parts as $part) $html .= '<span>' . math($part, false) . '</span>';
            $nodes[] = ['html'=>$html . '</span>','class'=>'mord','sup'=>null,'sub'=>null,'limits'=>false];
            continue;
        }

        // Colors. For safety, accept only normal CSS color names or hex forms.
        if ($cmd === 'textcolor' || $cmd === 'color') {
            while ($i < $len && ctype_space($tex[$i])) $i++;
            $color = '';
            if ($i < $len && $tex[$i] === '{' && preg_match($groupPattern, $tex, $gm, 0, $i)) {
                $color = trim(substr($gm['g'], 1, -1));
                $i += strlen($gm['g']);
            }
            if (!preg_match('/^(?:#?[0-9A-Fa-f]{3,8}|[A-Za-z]{1,24})$/', $color)) $color = 'currentColor';

            while ($i < $len && ctype_space($tex[$i])) $i++;
            if ($i < $len && $tex[$i] === '{' && preg_match($groupPattern, $tex, $gm, 0, $i)) {
                $raw = substr($gm['g'], 1, -1);
                $i += strlen($gm['g']);
            } elseif ($cmd === 'color') {
                // KaTeX/TeX switch form: {\color{blue} F=ma}.
                $raw = substr($tex, $i);
                $i = $len;
            } else {
                $raw = '';
            }

            $nodes[] = ['html'=>'<span style="color:' . htmlspecialchars($color, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '">' . math($raw, $display) . '</span>','class'=>'mord','sup'=>null,'sub'=>null,'limits'=>false];
            continue;
        }

        if ($cmd === 'colorbox' || $cmd === 'fcolorbox') {
            $argCount = $cmd === 'fcolorbox' ? 3 : 2;
            $args = [];
            for ($a = 0; $a < $argCount; $a++) {
                while ($i < $len && ctype_space($tex[$i])) $i++;
                if ($i < $len && $tex[$i] === '{' && preg_match($groupPattern, $tex, $gm, 0, $i)) {
                    $args[] = substr($gm['g'], 1, -1);
                    $i += strlen($gm['g']);
                } else {
                    $args[] = '';
                }
            }
            if ($cmd === 'colorbox') {
                $bg = trim($args[0]);
                if (!preg_match('/^(?:#?[0-9A-Fa-f]{3,8}|[A-Za-z]{1,24})$/', $bg)) $bg = 'transparent';
                $html = '<span style="background:' . htmlspecialchars($bg, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . ';padding:.12em .2em;border-radius:.05em">' . math($args[1], $display) . '</span>';
            } else {
                $border = trim($args[0]);
                $bg = trim($args[1]);
                if (!preg_match('/^(?:#?[0-9A-Fa-f]{3,8}|[A-Za-z]{1,24})$/', $border)) $border = 'currentColor';
                if (!preg_match('/^(?:#?[0-9A-Fa-f]{3,8}|[A-Za-z]{1,24})$/', $bg)) $bg = 'transparent';
                $html = '<span style="border:.06em solid ' . htmlspecialchars($border, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . ';background:' . htmlspecialchars($bg, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . ';padding:.12em .2em">' . math($args[2], $display) . '</span>';
            }
            $nodes[] = ['html'=>$html,'class'=>'mord','sup'=>null,'sub'=>null,'limits'=>false];
            continue;
        }

        // Boxes / cancellation.
        if (in_array($cmd, ['boxed','fbox','cancel','bcancel','xcancel'], true)) {
            while ($i < $len && ctype_space($tex[$i])) $i++;
            $raw = '';
            if ($i < $len && $tex[$i] === '{' && preg_match($groupPattern, $tex, $gm, 0, $i)) {
                $raw = substr($gm['g'], 1, -1);
                $i += strlen($gm['g']);
            }
            if ($cmd === 'boxed' || $cmd === 'fbox') {
                $html = '<span style="display:inline-block;border:.06em solid currentColor;padding:.18em .24em">' . math($raw, $display) . '</span>';
            } else {
                $lines = $cmd === 'cancel'
                    ? 'linear-gradient(to top right,transparent 47%,currentColor 48%,currentColor 52%,transparent 53%)'
                    : ($cmd === 'bcancel'
                        ? 'linear-gradient(to bottom right,transparent 47%,currentColor 48%,currentColor 52%,transparent 53%)'
                        : 'linear-gradient(to top right,transparent 47%,currentColor 48%,currentColor 52%,transparent 53%),linear-gradient(to bottom right,transparent 47%,currentColor 48%,currentColor 52%,transparent 53%)');
                $html = '<span style="display:inline-block;background-image:' . $lines . '">' . math($raw, $display) . '</span>';
            }
            $nodes[] = ['html'=>$html,'class'=>'mord','sup'=>null,'sub'=>null,'limits'=>false];
            continue;
        }

        // Phantom/smash helpers.
        if (in_array($cmd, ['phantom','hphantom','vphantom','smash'], true)) {
            while ($i < $len && ctype_space($tex[$i])) $i++;
            $raw = '';
            if ($i < $len && $tex[$i] === '{' && preg_match($groupPattern, $tex, $gm, 0, $i)) {
                $raw = substr($gm['g'], 1, -1);
                $i += strlen($gm['g']);
            }
            $html = $cmd === 'smash'
                ? '<span style="display:inline-block;line-height:0">' . math($raw, $display) . '</span>'
                : '<span style="visibility:hidden">' . math($raw, $display) . '</span>';
            $nodes[] = ['html'=>$html,'class'=>'mord','sup'=>null,'sub'=>null,'limits'=>false];
            continue;
        }

        // Bra-ket notation.
        if (in_array($cmd, ['bra','Bra','ket','Ket','braket','Braket'], true)) {
            while ($i < $len && ctype_space($tex[$i])) $i++;
            $raw = '';
            if ($i < $len && $tex[$i] === '{' && preg_match($groupPattern, $tex, $gm, 0, $i)) {
                $raw = substr($gm['g'], 1, -1);
                $i += strlen($gm['g']);
            }
            $inside = math($raw, $display);
            if ($cmd === 'bra' || $cmd === 'Bra') $html = '<span class="mopen">⟨</span>' . $inside . '<span class="mclose">|</span>';
            elseif ($cmd === 'ket' || $cmd === 'Ket') $html = '<span class="mopen">|</span>' . $inside . '<span class="mclose">⟩</span>';
            else $html = '<span class="mopen">⟨</span>' . $inside . '<span class="mclose">⟩</span>';
            $nodes[] = ['html'=>$html,'class'=>'minner','sup'=>null,'sub'=>null,'limits'=>false];
            continue;
        }

        // Class-forcing commands.
        $forcedClass = ['mathord'=>'mord','mathop'=>'mop','mathbin'=>'mbin','mathrel'=>'mrel','mathopen'=>'mopen','mathclose'=>'mclose','mathpunct'=>'mpunct','mathinner'=>'minner'];
        if (isset($forcedClass[$cmd])) {
            while ($i < $len && ctype_space($tex[$i])) $i++;
            $raw = '';
            if ($i < $len && $tex[$i] === '{' && preg_match($groupPattern, $tex, $gm, 0, $i)) {
                $raw = substr($gm['g'], 1, -1);
                $i += strlen($gm['g']);
            }
            $nodes[] = ['html'=>math($raw, $display),'class'=>$forcedClass[$cmd],'sup'=>null,'sub'=>null,'limits'=>false];
            continue;
        }

        // Style switches: braced functional form or TeX-style declaration form.
        if (in_array($cmd, ['displaystyle','textstyle','scriptstyle','scriptscriptstyle'], true)) {
            while ($i < $len && ctype_space($tex[$i])) $i++;
            if ($i < $len && $tex[$i] === '{' && preg_match($groupPattern, $tex, $gm, 0, $i)) {
                $raw = substr($gm['g'], 1, -1);
                $i += strlen($gm['g']);
            } else {
                $raw = substr($tex, $i);
                $i = $len;
            }
            $fs = $cmd === 'scriptstyle' ? '.72em' : ($cmd === 'scriptscriptstyle' ? '.60em' : '1em');
            $nodes[] = ['html'=>'<span style="font-size:' . $fs . '">' . math($raw, $cmd === 'displaystyle') . '</span>','class'=>'mord','sup'=>null,'sub'=>null,'limits'=>false];
            continue;
        }

        if (in_array($cmd, ['limits','nolimits','allowbreak','nobreak','relax'], true)) {
            if ($cmd === 'limits' && $nodes) $nodes[count($nodes)-1]['limits'] = true;
            if ($cmd === 'nolimits' && $nodes) $nodes[count($nodes)-1]['limits'] = false;
            continue;
        }

        // \char"263A (hex) and \char9786 (decimal).
        if ($cmd === 'char') {
            while ($i < $len && ctype_space($tex[$i])) $i++;
            $base = 10;
            if ($i < $len && $tex[$i] === '"') {
                $base = 16;
                $i++;
            }
            $start = $i;
            while ($i < $len && preg_match($base === 16 ? '/[0-9A-Fa-f]/' : '/[0-9]/', $tex[$i])) $i++;
            $digits = substr($tex, $start, $i - $start);
            if ($digits !== '') {
                $cp = intval($digits, $base);
                if ($cp >= 0 && $cp <= 0x10FFFF && !($cp >= 0xD800 && $cp <= 0xDFFF)) {
                    if ($cp <= 0x7F) $utf8 = chr($cp);
                    elseif ($cp <= 0x7FF) $utf8 = chr(0xC0 | ($cp >> 6)) . chr(0x80 | ($cp & 0x3F));
                    elseif ($cp <= 0xFFFF) $utf8 = chr(0xE0 | ($cp >> 12)) . chr(0x80 | (($cp >> 6) & 0x3F)) . chr(0x80 | ($cp & 0x3F));
                    else $utf8 = chr(0xF0 | ($cp >> 18)) . chr(0x80 | (($cp >> 12) & 0x3F)) . chr(0x80 | (($cp >> 6) & 0x3F)) . chr(0x80 | ($cp & 0x3F));
                    $nodes[] = ['html'=>htmlspecialchars($utf8, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),'class'=>'mord','sup'=>null,'sub'=>null,'limits'=>false];
                    continue;
                }
            }
        }

        // Unknown commands fail visibly and safely, in KaTeX-like error red.
        $nodes[] = [
            'html'=>'<span style="color:#cc0000">' . htmlspecialchars('\\' . $cmd, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</span>',
            'class'=>'mord','sup'=>null,'sub'=>null,'limits'=>false
        ];
    }

    // KaTeX turns a binary operator into an ordinary atom where it cannot be
    // binary (for example, the leading minus in -x or the minus after =).
    $atomNames = ['mord'=>true,'mop'=>true,'mbin'=>true,'mrel'=>true,'mopen'=>true,'mclose'=>true,'mpunct'=>true,'minner'=>true];
    $atomRuns = [[]];
    foreach ($nodes as $nodeIndex => $node) {
        if ($node['class'] === 'newline') {
            $atomRuns[] = [];
            continue;
        }
        foreach (explode(' ', $node['class']) as $className) {
            if (isset($atomNames[$className])) {
                $nodes[$nodeIndex]['atom'] = $className;
                $atomRuns[count($atomRuns) - 1][] = $nodeIndex;
                break;
            }
        }
    }
    $leftCancellers = ['mbin'=>true,'mopen'=>true,'mrel'=>true,'mop'=>true,'mpunct'=>true];
    $rightCancellers = ['mrel'=>true,'mclose'=>true,'mpunct'=>true];
    foreach ($atomRuns as $atomIndexes) {
        foreach ($atomIndexes as $atomPosition => $nodeIndex) {
            if ($nodes[$nodeIndex]['atom'] !== 'mbin') continue;
            $left = $atomPosition === 0 ? 'leftmost' : $nodes[$atomIndexes[$atomPosition - 1]]['atom'];
            $right = $atomPosition === count($atomIndexes) - 1 ? 'rightmost' : $nodes[$atomIndexes[$atomPosition + 1]]['atom'];
            if ($left === 'leftmost' || isset($leftCancellers[$left]) || $right === 'rightmost' || isset($rightCancellers[$right])) {
                $nodes[$nodeIndex]['class'] = preg_replace('/\bmbin\b/', 'mord', $nodes[$nodeIndex]['class'], 1);
                $nodes[$nodeIndex]['atom'] = 'mord';
            }
        }
    }

    // Render the node list and insert the same normal-style inter-atom glue as
    // KaTeX. Explicit spaces do not themselves participate in atom spacing.
    $html = '';
    $previousAtom = null;
    foreach ($nodes as $n) {
        $class = $n['class'] ?: 'mord';
        $sup = $n['sup'];
        $sub = $n['sub'];

        if ($class === 'mspace') {
            $html .= $n['html'];
            continue;
        }
        if ($class === 'newline') {
            $html .= '<span class="newline">' . $n['html'] . '</span>';
            $previousAtom = null;
            continue;
        }

        $atom = $n['atom'] ?? null;
        if ($previousAtom !== null && $atom !== null && isset($atomSpacings[$previousAtom][$atom])) {
            $html .= '<span class="mspace" style="margin-right:' . $atomSpacings[$previousAtom][$atom] . '"></span>';
        }

        if ($sup === null && $sub === null) {
            $html .= '<span class="' . $class . '">' . $n['html'] . '</span>';
            $previousAtom = $atom;
            continue;
        }

        if ($display && $n['limits']) {
            $above = $sup === null ? '' : '<span class="sizing reset-size6 size3 mtight" style="display:block;line-height:1;text-align:center;margin-bottom:.08em">' . $sup . '</span>';
            $below = $sub === null ? '' : '<span class="sizing reset-size6 size3 mtight" style="display:block;line-height:1;text-align:center;margin-top:.08em">' . $sub . '</span>';
            $html .= '<span class="' . $class . '" style="display:inline-flex;flex-direction:column;align-items:center;vertical-align:middle">'
                . $above . '<span>' . $n['html'] . '</span>' . $below . '</span>';
            $previousAtom = $atom;
            continue;
        }

        $above = $sup === null
            ? '<span style="display:block;height:.45em"></span>'
            : '<span style="display:block;height:1em;line-height:1;white-space:nowrap">' . $sup . '</span>';
        $below = $sub === null
            ? ''
            : '<span style="display:block;height:1em;line-height:1;white-space:nowrap">' . $sub . '</span>';
        $html .= '<span class="' . $class . '" style="display:inline-flex;align-items:center;vertical-align:middle">'
            . '<span>' . $n['html'] . '</span>'
            . '<span class="sizing reset-size6 size3 mtight" style="display:inline-flex;flex-direction:column;line-height:.9;margin-left:.06em;align-self:center">'
            . $above . $below . '</span></span>';
        $previousAtom = $atom;
    }

    $depth--;

    if (!$topLevel) {
        return $html;
    }

    $label = htmlspecialchars($tex, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    if ($display) {
        return '<span class="katex-display"><span class="katex" role="math" aria-label="' . $label . '"><span class="katex-html" aria-hidden="true">' . $html . '</span></span></span>';
    }
    return '<span class="katex" role="math" aria-label="' . $label . '"><span class="katex-html" aria-hidden="true">' . $html . '</span></span>';
}