<?php
// Conteúdo usado em mais de uma página (página inicial, Sobre nós e Perguntas frequentes).

/** Equipe que criou o Teen Invest. Fotos em Img/Criadores. */
function equipe()
{
    return [
        [
            'nome' => 'Guilherme Talhari Zanetti',
            'foto' => 'Zanetti.jpg',
            'cidade' => 'Nova Aliança-SP',
            'participacao' => 'Back-end, DER e MER.',
            'instagram' => 'https://www.instagram.com/oficial_zanetti/',
            'github' => 'https://github.com/Zanetti-Creator',
        ],
        [
            'nome' => 'Lucas Mendes Campagna',
            'foto' => 'mendes.jpg',
            'cidade' => 'Palestina-SP',
            'participacao' => 'Front-end das telas, documentação e validações.',
            'instagram' => 'https://www.instagram.com/lucascampagna/',
            'github' => 'https://github.com/M4lakoi',
        ],
        [
            'nome' => 'Lucas Rodrigues Vacari',
            'foto' => 'vacari.jfif',
            'cidade' => 'Mirassol-SP',
            'participacao' => 'Back-end do projeto, documentação e banco de dados.',
            'instagram' => 'https://www.instagram.com/lucas_vacarii/',
            'github' => 'https://github.com/BrookSK',
        ],
    ];
}

/** Perguntas frequentes, agrupadas por assunto. */
function perguntasFrequentes()
{
    return [
        'Ações' => [
            ['O que são ações?', 'Ações representam uma fração do capital social de uma empresa. Ao comprar uma ação, o investidor se torna sócio da empresa, ou seja, de um negócio. Passa a correr os riscos desse negócio e participa dos lucros e prejuízos como qualquer empresário.'],
            ['Como compro ações?', 'Primeiro você abre uma conta em uma corretora de valores (muitas são gratuitas). Depois, pela plataforma ou aplicativo da corretora, escolhe a ação pelo código (por exemplo, PETR4) e envia a ordem de compra. As ações são negociadas na B3, a Bolsa brasileira.'],
            ['Como ganhar dinheiro com ações?', 'A forma mais segura de conseguir bons retornos investindo em ações é comprar papéis de empresas bem geridas, que apresentem lucros sólidos e crescentes, e não ter pressa de vendê-los. O investidor deve analisar os fundamentos das empresas e não se preocupar com as oscilações de curto prazo.'],
        ],
        'Primeiros passos' => [
            ['Menor de idade pode investir?', 'Pode. No Brasil, menores de 18 anos podem ter conta em corretora com a autorização e o acompanhamento de um responsável legal, que assina a abertura da conta.'],
            ['Quanto dinheiro preciso para começar?', 'Pouco. Há títulos do Tesouro Direto a partir de cerca de R$ 30 e CDBs a partir de R$ 1 em várias instituições. O mais importante é começar com um dinheiro que você não vai precisar no curto prazo.'],
            ['O que é renda fixa e renda variável?', 'Na renda fixa (Tesouro Direto, CDB, LCI) você sabe ou consegue estimar quanto vai receber. Na renda variável (ações, fundos imobiliários, criptomoedas) o retorno muda conforme o mercado: pode render mais, mas também pode dar prejuízo.'],
        ],
        'Sobre o Teen Invest' => [
            ['Preciso criar conta para usar o site?', 'Não. Cursos, informações, notícias, mercado e o simulador abrem sem login. A conta grátis serve para salvar suas simulações e montar sua lista de cursos.'],
            ['O simulador diz onde eu devo investir?', 'Não. Ele mostra uma carteira de exemplo para o seu perfil e quanto o dinheiro poderia crescer com taxas de hoje. É uma ferramenta para aprender, não uma recomendação: os rendimentos de verdade podem ser diferentes.'],
            ['Os cursos são do Teen Invest?', 'Não. São cursos de outras instituições (como FGV e Fundação Bradesco) que a equipe selecionou. Ao clicar, você vai para o site de quem oferece o curso.'],
            ['Como excluo minha conta?', 'Entre na sua conta, abra "Meu perfil" e use a opção de excluir conta no fim da página. Suas simulações e sua lista de cursos são apagadas junto.'],
        ],
    ];
}

