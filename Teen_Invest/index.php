<?php
require __DIR__ . '/paginas/View/base.php';
require_once __DIR__ . '/bd/conexao.php';
require __DIR__ . '/bd/simulador.php';
require __DIR__ . '/bd/conteudo.php';
require __DIR__ . '/bd/cursos.php';

// Taxas atuais para a calculadora (mesmas premissas do simulador)
$selic = simTaxaSelic();
$taxas = simTaxas('conservador', $selic['selic']);

// Números reais do site
$numeros = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) total, SUM(preco_valor = 0) gratis, SUM(certificado_cursos = 'sim') certificado FROM tb_cursos"));
$destaques = mysqli_fetch_all(mysqli_query($con, "SELECT * FROM tb_cursos WHERE preco_valor = 0 AND certificado_cursos = 'sim' ORDER BY carga_horas IS NULL, carga_horas DESC LIMIT 3"), MYSQLI_ASSOC);

$equipe = equipe();
$faq = perguntasFrequentes()['Primeiros passos'];

$recursos = [
    ['bi-graph-up-arrow', 'Simulador', 'Descubra seu perfil de investidor e veja, num gráfico, quanto seu dinheiro pode crescer.', 'paginas/simulador/simulador.php'],
    ['bi-mortarboard', 'Cursos', 'Cursos online selecionados, a maioria grátis e com certificado.', 'paginas/Cursos.php'],
    ['bi-book', 'Informações', 'Tesouro Direto, CDB, ações, fundos… cada investimento explicado sem complicação.', 'paginas/informações.php'],
    ['bi-newspaper', 'Notícias', 'As notícias do mercado financeiro do dia, para você ficar por dentro.', 'paginas/noticias.php'],
];

$titulo = 'Aprenda a investir seu dinheiro';
?>
<!doctype html>
<html lang="pt-BR" data-bs-theme="light">

<head>
  <?php include __DIR__ . '/paginas/View/head.php'; ?>
  <meta name="description" content="Teen Invest: educação financeira para adolescentes, com cursos, cotações, notícias e um simulador de investimentos.">
</head>

