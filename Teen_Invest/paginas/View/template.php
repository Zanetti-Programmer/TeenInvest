<?php
// Rodapé comum + scripts. Inclua no fim do <body>.
// Funciona em qualquer profundidade de pasta: base.php já definiu $R.
if (!isset($R)) {
    require __DIR__ . '/base.php';
}
?>
    <footer id="footer">
        <div class="footer-top">
            <div class="container">
                <div class="row g-7">
                    <div class="lg:col-4 md:col-6 footer-contact">
                        <h3 class="fs-xl">Teen Invest</h3>
                        <p>
                            Etec Philadelpho Gouvea Netto<br>
                            São José do Rio Preto, 15035-010<br>
                            Avenida dos Estudantes, Nº 3278<br>
                            Brasil<br><br>
                            <strong>E-mails:</strong><br>
                            lucas.vacari@etec.sp.gov.br<br>
                            lucas.campagna@etec.sp.gov.br<br>
                            guilherme.zanetti@etec.sp.gov.br
                        </p>
                    </div>

                    <div class="lg:col-3 md:col-6 footer-links">
                        <h4>Ajuda</h4>
                        <ul>
                            <li><i class="bx bx-chevron-right"></i> <a href="<?= $R ?>paginas/suporte/perguntas.php">Perguntas frequentes</a></li>
                            <li><i class="bx bx-chevron-right"></i> <a href="<?= $R ?>paginas/politicas/privacidade.php">Política de privacidade</a></li>
                            <li><i class="bx bx-chevron-right"></i> <a href="<?= $R ?>paginas/politicas/termos.php">Termos de uso</a></li>
                            <li><i class="bx bx-chevron-right"></i> <a href="<?= $R ?>paginas/suporte.php">Suporte</a></li>
                            <li><i class="bx bx-chevron-right"></i> <a href="<?= $R ?>paginas/Creditos.php">Créditos</a></li>
                        </ul>
                    </div>

                    <div class="lg:col-3 md:col-6 footer-links">
                        <h4>Site</h4>
                        <ul>
                            <li><i class="bx bx-chevron-right"></i> <a href="<?= $R ?>index.php">Início</a></li>
                            <li><i class="bx bx-chevron-right"></i> <a href="<?= $R ?>index.php#recursos">O que tem no site</a></li>
                            <li><i class="bx bx-chevron-right"></i> <a href="<?= $R ?>index.php#como-funciona">Como funciona</a></li>
                            <li><i class="bx bx-chevron-right"></i> <a href="<?= $R ?>paginas/sobre_nos.php">Sobre nós</a></li>
                            <?php if (empty($_SESSION['id'])): ?>
                                <li><i class="bx bx-chevron-right"></i> <a href="<?= $R ?>paginas/Login.php">Faça login</a></li>
                                <li><i class="bx bx-chevron-right"></i> <a href="<?= $R ?>paginas/CriarConta.php">Crie sua conta</a></li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="container md:d-flex py-7">
            <div class="md:me-auto text-center md:text-start">
                <div class="copyright">
                    &copy; <?= date('Y') ?> <strong>Teen Invest</strong>. Todos os direitos reservados.
                </div>
                <div class="credits">
                    <!-- Licença do tema: https://bootstrapmade.com/license/ -->
                    Projetado por <a href="https://bootstrapmade.com/">BootstrapMade</a>. Editado por <a href="<?= $R ?>paginas/sobre_nos.php">Teen Invest</a>
                </div>
            </div>
        </div>
    </footer>

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center" aria-label="Voltar ao topo">
        <i class="bi bi-arrow-up-short"></i>
    </a>

    <script type="module" src="<?= $R ?>vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?= asset('js/app.js') ?>" defer></script>