/**
 * Tipos de investimento da página Informações.
 * tipo: rf (renda fixa), rv (renda variável), outros. risco: 1 baixo … 4 muito alto, 0 depende.
 * O id de cada cartão vem do título (ancora()); o simulador e a página Mercado usam:
 * tesouro-direto, cdb, acoes, fundos-imobiliarios, etfs, bdrs, criptomoedas.
 */
function investimentos()
{
    $fgc = ['FGC (Fundo Garantidor de Créditos)', 'https://www.fgc.org.br/'];
    $b3 = ['B3, a Bolsa do Brasil', 'https://www.b3.com.br/'];
    $cvm = ['Portal do Investidor (governo)', 'https://www.gov.br/investidor/'];
    return [
        ['titulo' => 'Poupança', 'icone' => 'bi-piggy-bank', 'tipo' => 'rf', 'risco' => 1,
            'texto' => 'A conta mais conhecida do Brasil: guarda qualquer valor e você tira quando quiser. É simples, mas costuma render menos que outras opções tão seguras quanto ela, como o Tesouro Selic.',
            'fatos' => ['A partir de' => 'Qualquer valor', 'Resgate' => 'Na hora (só rende a cada mês completo)', 'Imposto de Renda' => 'Isenta', 'Proteção' => 'FGC, até R$ 250 mil'],
            'fonte' => $fgc],
        ['titulo' => 'Tesouro Direto', 'icone' => 'bi-shield-check', 'tipo' => 'rf', 'risco' => 1,
            'texto' => 'Você empresta dinheiro para o governo federal e recebe juros por isso. É considerado o investimento mais seguro do país. O Tesouro Selic é o mais indicado para começar e para a reserva de emergência.',
            'fatos' => ['A partir de' => 'Cerca de R$ 30', 'Resgate' => 'Tesouro Selic: em qualquer dia útil', 'Imposto de Renda' => 'De 22,5% a 15% do lucro (cai com o tempo)', 'Proteção' => 'Garantido pelo Tesouro Nacional'],
            'fonte' => ['Tesouro Direto (site oficial)', 'https://www.tesourodireto.com.br/']],
        ['titulo' => 'CDB', 'icone' => 'bi-bank', 'tipo' => 'rf', 'risco' => 1,
            'texto' => 'Você empresta dinheiro para um banco, que paga juros, normalmente uma porcentagem do CDI. Muitos bancos digitais oferecem CDB com resgate diário a partir de poucos reais.',
            'fatos' => ['A partir de' => 'R$ 1 em muitos bancos', 'Resgate' => 'Diário ou só no vencimento (veja antes)', 'Imposto de Renda' => 'De 22,5% a 15% do lucro', 'Proteção' => 'FGC, até R$ 250 mil'],
            'fonte' => $fgc],
        ['titulo' => 'LCI e LCA', 'icone' => 'bi-house', 'tipo' => 'rf', 'risco' => 1,
            'texto' => 'Parecidas com o CDB, mas o dinheiro financia imóveis (LCI) ou o agronegócio (LCA). A grande vantagem é não pagar Imposto de Renda. Em troca, é preciso esperar um prazo mínimo para resgatar.',
            'fatos' => ['A partir de' => 'Varia (muitas vezes de R$ 100 a R$ 1.000)', 'Resgate' => 'Só depois da carência, de alguns meses', 'Imposto de Renda' => 'Isentas', 'Proteção' => 'FGC, até R$ 250 mil'],
            'fonte' => $fgc],
        ['titulo' => 'Ações', 'icone' => 'bi-graph-up', 'tipo' => 'rv', 'risco' => 3,
            'texto' => 'Uma ação é um pedacinho de uma empresa. Se a empresa vai bem, a ação tende a valorizar e você ainda pode receber parte do lucro (dividendos). Mas o preço sobe e desce todos os dias.',
            'fatos' => ['A partir de' => 'O preço de uma ação (às vezes menos de R$ 10)', 'Resgate' => 'Venda nos dias úteis; o dinheiro cai em poucos dias', 'Imposto de Renda' => '15% do lucro; vendas de até R$ 20 mil no mês são isentas', 'Proteção' => 'Nenhuma: dá para perder dinheiro'],
            'fonte' => $b3],
        ['titulo' => 'Fundos Imobiliários', 'icone' => 'bi-shop', 'tipo' => 'rv', 'risco' => 2,
            'texto' => 'Você vira "dono" de um pedaço de shoppings, galpões ou prédios comerciais e recebe parte dos aluguéis, geralmente todo mês. As cotas são negociadas na Bolsa e o preço varia.',
            'fatos' => ['A partir de' => 'O preço de uma cota (muitas entre R$ 10 e R$ 100)', 'Resgate' => 'Venda na Bolsa nos dias úteis', 'Imposto de Renda' => 'Rendimentos mensais em geral isentos; 20% do lucro na venda', 'Proteção' => 'Nenhuma: dá para perder dinheiro'],
            'fonte' => $b3],
        ['titulo' => 'ETFs', 'icone' => 'bi-collection', 'tipo' => 'rv', 'risco' => 3,
            'texto' => 'Uma cesta com várias ações num só investimento. Com um ETF do Ibovespa, por exemplo, você investe nas maiores empresas do Brasil de uma vez, o que dilui o risco de uma empresa só.',
            'fatos' => ['A partir de' => 'O preço de uma cota (há ETFs perto de R$ 10)', 'Resgate' => 'Venda na Bolsa nos dias úteis', 'Imposto de Renda' => '15% do lucro (sem a isenção de R$ 20 mil)', 'Proteção' => 'Nenhuma: dá para perder dinheiro'],
            'fonte' => $b3],
        ['titulo' => 'BDRs', 'icone' => 'bi-globe2', 'tipo' => 'rv', 'risco' => 3,
            'texto' => 'Certificados negociados na Bolsa brasileira que representam ações de empresas de fora, como Apple ou Google. O preço também acompanha o dólar: se o dólar cai, o BDR tende a cair junto.',
            'fatos' => ['A partir de' => 'O preço de um BDR', 'Resgate' => 'Venda na Bolsa nos dias úteis', 'Imposto de Renda' => '15% do lucro', 'Proteção' => 'Nenhuma: dá para perder dinheiro'],
            'fonte' => $b3],
        ['titulo' => 'Criptomoedas', 'icone' => 'bi-currency-bitcoin', 'tipo' => 'rv', 'risco' => 4,
            'texto' => 'Moedas digitais, como o Bitcoin, registradas numa tecnologia chamada blockchain, sem um banco central por trás. O preço pode subir ou cair mais de 10% num único dia.',
            'fatos' => ['A partir de' => 'Poucos reais (dá para comprar uma fração)', 'Resgate' => 'Venda a qualquer hora, todos os dias', 'Imposto de Renda' => 'O lucro pode pagar imposto; as regras mudam, confira', 'Proteção' => 'Nenhuma. Cuidado redobrado com golpes'],
            'fonte' => ['Cotação do Bitcoin no Teen Invest', 'mercado.php']],
        ['titulo' => 'Fundos de Investimento', 'icone' => 'bi-pie-chart', 'tipo' => 'outros', 'risco' => 0,
            'texto' => 'Você junta seu dinheiro com o de outras pessoas e um gestor profissional decide onde investir. Há fundos de renda fixa, de ações, multimercado… Repare nas taxas: elas reduzem o rendimento.',
            'fatos' => ['A partir de' => 'Varia (há fundos a partir de R$ 1)', 'Resgate' => 'De 0 a 30 dias ou mais, conforme o fundo', 'Imposto de Renda' => 'Depende do tipo; em muitos é cobrado a cada 6 meses ("come-cotas")', 'Proteção' => 'Não tem FGC'],
            'fonte' => $cvm],
        ['titulo' => 'Previdência Privada', 'icone' => 'bi-hourglass-split', 'tipo' => 'outros', 'risco' => 0,
            'texto' => 'Investimento pensado para décadas, como a aposentadoria, nos planos PGBL e VGBL. Faz sentido para o longo prazo; para metas de poucos anos, costuma não valer a pena por causa das taxas.',
            'fatos' => ['A partir de' => 'Cerca de R$ 100 por mês (varia)', 'Resgate' => 'Em alguns dias, mas o ideal é esperar anos', 'Imposto de Renda' => 'Pode cair até 10% para quem fica mais de 10 anos', 'Proteção' => 'Não tem FGC'],
            'fonte' => $cvm],
        ['titulo' => 'Ouro', 'icone' => 'bi-gem', 'tipo' => 'outros', 'risco' => 2,
            'texto' => 'Muita gente compra ouro para se proteger em crises, porque ele costuma valorizar quando o mercado está nervoso. Dá para investir pela Bolsa ou por ETFs de ouro, sem guardar a barra em casa.',
            'fatos' => ['A partir de' => 'Depende do produto (um ETF de ouro custa o preço de uma cota)', 'Resgate' => 'Venda nos dias úteis', 'Imposto de Renda' => '15% do lucro', 'Proteção' => 'Nenhuma: o preço também cai'],
            'fonte' => $b3],
    ];
}

