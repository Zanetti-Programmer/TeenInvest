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
    ];
}
