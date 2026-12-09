// Gráfico de evolução do simulador (SVG desenhado na largura do contêiner).
// Dados vêm de <script type="application/json" id="dadosGrafico">.
(() => {
  const raiz = document.getElementById('grafico');
  const fonte = document.getElementById('dadosGrafico');
  if (!raiz || !fonte) return;

  const dados = JSON.parse(fonte.textContent);
  const S = dados.series;
  const meses = S.esperado.length - 1;
  const anos = meses / 12;

  const SVGNS = 'http://www.w3.org/2000/svg';
  const brl = new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' });
  const brlCurto = new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL', notation: 'compact', maximumFractionDigits: 1 });

  // Linhas (ordem = ordem da legenda e do tooltip)
  const linhas = [
    { chave: 'esperado', nome: 'Carteira (cenário esperado)', curto: 'Carteira', cls: 'sim-l-esperado' },
    { chave: 'poupanca', nome: 'Poupança', curto: 'Poupança', cls: 'sim-l-poupanca' },
    { chave: 'investido', nome: 'Dinheiro guardado (sem render)', curto: 'Guardado', cls: 'sim-l-investido' },
  ];

  function el(nome, attrs = {}, pai) {
    const n = document.createElementNS(SVGNS, nome);
    for (const [k, v] of Object.entries(attrs)) n.setAttribute(k, v);
    if (pai) pai.appendChild(n);
    return n;
  }

  // Números "redondos" para o eixo
  function passoBonito(bruto) {
    const pot = Math.pow(10, Math.floor(Math.log10(bruto)));
    const f = bruto / pot;
    return (f <= 1 ? 1 : f <= 2 ? 2 : f <= 2.5 ? 2.5 : f <= 5 ? 5 : 10) * pot;
  }

  function rotuloMes(m) {
    const a = Math.floor(m / 12), r = m % 12;
    if (m === 0) return 'Início';
    if (r === 0) return a === 1 ? '1 ano' : a + ' anos';
    return (a ? a + (a === 1 ? ' ano e ' : ' anos e ') : '') + r + (r === 1 ? ' mês' : ' meses');
  }

  let estado = null; // geometria atual, usada pelo hover

  function desenhar() {
    raiz.replaceChildren();
    const largura = raiz.clientWidth;
    const estreito = largura < 560;
    const altura = estreito ? 260 : 320;
    const m = { t: 12, r: estreito ? 12 : 92, b: 34, l: 60 };
    const w = largura - m.l - m.r, h = altura - m.t - m.b;

    const maxY = Math.max(...S.otimista, ...S.poupanca, ...S.investido);
    const passoY = passoBonito(maxY / 4);
    const topoY = Math.ceil(maxY / passoY) * passoY;
    const x = (i) => m.l + (i / meses) * w;
    const y = (v) => m.t + h - (v / topoY) * h;

    const svg = el('svg', { width: largura, height: altura, class: 'sim-svg', 'aria-hidden': 'true' }, raiz);

    // Grade e eixo Y
    const gEixo = el('g', { class: 'sim-eixo' }, svg);
    for (let v = 0; v <= topoY + 1e-6; v += passoY) {
      el('line', { x1: m.l, x2: m.l + w, y1: y(v), y2: y(v), class: v === 0 ? 'sim-base' : 'sim-grade' }, gEixo);
      const t = el('text', { x: m.l - 8, y: y(v), 'text-anchor': 'end', 'dominant-baseline': 'middle' }, gEixo);
      t.textContent = v === 0 ? 'R$ 0' : brlCurto.format(v);
    }

    // Eixo X em anos
    const maxMarcas = estreito ? 5 : 9;
    const passoAnos = anos <= maxMarcas ? 1 : passoBonito(anos / maxMarcas);
    for (let a = 0; a <= anos + 1e-6; a += passoAnos) {
      const t = el('text', { x: x(a * 12), y: m.t + h + 20, 'text-anchor': a === 0 ? 'start' : 'middle' }, gEixo);
      t.textContent = a === 0 ? 'hoje' : a + (a === 1 ? ' ano' : ' anos');
    }

    // Faixa entre o cenário pessimista e o otimista
    const pontos = (chave) => S[chave].map((v, i) => `${x(i).toFixed(1)},${y(v).toFixed(1)}`);
    el('polygon', { points: [...pontos('otimista'), ...pontos('pessimista').reverse()].join(' '), class: 'sim-faixa' }, svg);

    // Linhas (a principal por último, para ficar por cima)
    for (const l of [...linhas].reverse()) {
      el('polyline', { points: pontos(l.chave).join(' '), class: 'sim-linha ' + l.cls }, svg);
    }

    // Rótulos no fim das linhas (afastados para não encostarem)
    if (!estreito) {
      const rot = linhas.map((l) => ({ ...l, yy: y(S[l.chave][meses]) })).sort((a, b) => a.yy - b.yy);
      // De baixo para cima: nenhum rótulo passa da linha de base e todos ficam a 16px um do outro
      const base = m.t + h;
      rot[rot.length - 1].yy = Math.min(rot[rot.length - 1].yy, base - 6);
      for (let i = rot.length - 2; i >= 0; i--) rot[i].yy = Math.min(rot[i].yy, rot[i + 1].yy - 16);
      const gRot = el('g', { class: 'sim-rotulos' }, svg);
      for (const r of rot) {
        const t = el('text', { x: m.l + w + 8, y: r.yy, 'dominant-baseline': 'middle' }, gRot);
        t.textContent = r.curto;
      }
    }

    // Camada de hover: linha de mira + marcadores
    const mira = el('g', { class: 'sim-mira', visibility: 'hidden' }, svg);
    const miraLinha = el('line', { y1: m.t, y2: m.t + h }, mira);
    const marcadores = linhas.map((l) => el('circle', { r: 4.5, class: 'sim-ponto ' + l.cls }, mira));

    estado = { x, y, m, w, mira, miraLinha, marcadores };
    if (atual !== null) mostrar(atual);
  }

  // Tooltip (HTML, fora do SVG)
  const dica = document.createElement('div');
  dica.className = 'sim-dica';
  dica.hidden = true;
  raiz.parentElement.appendChild(dica);

  let atual = null;

  function mostrar(i) {
    atual = i;
    const { x, y, mira, miraLinha, marcadores } = estado;
    const px = x(i);
    miraLinha.setAttribute('x1', px);
    miraLinha.setAttribute('x2', px);
    linhas.forEach((l, k) => {
      marcadores[k].setAttribute('cx', px);
      marcadores[k].setAttribute('cy', y(S[l.chave][i]));
    });
    mira.setAttribute('visibility', 'visible');

    dica.replaceChildren();
    const titulo = document.createElement('div');
    titulo.className = 'sim-dica-titulo';
    titulo.textContent = rotuloMes(i);
    dica.appendChild(titulo);
    const linhasDica = [...linhas.slice(0, 1), { chave: 'faixa', nome: 'Entre o pessimista e o otimista', cls: 'sim-l-faixa' }, ...linhas.slice(1)];
    for (const l of linhasDica) {
      const linha = document.createElement('div');
      linha.className = 'sim-dica-linha';
      const amostra = document.createElement('span');
      amostra.className = 'sim-amostra ' + l.cls;
      const valor = document.createElement('strong');
      valor.textContent = l.chave === 'faixa'
        ? brlCurto.format(S.pessimista[i]) + ' – ' + brlCurto.format(S.otimista[i])
        : brl.format(S[l.chave][i]);
      const nome = document.createElement('span');
      nome.textContent = l.nome;
      linha.append(amostra, valor, nome);
      dica.appendChild(linha);
    }
    dica.hidden = false;

    // Posiciona ao lado da mira, sem sair do cartão
    const larguraDica = dica.offsetWidth;
    const esquerda = px + 14 + larguraDica > raiz.clientWidth ? px - 14 - larguraDica : px + 14;
    dica.style.left = Math.max(0, esquerda) + 'px';
    dica.style.top = estado.m.t + 'px';
  }

  function esconder() {
    atual = null;
    dica.hidden = true;
    if (estado) estado.mira.setAttribute('visibility', 'hidden');
  }

  raiz.addEventListener('pointermove', (ev) => {
    const r = raiz.getBoundingClientRect();
    const { m, w } = estado;
    const frac = Math.min(1, Math.max(0, (ev.clientX - r.left - m.l) / w));
    mostrar(Math.round(frac * meses));
  });
  raiz.addEventListener('pointerleave', esconder);
  raiz.addEventListener('blur', esconder);
  raiz.addEventListener('keydown', (ev) => {
    const passo = ev.shiftKey ? 12 : 1;
    let i = atual ?? meses;
    if (ev.key === 'ArrowRight') i = Math.min(meses, i + passo);
    else if (ev.key === 'ArrowLeft') i = Math.max(0, i - passo);
    else if (ev.key === 'Home') i = 0;
    else if (ev.key === 'End') i = meses;
    else if (ev.key === 'Escape') return esconder();
    else return;
    ev.preventDefault();
    mostrar(i);
  });
  raiz.addEventListener('focus', () => mostrar(atual ?? meses));

  new ResizeObserver(desenhar).observe(raiz);
})();