/** Conceitos que todo iniciante precisa conhecer. [título, ícone, texto, link opcional] */
function conceitosFinanceiros()
{
    return [
        ['Juros compostos', 'bi-arrow-repeat', 'São juros sobre juros: o que rendeu num mês também passa a render. Por isso começar cedo faz tanta diferença, mesmo com pouco dinheiro.', ['Ver no simulador', 'simulador/simulador.php']],
        ['Inflação', 'bi-cart', 'É a alta geral dos preços. Se o seu dinheiro rende menos que a inflação, você perde poder de compra, mesmo vendo o saldo crescer.', null],
        ['Reserva de emergência', 'bi-life-preserver', 'Dinheiro guardado para imprevistos, num lugar seguro e de resgate rápido, como Tesouro Selic ou CDB com liquidez diária. Monte a sua antes de arriscar.', null],
        ['Risco e retorno', 'bi-speedometer2', 'Quanto maior a chance de ganhar muito, maior a chance de perder. Retorno alto e garantido não existe: quem promete isso, desconfie.', null],
        ['Liquidez', 'bi-droplet', 'É a rapidez para transformar o investimento em dinheiro na conta. A poupança tem liquidez imediata; uma LCI com carência, não.', null],
        ['Diversificação', 'bi-diagram-3', 'Não colocar todos os ovos na mesma cesta: dividir o dinheiro entre tipos diferentes de investimento, para que uma queda não derrube tudo.', null],
        ['FGC', 'bi-shield-lock', 'Se um banco quebrar, o Fundo Garantidor de Créditos devolve até R$ 250 mil por pessoa em cada banco. Vale para poupança, CDB, LCI e LCA.', ['Site do FGC', 'https://www.fgc.org.br/']],
        ['Controle de gastos', 'bi-wallet2', 'Anotar para onde vai o dinheiro é o primeiro passo para sobrar algo para investir. Dica: separe uma parte assim que receber, antes de gastar.', null],
        ['Golpes financeiros', 'bi-exclamation-octagon', 'Pirâmides, "robôs" que garantem lucro e perfis que pedem Pix para investir por você são golpes comuns. Nunca passe senhas e desconfie de pressa.', null],
    ];
}
