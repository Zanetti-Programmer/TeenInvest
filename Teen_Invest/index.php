<?php
require __DIR__ . '/paginas/View/base.php';
?>
<!DOCTYPE html>
<html lang="pt-BR" data-bs-theme="light">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Teen Invest | Aprenda a investir seu dinheiro</title>
  <meta name="description" content="Teen Invest: educação financeira para adolescentes, com cursos, notícias, cotações e um simulador de investimentos.">
  <link rel="icon" href="Img/icones/favicon_io/favicon.ico">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700&family=Poppins:wght@400;500;600;700&family=Raleway:wght@400;600;700&display=swap" rel="stylesheet">

  <link href="vendor/aos/aos.css" rel="stylesheet">
  <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="vendor/remixicon/remixicon.css" rel="stylesheet">

  <!-- Tema da página inicial (BootstrapMade "Bethany") -->
  <link href="css/style.css" rel="stylesheet">
  <link href="css/app.css" rel="stylesheet">
</head>

<body>



  <!-- ======= Header ======= -->
  <header id="header" class="fixed-top d-flex align-items-center">
    <div class="container">
      <div class="header-container d-flex align-items-center justify-content-between">
        <div class="logo">
          <h1 class="fg-white"><a href="index.php"><span>Teen Invest</span></a></h1>
          <!-- Uncomment below if you prefer to use an image logo -->
           <!--<a href="index.php"><img src="" alt="" class="img-fluid"></a>-->
        </div>

        <nav id="navbar" class="tema-nav">
          <ul>
            <li><a class="nav-link scrollto active" href="#hero">Início</a></li>
            <li><a class="nav-link scrollto" href="#about">Sobre</a></li>
            <li><a class="nav-link scrollto" href="#services">Serviços</a></li>
            <li><a class="nav-link scrollto" href="#team">Desenvolvedores</a></li>
            <?php if ($logado): ?>
              <li><a class="getstarted" href="paginas/menu.php">Minha área</a></li>
            <?php else: ?>
              <li><a class="nav-link" href="paginas/Login.php">Entrar</a></li>
              <li><a class="getstarted" href="paginas/CriarConta.php">Cadastre-se</a></li>
            <?php endif; ?>
          </ul>
          <i class="bi bi-list mobile-nav-toggle" role="button" tabindex="0" aria-label="Abrir menu"></i>
        </nav><!-- .navbar -->

      </div><!-- End Header Container -->
    </div>
  </header><!-- End Header -->

  <!-- ======= Hero Section ======= -->
  <section id="hero" class="d-flex align-items-center">
    <div class="container text-center position-relative" data-aos="fade-in" data-aos-delay="200">
      <h1>Teen Invest</h1>
      <h2>Aprenda a investir seu dinheiro</h2>
      <a href="paginas/<?= $logado ? 'menu.php' : 'CriarConta.php' ?>" class="btn-get-started">Começar</a>
    </div>
  </section><!-- End Hero -->

  <main id="main">

    <!-- ======= About Section ======= -->
    <section id="about" class="about">
      <div class="container">

        <div class="row content">
          <div class="lg:col-6" data-aos="fade-right" data-aos-delay="100">
            <h2>Teen Invest</h2>
            <h3>Um lugar que te ajuda a se interessar e a entender sobre investimentos e o que pode fazer com seu dinheiro.</h3>
          </div>
          <div class="lg:col-6 pt-7 lg:pt-0" data-aos="fade-left" data-aos-delay="200">
            <p>
            Estimular e ensinar as pessoas a fazerem investimentos para 
            rentabilizar seu dinheiro e conseguir gerar lucro, ou seja, 
            ensinar a importância da educação financeira para os adolescentes 
            e todos que quiserem ter esse tipo de conhecimento.
            </p>
            <ul>
              <li><i class="ri-check-double-line"></i> Ensinar a importância da educação financeira, de forma que saibam o que fazer com o seu dinheiro.</li>
              <li><i class="ri-check-double-line"></i> Proporcionar ótimas alternativas para o crescimento financeiro.</li>
            </ul>
            <p class="fst-italic">
            Motivar as pessoas a terem interesse na área de investimento e rentabilização do dinheiro, 
            de forma que saibam realmente os trâmites da educação financeira.
            </p>
          </div>
        </div>

      </div>
    </section><!-- End About Section -->

    <!-- ======= Services Section ======= -->
    <section id="services" class="services section-bg">
      <div class="container">

        <div class="row">
          <div class="lg:col-4">
            <div class="section-title" data-aos="fade-right">
              <h2>Serviços</h2>
              <p>Alguns dos serviços que você pode encontrar no nosso site.</p>
            </div>
          </div>
          <div class="lg:col-8">
            <div class="row">
              <div class="md:col-6 d-flex align-items-stretch">
                <div class="icon-box" data-aos="zoom-in" data-aos-delay="100">
                  <div class="icon"><i class="bi bi-bar-chart-line"></i></div>
                  <h4><a href="./paginas/simulador/simulador.php">Simulador</a></h4>
                  <p>Descubra seu perfil de investidor e simule quanto seu dinheiro pode render.</p>
                </div>
              </div>

              <div class="md:col-6 d-flex align-items-stretch mt-7 lg:mt-0">
                <div class="icon-box" data-aos="zoom-in" data-aos-delay="200">
                  <div class="icon"><i class="bx bxs-book"></i></div>
                  <h4><a href="./paginas/Cursos.php">Cursos</a></h4>
                  <p>Alguns cursos que podem te ajudar a entender o que fazer com seu dinheiro.</p>
                </div>
              </div>

              <div class="md:col-6 d-flex align-items-stretch mt-7">
                <div class="icon-box" data-aos="zoom-in" data-aos-delay="300">
                  <div class="icon"><i class="bx bx-info-circle"></i></div>
                  <h4><a href="./paginas/informações.php">Informações</a></h4>
                  <p>Aqui você vai encontrar tudo o que você quer saber para ter uma educação financeira melhor.</p>
                </div>
              </div>

              <div class="md:col-6 d-flex align-items-stretch mt-7">
                <div class="icon-box" data-aos="zoom-in" data-aos-delay="400">
                  <div class="icon"><i class="bx bx-world"></i></div>
                  <h4><a href="./paginas/noticias.php">Notícias</a></h4>
                  <p>Aqui você vai encontrar as principais notícias do dia para você ficar sempre ligado.</p>
                </div>
              </div>

            </div>
          </div>
        </div>

      </div>
    </section><!-- End Services Section -->

    

    <!-- ======= Team Section ======= -->
    <section id="team" class="team">
      <div class="container">

        <div class="row">
          <div class="lg:col-4">
            <div class="section-title" data-aos="fade-right">
              <h2>Desenvolvedores</h2>
              <p>Equipe que projetou, criou e editou o site.</p>
            </div>
          </div>
          <div class="lg:col-8">
            <div class="row">

              <div class="lg:col-6">
                <div class="member" data-aos="zoom-in" data-aos-delay="100">
                  <div class="pic"><img src="Img/Criadores/mendes.jpg" class="img-fluid" alt=""></div>
                  <div class="member-info">
                    <h4>Lucas Mendes Campagna</h4>
                    <span>Aluno do 3º  de Desenvolvimento de Sistemas.</span>
                    
                    <div class="social">
                      <a href="https://twitter.com/lucascampagna"><i class="ri-twitter-fill"></i></a>
                      <a href="https://www.instagram.com/lucascampagna/"><i class="ri-instagram-fill"></i></a>
                      <a href="https://github.com/M4lakoi"><i class="ri-github-fill"></i></a>
                      <a href="https://www.linkedin.com/in/lucas-mendes-campagna-b13960236/"> <i class="ri-linkedin-box-fill"></i> </a>
                    </div>
                  </div>
                </div>
              </div>

              <div class="lg:col-6 mt-7 lg:mt-0">
                <div class="member" data-aos="zoom-in" data-aos-delay="200">
                  <div class="pic"><img src="Img/Criadores/vacari.jfif" class="img-fluid" alt=""></div>
                  <div class="member-info">
                    <h4>Lucas Rodrigues Vacari</h4>
                    <span>Aluno do 3º  de Desenvolvimento de Sistemas.</span>
                    <div class="social">
                      <a href="https://twitter.com/VacariR"><i class="ri-twitter-fill"></i></a>
                      <a href="https://www.instagram.com/lucas_vacarii/"><i class="ri-instagram-fill"></i></a>
                      <a href="https://github.com/BrookSK"><i class="ri-github-fill"></i></a>
                      <a href="https://www.linkedin.com/in/lucas-vacari-80139a228/"> <i class="ri-linkedin-box-fill"></i> </a>
                    </div>
                  </div>
                </div>
              </div>

              <div class="lg:col-6 mt-7">
                <div class="member" data-aos="zoom-in" data-aos-delay="300">
                  <div class="pic"><img src="Img/Criadores/Zanetti.jpg" class="img-fluid" alt=""></div>
                  <div class="member-info">
                    <h4>Guilherme Talhari Zanetti</h4>
                    <span>Aluno do 3º  de Desenvolvimento de Sistemas</span>
                    <div class="social">
                      <a href="https://twitter.com/"><i class="ri-twitter-fill"></i></a>
                      <a href="https://www.instagram.com/oficial_zanetti/"><i class="ri-instagram-fill"></i></a>
                      <a href="https://github.com/Zanetti-Creator"><i class="ri-github-fill"></i></a>
                      <a href=""> <i class="ri-linkedin-box-fill"></i> </a>
                    </div>
                  </div>
                </div>
              </div>

              
            </div>

          </div>
        </div>

      </div>
    </section><!-- End Team Section -->

  </main><!-- End #main -->

  <?php include __DIR__ . '/paginas/View/template.php'; ?>

  <script src="vendor/aos/aos.js"></script>
  <script src="js/main.js"></script>
</body>

</html>