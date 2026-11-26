/**
 * Vestibular da Academia Vila Belmiro: cobrança de pênalti.
 *
 * Regras (devem ficar iguais às de includes/regras_vestibular.php):
 *  - 5 fases; cada gol passa de fase.
 *  - Nota inicial 10; cada chute perdido tira 2 pontos (nota 0 = eliminado).
 *  - Aprovado: concluiu as 5 fases com nota >= 5.
 *
 * O PHP recalcula a nota ao salvar, então este arquivo só envia "fases" e "erros".
 */
(function () {
    'use strict';

    /* ---------- Configuração ---------- */
    var CFG = { fases: 5, notaInicial: 10, penalidade: 2, notaMinima: 5 };
    var MATERIAS = ['Língua Portuguesa', 'Matemática', 'História do Futebol', 'Ciências do Esporte', 'Redação Final'];

    var W = 720, H = 420;
    var GOL = { x: 170, y: 70, w: 380, h: 170 };
    var SPOT = { x: 360, y: 352 };
    var BASE = { x: GOL.x + GOL.w / 2, y: GOL.y + GOL.h - 44 };   // posição inicial do goleiro

    /* ---------- Elementos da página ---------- */
    function el(id) { return document.getElementById(id); }

    var cv = el('campo');
    if (!cv) { return; }
    var ctx = cv.getContext('2d');
    cv.width = W;
    cv.height = H;

    var formIns = el('form-inscricao');
    var inNome = el('nome');
    var inEmail = el('email');
    var erroIns = el('erro-inscricao');
    var areaJogo = el('area-jogo');
    var painelFim = el('painel-fim');
    var hudNota = el('hud-nota');
    var hudNotaBox = el('hud-nota-box');
    var hudFase = el('hud-fase');
    var hudMateria = el('hud-materia');
    var hudErros = el('hud-erros');
    var trilha = el('trilha');
    var fimTitulo = el('fim-titulo');
    var fimDetalhe = el('fim-detalhe');
    var btnDeNovo = el('btn-de-novo');
    var fNome = el('f-nome');
    var fEmail = el('f-email');
    var fFases = el('f-fases');
    var fErros = el('f-erros');

    /* ---------- Estado do jogo ---------- */
    var jogo = { estado: 'parado', concluidas: 0, erros: 0, nota: CFG.notaInicial, tempoMira: 0, espera: 0 };
    var ret = { x: GOL.x + GOL.w / 2, y: GOL.y + GOL.h / 2 };
    var bola = null;
    var goleiro = { x: BASE.x, y: BASE.y, ang: 0, esticar: 0, de: null, para: null };
    var msg = null;
    var candidato = { nome: '', email: '' };
    var rafId = null;
    var ultimo = 0;
    var fundo = null;

    /* ---------- Utilidades ---------- */
    function lerp(a, b, t) { return a + (b - a) * t; }
    function clamp(v, min, max) { return Math.max(min, Math.min(max, v)); }
    function easeOut(t) { return 1 - Math.pow(1 - t, 3); }
    function fmtNota(n) { return n.toFixed(1).replace('.', ','); }
    function faseAtual() { return Math.min(jogo.concluidas + 1, CFG.fases); }

    /* ---------- Fundo (desenhado uma vez) ---------- */
    function criarFundo() {
        var c = document.createElement('canvas');
        c.width = W;
        c.height = H;
        var g = c.getContext('2d');

        var gr = g.createLinearGradient(0, 0, 0, 250);
        gr.addColorStop(0, '#030303');
        gr.addColorStop(1, '#16161b');
        g.fillStyle = gr;
        g.fillRect(0, 0, W, 250);

        // Torcida (pontinhos), com sorteio fixo para o desenho não mudar
        var seed = 7;
        function rnd() { seed = (seed * 16807) % 2147483647; return seed / 2147483647; }
        for (var i = 0; i < 900; i++) {
            var tom = Math.floor(60 + rnd() * 170);
            g.fillStyle = 'rgba(' + tom + ',' + tom + ',' + tom + ',' + (0.25 + rnd() * 0.4) + ')';
            g.fillRect(rnd() * W, 15 + rnd() * 200, 2 + rnd() * 2, 2 + rnd() * 2);
        }

        // Gramado
        gr = g.createLinearGradient(0, 240, 0, H);
        gr.addColorStop(0, '#1f5f2d');
        gr.addColorStop(1, '#0d3a1a');
        g.fillStyle = gr;
        g.fillRect(0, 240, W, H - 240);
        var faixa = (H - 240) / 8;
        for (var f = 0; f < 8; f += 2) {
            g.fillStyle = 'rgba(255,255,255,0.045)';
            g.fillRect(0, 240 + f * faixa, W, faixa);
        }

        // Linhas do campo
        g.strokeStyle = 'rgba(255,255,255,0.8)';
        g.lineWidth = 3;
        g.beginPath();
        g.moveTo(0, GOL.y + GOL.h + 4);
        g.lineTo(W, GOL.y + GOL.h + 4);
        g.stroke();
        g.beginPath();
        g.moveTo(GOL.x - 60, GOL.y + GOL.h + 4);
        g.lineTo(GOL.x - 140, 305);
        g.lineTo(GOL.x + GOL.w + 140, 305);
        g.lineTo(GOL.x + GOL.w + 60, GOL.y + GOL.h + 4);
        g.stroke();

        // Marca do pênalti
        g.fillStyle = '#ffffff';
        g.beginPath();
        g.ellipse(SPOT.x, SPOT.y + 16, 8, 3, 0, 0, Math.PI * 2);
        g.fill();

        return c;
    }

    /* ---------- Desenho ---------- */
    function poligono(cx, cy, r, n, ini) {
        ctx.beginPath();
        for (var i = 0; i < n; i++) {
            var a = ini + i * 2 * Math.PI / n;
            var px = cx + Math.cos(a) * r;
            var py = cy + Math.sin(a) * r;
            if (i === 0) { ctx.moveTo(px, py); } else { ctx.lineTo(px, py); }
        }
        ctx.closePath();
        ctx.fill();
    }

    function desenharBola(x, y, r, rot) {
        ctx.save();
        ctx.translate(x, y);
        ctx.rotate(rot);
        var g = ctx.createRadialGradient(-r * 0.3, -r * 0.3, r * 0.15, 0, 0, r);
        g.addColorStop(0, '#ffffff');
        g.addColorStop(1, '#cfcfcf');
        ctx.fillStyle = g;
        ctx.beginPath();
        ctx.arc(0, 0, r, 0, Math.PI * 2);
        ctx.fill();
        ctx.fillStyle = '#111111';
        poligono(0, 0, r * 0.42, 5, -Math.PI / 2);
        for (var i = 0; i < 5; i++) {
            var a = -Math.PI / 2 + i * 2 * Math.PI / 5;
            ctx.beginPath();
            ctx.arc(Math.cos(a) * r * 0.88, Math.sin(a) * r * 0.88, r * 0.2, 0, Math.PI * 2);
            ctx.fill();
        }
        ctx.strokeStyle = '#222222';
        ctx.lineWidth = 1;
        ctx.beginPath();
        ctx.arc(0, 0, r, 0, Math.PI * 2);
        ctx.stroke();
        ctx.restore();
    }

    function desenharRede() {
        ctx.save();
        ctx.beginPath();
        ctx.rect(GOL.x, GOL.y, GOL.w, GOL.h);
        ctx.clip();
        ctx.fillStyle = 'rgba(0,0,0,0.38)';
        ctx.fillRect(GOL.x, GOL.y, GOL.w, GOL.h);
        ctx.strokeStyle = 'rgba(255,255,255,0.22)';
        ctx.lineWidth = 1;
        var x, y;
        for (x = GOL.x; x <= GOL.x + GOL.w; x += 18) {
            ctx.beginPath();
            ctx.moveTo(x, GOL.y);
            ctx.lineTo(x, GOL.y + GOL.h);
            ctx.stroke();
        }
        for (y = GOL.y; y <= GOL.y + GOL.h; y += 18) {
            ctx.beginPath();
            ctx.moveTo(GOL.x, y);
            ctx.lineTo(GOL.x + GOL.w, y);
            ctx.stroke();
        }
        ctx.restore();
    }

    function desenharTraves() {
        ctx.save();
        ctx.strokeStyle = '#ffffff';
        ctx.lineWidth = 7;
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';
        ctx.beginPath();
        ctx.moveTo(GOL.x, GOL.y + GOL.h);
        ctx.lineTo(GOL.x, GOL.y);
        ctx.lineTo(GOL.x + GOL.w, GOL.y);
        ctx.lineTo(GOL.x + GOL.w, GOL.y + GOL.h);
        ctx.stroke();
        ctx.restore();
    }

    function desenharGoleiro() {
        var g = goleiro;
        var braco = 24 + g.esticar * 26;
        ctx.save();
        ctx.translate(g.x, g.y);
        ctx.rotate(g.ang);

        // pernas
        ctx.fillStyle = '#111111';
        ctx.fillRect(-12, 14, 10, 30);
        ctx.fillRect(2, 14, 10, 30);
        // tronco
        ctx.fillStyle = '#c9a227';
        ctx.fillRect(-15, -34, 30, 50);
        // cabeça
        ctx.fillStyle = '#d8b08c';
        ctx.beginPath();
        ctx.arc(0, -46, 10, 0, Math.PI * 2);
        ctx.fill();
        // braços e luvas
        var ex = braco * 0.75;
        var ey = -26 - braco * (0.15 + g.esticar * 0.85);
        ctx.strokeStyle = '#c9a227';
        ctx.lineWidth = 8;
        ctx.lineCap = 'round';
        ctx.beginPath();
        ctx.moveTo(-14, -26);
        ctx.lineTo(-14 - ex, ey);
        ctx.moveTo(14, -26);
        ctx.lineTo(14 + ex, ey);
        ctx.stroke();
        ctx.fillStyle = '#ffffff';
        ctx.beginPath();
        ctx.arc(-14 - ex, ey, 7, 0, Math.PI * 2);
        ctx.arc(14 + ex, ey, 7, 0, Math.PI * 2);
        ctx.fill();

        ctx.restore();
    }

    function desenharMira() {
        var t = jogo.tempoMira;
        var r = 18 + Math.sin(t * 8) * 2;
        ctx.save();
        ctx.strokeStyle = '#c9a227';
        ctx.fillStyle = '#c9a227';
        ctx.lineWidth = 3;
        ctx.beginPath();
        ctx.arc(ret.x, ret.y, r, 0, Math.PI * 2);
        ctx.stroke();
        ctx.beginPath();
        ctx.moveTo(ret.x - r - 8, ret.y);
        ctx.lineTo(ret.x - r + 8, ret.y);
        ctx.moveTo(ret.x + r - 8, ret.y);
        ctx.lineTo(ret.x + r + 8, ret.y);
        ctx.moveTo(ret.x, ret.y - r - 8);
        ctx.lineTo(ret.x, ret.y - r + 8);
        ctx.moveTo(ret.x, ret.y + r - 8);
        ctx.lineTo(ret.x, ret.y + r + 8);
        ctx.stroke();
        ctx.beginPath();
        ctx.arc(ret.x, ret.y, 3, 0, Math.PI * 2);
        ctx.fill();
        ctx.restore();
    }

    function desenharMensagem() {
        if (!msg) { return; }
        ctx.save();
        ctx.textAlign = 'center';
        ctx.lineJoin = 'round';
        ctx.font = 'bold 66px Oswald, Impact, sans-serif';
        ctx.lineWidth = 8;
        ctx.strokeStyle = '#000000';
        ctx.strokeText(msg.texto, W / 2, H / 2 + 10);
        ctx.fillStyle = msg.cor;
        ctx.fillText(msg.texto, W / 2, H / 2 + 10);
        if (msg.sub) {
            ctx.font = 'bold 24px Inter, Arial, sans-serif';
            ctx.lineWidth = 5;
            ctx.strokeText(msg.sub, W / 2, H / 2 + 52);
            ctx.fillStyle = '#ffffff';
            ctx.fillText(msg.sub, W / 2, H / 2 + 52);
        }
        ctx.restore();
    }

    function desenhar() {
        ctx.clearRect(0, 0, W, H);
        if (fundo) { ctx.drawImage(fundo, 0, 0); }
        desenharRede();
        desenharGoleiro();

        if (bola) {
            var p = Math.min(1, bola.t);
            var e = easeOut(p);
            var bx = lerp(bola.x0, bola.x1, e);
            var by = lerp(bola.y0, bola.y1, e) - Math.sin(p * Math.PI) * 18;
            desenharBola(bx, by, lerp(16, 8, e), p * 14);
        } else {
            desenharBola(SPOT.x, SPOT.y, 16, 0);
        }

        desenharTraves();

        if (jogo.estado === 'mirando') { desenharMira(); }
        if (jogo.estado === 'resultado') { desenharMensagem(); }
    }

    /* ---------- HUD ---------- */
    function montarTrilha() {
        if (!trilha) { return; }
        trilha.innerHTML = '';
        for (var i = 0; i < CFG.fases; i++) {
            var s = document.createElement('span');
            s.className = 'fase-bola';
            s.textContent = String(i + 1);
            trilha.appendChild(s);
        }
    }

    function atualizarHud() {
        hudNota.textContent = fmtNota(jogo.nota);
        hudErros.textContent = String(jogo.erros);
        hudFase.textContent = faseAtual() + '/' + CFG.fases;
        hudMateria.textContent = MATERIAS[faseAtual() - 1];
        if (hudNotaBox) {
            hudNotaBox.className = jogo.nota <= CFG.notaMinima ? 'hud-item perigo' : 'hud-item';
        }
        if (trilha && trilha.children) {
            for (var i = 0; i < trilha.children.length; i++) {
                var cls = 'fase-bola';
                if (i < jogo.concluidas) { cls += ' feita'; }
                else if (i === jogo.concluidas && jogo.concluidas < CFG.fases) { cls += ' atual'; }
                trilha.children[i].className = cls;
            }
        }
    }

    /* ---------- Lógica do jogo ---------- */
    function calcularMira() {
        var vel = 1 + (faseAtual() - 1) * 0.24;
        var t = jogo.tempoMira;
        ret.x = GOL.x + GOL.w / 2 + (GOL.w / 2 + 30) * Math.sin(t * 1.9 * vel);
        ret.y = GOL.y + GOL.h / 2 + (GOL.h / 2 + 25) * Math.sin(t * 2.7 * vel + 1.3);
    }

    function iniciarRodada() {
        jogo.estado = 'mirando';
        jogo.tempoMira = 0;
        bola = null;
        goleiro.x = BASE.x;
        goleiro.y = BASE.y;
        goleiro.ang = 0;
        goleiro.esticar = 0;
        goleiro.de = null;
        goleiro.para = null;
        msg = null;
        calcularMira();
        atualizarHud();
    }

    /** Decide o resultado do chute: gol, defesa, trave ou fora. */
    function resolver(alvo) {
        var fase = faseAtual();
        var dentro = alvo.x > GOL.x + 4 && alvo.x < GOL.x + GOL.w - 4 &&
                     alvo.y > GOL.y + 4 && alvo.y < GOL.y + GOL.h - 4;

        // O goleiro se joga para um ponto aleatório dentro do gol
        var dive = {
            x: GOL.x + 30 + Math.random() * (GOL.w - 60),
            y: GOL.y + 40 + Math.random() * (GOL.h - 70)
        };

        if (!dentro) {
            var m = 10;
            var quase = alvo.x > GOL.x - m && alvo.x < GOL.x + GOL.w + m &&
                        alvo.y > GOL.y - m && alvo.y < GOL.y + GOL.h + m;
            return { tipo: quase ? 'trave' : 'fora', gol: false, goleiro: dive };
        }

        var alcance = 50 + fase * 8;      // o goleiro alcança mais a cada fase
        var defendeu = Math.hypot(alvo.x - dive.x, alvo.y - dive.y) < alcance;
        return { tipo: defendeu ? 'defesa' : 'gol', gol: !defendeu, goleiro: dive };
    }

    function chutar() {
        if (jogo.estado !== 'mirando') { return; }
        var alvo = { x: ret.x, y: ret.y };
        var res = resolver(alvo);
        bola = { x0: SPOT.x, y0: SPOT.y, x1: alvo.x, y1: alvo.y, t: 0, dur: 0.55, res: res };
        goleiro.de = { x: BASE.x, y: BASE.y };
        goleiro.para = res.goleiro;
        jogo.estado = 'chutando';
    }

    function finalizarChute() {
        var res = bola.res;
        jogo.estado = 'resultado';
        jogo.espera = 1.5;

        if (res.gol) {
            jogo.concluidas += 1;
            var terminou = jogo.concluidas >= CFG.fases;
            msg = {
                texto: 'GOOOL!',
                cor: '#c9a227',
                sub: terminou ? 'Todas as fases concluídas!' : 'Você passou para a Fase ' + (jogo.concluidas + 1)
            };
        } else {
            jogo.erros += 1;
            jogo.nota = Math.max(0, CFG.notaInicial - CFG.penalidade * jogo.erros);
            var textos = { defesa: 'DEFENDEU!', trave: 'NA TRAVE!', fora: 'PRA FORA!' };
            msg = {
                texto: textos[res.tipo] || 'ERROU!',
                cor: '#f87171',
                sub: '-' + CFG.penalidade + ' pontos na nota'
            };
        }
        atualizarHud();
    }

    function proximaRodada() {
        if (jogo.concluidas >= CFG.fases || jogo.nota <= 0) {
            terminar();
        } else {
            iniciarRodada();
        }
    }

    function terminar() {
        if (rafId !== null) { cancelAnimationFrame(rafId); rafId = null; }
        jogo.estado = 'fim';
        desenhar();

        var aprovado = jogo.concluidas >= CFG.fases && jogo.nota >= CFG.notaMinima;
        var eliminado = jogo.nota <= 0;

        fimTitulo.textContent = aprovado ? 'APROVADO!' : (eliminado ? 'ELIMINADO' : 'REPROVADO');
        fimDetalhe.textContent = 'Nota final: ' + fmtNota(jogo.nota) +
            ' · Fases concluídas: ' + jogo.concluidas + '/' + CFG.fases +
            ' · Chutes errados: ' + jogo.erros;
        painelFim.className = 'painel resultado-fim ' + (aprovado ? 'aprovado' : 'reprovado');

        fNome.value = candidato.nome;
        fEmail.value = candidato.email;
        fFases.value = String(jogo.concluidas);
        fErros.value = String(jogo.erros);

        painelFim.hidden = false;
        if (painelFim.scrollIntoView) { painelFim.scrollIntoView({ behavior: 'smooth', block: 'center' }); }
    }

    /* ---------- Laço de animação ---------- */
    function atualizar(dt) {
        if (jogo.estado === 'mirando') {
            jogo.tempoMira += dt;
            calcularMira();
        } else if (jogo.estado === 'chutando') {
            bola.t += dt / bola.dur;
            var q = easeOut(clamp(bola.t * 1.15, 0, 1));
            goleiro.x = lerp(goleiro.de.x, goleiro.para.x, q);
            goleiro.y = lerp(goleiro.de.y, goleiro.para.y, q);
            goleiro.ang = clamp((goleiro.para.x - BASE.x) / (GOL.w / 2), -1, 1) * 1.0 * q;
            goleiro.esticar = q;
            if (bola.t >= 1) { finalizarChute(); }
        } else if (jogo.estado === 'resultado') {
            jogo.espera -= dt;
            if (jogo.espera <= 0) { proximaRodada(); }
        }
    }

    function frame(ts) {
        var dt = Math.min(0.05, ((ts - ultimo) / 1000) || 0);
        ultimo = ts;
        atualizar(dt);
        desenhar();
        if (jogo.estado !== 'fim') {
            rafId = requestAnimationFrame(frame);
        }
    }

    function iniciarLaco() {
        if (rafId !== null) { cancelAnimationFrame(rafId); }
        ultimo = 0;
        rafId = requestAnimationFrame(function (ts) { ultimo = ts; frame(ts); });
    }

    function novaPartida() {
        jogo.concluidas = 0;
        jogo.erros = 0;
        jogo.nota = CFG.notaInicial;
        painelFim.hidden = true;
        montarTrilha();
        iniciarRodada();
        iniciarLaco();
    }

    /* ---------- Eventos ---------- */
    formIns.addEventListener('submit', function (e) {
        e.preventDefault();
        var nome = inNome.value.trim();
        var email = inEmail.value.trim();

        if (nome.length < 3) {
            erroIns.textContent = 'Informe seu nome completo.';
            erroIns.hidden = false;
            return;
        }
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            erroIns.textContent = 'Informe um e-mail válido.';
            erroIns.hidden = false;
            return;
        }

        erroIns.hidden = true;
        candidato.nome = nome;
        candidato.email = email;
        formIns.hidden = true;
        areaJogo.hidden = false;
        if (!fundo) { fundo = criarFundo(); }
        novaPartida();
        if (areaJogo.scrollIntoView) { areaJogo.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
    });

    cv.addEventListener('pointerdown', function (e) {
        if (e.preventDefault) { e.preventDefault(); }
        chutar();
    });

    document.addEventListener('keydown', function (e) {
        var alvo = e.target && e.target.tagName ? e.target.tagName : '';
        if (/^(INPUT|TEXTAREA|SELECT|BUTTON)$/.test(alvo)) { return; }
        if (e.code === 'Space' || e.key === ' ') {
            if (jogo.estado === 'mirando') {
                if (e.preventDefault) { e.preventDefault(); }
                chutar();
            }
        }
    });

    if (btnDeNovo) {
        btnDeNovo.addEventListener('click', novaPartida);
    }
})();
