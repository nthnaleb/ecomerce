<?php

namespace App\Http\Controllers; 

class WebsiteController extends Controller
{
    public function home() 
    {
        // Montamos a lista com todos os dados que a Home precisa
        $produtos = [
            [
                'img'   => 'assets/img/product1.svg',
                'tag'   => 'Moda urbana',
                'nome'  => 'Camisa',
                'preco' => 00, 
                'meta1' => '5.0 estrelas',
                'meta2' => '4x sem juros'
            ],
            [
                'img'   => 'assets/img/product2.svg',
                'tag'   => 'Acessorios',
                'nome'  => 'Mochila',
                'preco' => 00,
                'meta1' => 'Mais vendida',
                'meta2' => 'Entrega rapida'
            ],
            [
                'img'   => 'assets/img/product3.svg',
                'tag'   => 'Lifestyle',
                'nome'  => 'Relogio',
                'preco' => 00,
                'meta1' => 'Edicao premium',
                'meta2' => 'Garantia 1 ano'
            ],
            [
                'img'   => 'assets/img/product4.svg',
                'tag'   => 'Tech',
                'nome'  => 'Headphone',
                'preco' => 00,
                'meta1' => 'Noise canceling',
                'meta2' => 'Frete gratis'
            ]
        ];
        
        // CORREÇÃO: Agora ele retorna a view 'website.home'
        return view('website.home', compact('produtos'));
    }
}