<body>
  <?php include __DIR__ . '/paginas/View/app_header.php'; ?>

  <main>
    <!-- Hero + calculadora -->
    <section class="home-hero" data-bs-theme="dark">
      <div class="container">
        <div class="row g-12 align-items-center">
          <div class="lg:col-6">
            <p class="home-selo"><i class="bi bi-mortarboard" aria-hidden="true"></i> Educação financeira para adolescentes</p>
            <h1 class="home-titulo">Aprenda a fazer seu dinheiro <span>trabalhar por você</span></h1>
            <p class="fs-lg home-sub">
              Cursos, explicações simples sobre cada investimento e um simulador para você ver,
              com seus próprios números, o poder dos juros compostos. Tudo grátis.
            </p>
            <div class="d-flex flex-wrap gap-3">
              <?php if ($logado): ?>
                <a href="paginas/menu.php" class="btn btn-lg btn-claro">Ir para minha área <i class="bi bi-arrow-right"></i></a>
              <?php else: ?>
                <a href="paginas/CriarConta.php" class="btn btn-lg btn-claro">Criar conta grátis</a>
                <a href="paginas/Login.php" class="btn btn-lg btn-contorno-claro">Já tenho conta</a>
              <?php endif; ?>
            </div>
          </div>

          <div class="lg:col-6">
            <div class="card home-calc shadow-lg" data-bs-theme="light" id="calculadora">
              <div class="card-body">
                <h2 class="fs-xl fw-semibold mb-0">Quanto seu dinheiro pode virar?</h2>
                <div class="row g-5">
                  <div class="sm:col-5">
                    <label class="form-label small" for="calcAporte">Guardando por mês</label>
                    <div class="input-group">
                      <span class="input-group-text">R$</span>
                      <input type="number" class="form-control" id="calcAporte" min="1" max="100000" step="10" value="100" inputmode="numeric">
                    </div>
                  </div>
                  <div class="sm:col-7">
                    <label class="form-label small d-flex justify-content-between" for="calcAnos">
                      <span>Durante</span><output id="calcAnosTxt" class="fw-semibold fg-primary">10 anos</output>
                    </label>
                    <input type="range" class="form-range" id="calcAnos" min="1" max="30" value="10">
                  </div>
                </div>

                <ul class="home-barras list-unstyled mb-0" aria-live="polite">
                  <li>
                    <div class="d-flex justify-content-between gap-3"><span>Tesouro Selic / CDB</span><strong id="calcRf">—</strong></div>
                    <div class="home-barra"><span class="home-barra-rf" id="barRf"></span></div>
                  </li>
                  <li>
                    <div class="d-flex justify-content-between gap-3"><span>Poupança</span><strong id="calcPoup">—</strong></div>
                    <div class="home-barra"><span class="home-barra-poup" id="barPoup"></span></div>
                  </li>
                  <li>
                    <div class="d-flex justify-content-between gap-3"><span>Guardado em casa</span><strong id="calcCasa">—</strong></div>
                    <div class="home-barra"><span class="home-barra-casa" id="barCasa"></span></div>
                  </li>
                </ul>

                <p class="home-calc-destaque mb-0" id="calcDif"></p>

                <a href="paginas/simulador/perguntas.php?aporte=100&amp;anos=10" class="btn btn-solid theme-primary w-100" id="calcLink">
                  Fazer a simulação completa <i class="bi bi-arrow-right"></i>
                </a>
                <p class="small fg-3 mb-0">
                  Selic de <?= pct($selic['selic']) ?> ao ano<?= $selic['fonte'] === 'HG Finance' ? ' (taxa atual)' : ' (estimativa)' ?>,
                  CDI <?= pct($taxas['cdi']) ?> e poupança <?= pct($taxas['poupanca']) ?>. Antes de impostos.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Números -->
    <section class="home-numeros border-bottom">
      <div class="container">
        <dl class="row g-7 text-center mb-0">
          <div class="col-6 md:col-3">
            <dt class="home-num"><?= (int) $numeros['total'] ?></dt>
            <dd class="fg-2 mb-0">cursos selecionados</dd>
          </div>
          <div class="col-6 md:col-3">
            <dt class="home-num"><?= (int) $numeros['gratis'] ?></dt>
            <dd class="fg-2 mb-0">cursos grátis</dd>
          </div>
          <div class="col-6 md:col-3">
            <dt class="home-num"><?= pct($selic['selic']) ?></dt>
            <dd class="fg-2 mb-0">Selic hoje</dd>
          </div>
          <div class="col-6 md:col-3">
            <dt class="home-num">R$ 0</dt>
            <dd class="fg-2 mb-0">para usar o site</dd>
          </div>
        </dl>
      </div>
    </section>

    <!-- Recursos -->
    <section class="home-secao" id="recursos">
      <div class="container">
        <div class="home-secao-titulo">
          <h2>Tudo o que você precisa para começar</h2>
          <p>Do primeiro real guardado até entender a Bolsa.</p>
        </div>
        <div class="row row-cols-1 sm:row-cols-2 lg:row-cols-4 g-7">
          <?php foreach ($recursos as [$icone, $nome, $texto, $link]): ?>
            <div class="col">
              <a href="<?= $link ?>" class="card h-100 shadow-sm home-recurso">
                <div class="card-body">
                  <span class="home-recurso-icone"><i class="bi <?= $icone ?>" aria-hidden="true"></i></span>
                  <h3 class="fs-lg fw-semibold mb-0"><?= $nome ?></h3>
                  <p class="fg-2 mb-0"><?= $texto ?></p>
                  <span class="mt-auto fw-semibold small">Abrir <i class="bi bi-arrow-right"></i></span>
                </div>
              </a>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- Como funciona -->
    <section class="home-secao home-secao-alt" id="como-funciona">
      <div class="container">
        <div class="home-secao-titulo">
          <h2>Como funciona</h2>
          <p>Três passos para sair do zero.</p>
        </div>
        <ol class="row g-7 list-unstyled mb-0 home-passos">
          <li class="md:col-4">
            <span class="home-passo-num">1</span>
            <h3 class="fs-lg fw-semibold">Crie sua conta</h3>
            <p class="fg-2 mb-0">É grátis e leva menos de um minuto. Só precisa de nome, e-mail e senha.</p>
          </li>
          <li class="md:col-4">
            <span class="home-passo-num">2</span>
            <h3 class="fs-lg fw-semibold">Aprenda no seu ritmo</h3>
            <p class="fg-2 mb-0">Leia sobre cada investimento, faça cursos e marque os que já concluiu.</p>
          </li>
          <li class="md:col-4">
            <span class="home-passo-num">3</span>
            <h3 class="fs-lg fw-semibold">Simule e planeje</h3>
            <p class="fg-2 mb-0">Descubra seu perfil, compare com a poupança e guarde suas simulações.</p>
          </li>
        </ol>
      </div>
    </section>

    <!-- Cursos em destaque -->
    <?php if ($destaques): ?>
      <section class="home-secao" id="cursos">
        <div class="container">
          <div class="home-secao-titulo d-flex flex-wrap justify-content-between align-items-end gap-3">
            <div>
              <h2>Cursos grátis com certificado</h2>
              <p>Para colocar no currículo enquanto aprende.</p>
            </div>
            <a href="paginas/Cursos.php" class="btn btn-outline theme-primary">Ver todos os cursos <i class="bi bi-arrow-right"></i></a>
          </div>
          <div class="row row-cols-1 md:row-cols-3 g-7">
            <?php foreach ($destaques as $c): ?>
              <div class="col">
                <a href="paginas/Cursos.php#curso-<?= (int) $c['id_curos'] ?>" class="card h-100 shadow-sm home-curso">
                  <div class="home-curso-capa"><img src="Img/cursos/<?= e($c['img_cursos']) ?>" alt="" loading="lazy"></div>
                  <div class="card-body">
                    <p class="small fw-semibold fg-primary text-uppercase mb-0"><?= e($c['instituicao_cursos']) ?></p>
                    <h3 class="fs-md fw-semibold mb-0"><?= e($c['nome_cursos']) ?></h3>
                    <p class="small fg-2 mb-0 mt-auto">
                      <i class="bi bi-clock" aria-hidden="true"></i> <?= cursoCarga($c) ?>
                      · <i class="bi bi-patch-check-fill fg-success" aria-hidden="true"></i> Certificado
                    </p>
                  </div>
                </a>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </section>
    <?php endif; ?>

    <!-- Sobre + equipe -->
    <section class="home-secao home-secao-alt" id="sobre">
      <div class="container">
        <div class="row g-12 align-items-center">
          <div class="lg:col-5">
            <h2 class="fs-3xl fw-semibold">Feito por estudantes, para estudantes</h2>
            <p class="fg-2">
              O Teen Invest nasceu como Trabalho de Conclusão de Curso de três alunos de Desenvolvimento de Sistemas
              da Etec Philadelpho Gouvêa Netto, em São José do Rio Preto. A ideia: ensinar educação financeira
              de um jeito que faça sentido para quem está começando.
            </p>
            <a href="paginas/sobre_nos.php" class="btn btn-outline theme-primary">Conheça a equipe</a>
          </div>
          <div class="lg:col-7">
            <div class="row g-5">
              <?php foreach ($equipe as $m): ?>
                <div class="col-4">
                  <figure class="home-membro mb-0">
                    <img src="Img/Criadores/<?= e($m['foto']) ?>" alt="Foto de <?= e($m['nome']) ?>" loading="lazy">
                    <figcaption>
                      <strong><?= e($m['nome']) ?></strong>
                      <span><?= e($m['cidade']) ?></span>
                    </figcaption>
                  </figure>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Perguntas frequentes -->
    <section class="home-secao" id="duvidas">
      <div class="container">
        <div class="row g-12">
          <div class="lg:col-4">
            <h2 class="fs-3xl fw-semibold">Dúvidas comuns</h2>
            <p class="fg-2">Não achou a sua? Veja todas as perguntas ou fale com a gente.</p>
            <div class="d-flex flex-wrap gap-3">
              <a href="paginas/suporte/perguntas.php" class="btn btn-outline theme-primary">Todas as perguntas</a>
              <a href="paginas/suporte.php" class="btn btn-subtle theme-secondary">Suporte</a>
            </div>
          </div>
          <div class="lg:col-8">
            <div class="accordion accordion-gap">
              <?php foreach ($faq as $i => [$pergunta, $resposta]): ?>
                <details class="accordion-item" name="faq-home" <?= $i === 0 ? 'open' : '' ?>>
                  <summary class="accordion-header">
                    <?= e($pergunta) ?>
                    <svg class="accordion-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m2 5 6 6 6-6" /></svg>
                  </summary>
                  <div class="accordion-body"><?= e($resposta) ?></div>
                </details>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Chamada final -->
    <?php if (!$logado): ?>
      <section class="home-cta" data-bs-theme="dark">
        <div class="container text-center">
          <h2 class="fs-3xl fw-semibold">Quanto antes você começa, mais os juros trabalham por você</h2>
          <p class="fs-lg mb-7">Crie sua conta grátis e faça sua primeira simulação hoje.</p>
          <a href="paginas/CriarConta.php" class="btn btn-lg btn-claro">Criar conta grátis</a>
        </div>
      </section>
    <?php endif; ?>
  </main>

  <?php include __DIR__ . '/paginas/View/template.php'; ?>

  <script type="application/json" id="calcTaxas"><?= json_encode(['rf' => $taxas['cdi'], 'poupanca' => $taxas['poupanca']]) ?></script>
  <script>
    // Calculadora da página inicial: juros compostos mês a mês (mesma conta do simulador)
    (() => {
      const taxas = JSON.parse(document.getElementById('calcTaxas').textContent);
      const brl = new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL', maximumFractionDigits: 0 });
      const $ = (id) => document.getElementById(id);
      const aporte = $('calcAporte'), anos = $('calcAnos');

      const acumular = (mensal, meses, taxaAno) => {
        const i = Math.pow(1 + taxaAno / 100, 1 / 12) - 1;
        let saldo = 0;
        for (let m = 0; m < meses; m++) saldo = saldo * (1 + i) + mensal;
        return saldo;
      };

      function atualizar() {
        const valor = Math.min(100000, Math.max(0, parseFloat(aporte.value) || 0));
        const n = parseInt(anos.value, 10);
        const meses = n * 12;
        const rf = acumular(valor, meses, taxas.rf);
        const poup = acumular(valor, meses, taxas.poupanca);
        const casa = valor * meses;

        $('calcAnosTxt').textContent = n + (n === 1 ? ' ano' : ' anos');
        $('calcRf').textContent = brl.format(rf);
        $('calcPoup').textContent = brl.format(poup);
        $('calcCasa').textContent = brl.format(casa);
        const max = Math.max(rf, 1);
        $('barRf').style.width = (rf / max * 100) + '%';
        $('barPoup').style.width = (poup / max * 100) + '%';
        $('barCasa').style.width = (casa / max * 100) + '%';
        $('calcDif').textContent = valor > 0
          ? `São ${brl.format(rf - casa)} só de juros — ${brl.format(rf - poup)} a mais que na poupança.`
          : '';
        $('calcLink').href = `paginas/simulador/perguntas.php?aporte=${valor}&anos=${n}`;
      }

      aporte.addEventListener('input', atualizar);
      anos.addEventListener('input', atualizar);
      atualizar();
    })();
  </script>
</body>

</html>
