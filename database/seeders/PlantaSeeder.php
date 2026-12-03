<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Planta;
use Illuminate\Database\Seeder;

class PlantaSeeder extends Seeder
{
    public function run(): void
    {
        $interior = Categoria::where('nome', 'Plantas de interior')->firstOrFail();
        $exterior = Categoria::where('nome', 'Plantas de exterior')->firstOrFail();

        $plantasInterior = [
            [
                'categoria_id' => $interior->id,
                'nome' => 'Monstera deliciosa',
                'nome_cientifico' => 'Monstera deliciosa',
                'descricao' => 'Planta tropical com folhas grandes e recortadas, muito popular em decoração.',
                'preco' => 24.90,
                'stock' => 8,
                'imagem_url' => 'https://placehold.co/600x400/png?text=Monstera',
            ],
            [
                'categoria_id' => $interior->id,
                'nome' => 'Espada-de-São-Jorge',
                'nome_cientifico' => 'Dracaena trifasciata',
                'descricao' => 'Planta resistente e fácil de cuidar, purifica o ar em ambientes interiores.',
                'preco' => 14.50,
                'stock' => 12,
                'imagem_url' => 'https://placehold.co/600x400/png?text=Espada-de-Sao-Jorge',
            ],
            [
                'categoria_id' => $interior->id,
                'nome' => 'Ficus lyrata',
                'nome_cientifico' => 'Ficus lyrata',
                'descricao' => 'Figueira-lira com folhas grandes em forma de violino, elegante e imponente.',
                'preco' => 32.00,
                'stock' => 6,
                'imagem_url' => 'https://placehold.co/600x400/png?text=Ficus+Lyrata',
            ],
            [
                'categoria_id' => $interior->id,
                'nome' => 'Pothos Dourado',
                'nome_cientifico' => 'Epipremnum aureum',
                'descricao' => 'Trepardeira de crescimento rápido, ideal para iniciantes, tolera pouca luz.',
                'preco' => 9.90,
                'stock' => 20,
                'imagem_url' => 'https://placehold.co/600x400/png?text=Pothos',
            ],
            [
                'categoria_id' => $interior->id,
                'nome' => 'Zamioculca',
                'nome_cientifico' => 'Zamioculcas zamiifolia',
                'descricao' => 'Planta quase indestrutível, brilhante e de crescimento lento, ideal para escritórios.',
                'preco' => 18.50,
                'stock' => 10,
                'imagem_url' => 'https://placehold.co/600x400/png?text=Zamioculca',
            ],
            [
                'categoria_id' => $interior->id,
                'nome' => 'Antúrio Vermelho',
                'nome_cientifico' => 'Anthurium andraeanum',
                'descricao' => 'Flores brilhantes vermelhas duradouras, folhas verdes escuras e brilhantes.',
                'preco' => 16.90,
                'stock' => 8,
                'imagem_url' => 'https://placehold.co/600x400/png?text=Anturio',
            ],
            [
                'categoria_id' => $interior->id,
                'nome' => 'Maranta Tricolor',
                'nome_cientifico' => 'Maranta leuconeura',
                'descricao' => 'Folhas com padrão único verde, rosa e creme, fecha as folhas à noite.',
                'preco' => 13.50,
                'stock' => 12,
                'imagem_url' => 'https://placehold.co/600x400/png?text=Maranta',
            ],
            [
                'categoria_id' => $interior->id,
                'nome' => 'Filodendro Brasil',
                'nome_cientifico' => 'Philodendron hederaceum',
                'descricao' => 'Trepardeira com folhas em forma de coração variegadas verde e amarelo.',
                'preco' => 11.00,
                'stock' => 15,
                'imagem_url' => 'https://placehold.co/600x400/png?text=Filodendro',
            ],
            [
                'categoria_id' => $interior->id,
                'nome' => 'Calathea Orbifolia',
                'nome_cientifico' => 'Calathea orbifolia',
                'descricao' => 'Folhas grandes redondas com listras prateadas, exige humidade alta.',
                'preco' => 22.00,
                'stock' => 7,
                'imagem_url' => 'https://placehold.co/600x400/png?text=Calathea',
            ],
            [
                'categoria_id' => $interior->id,
                'nome' => 'Peperomia Hope',
                'nome_cientifico' => 'Peperomia tetraphylla',
                'descricao' => 'Pequena suculenta com folhas redondas em roseta, perfeita para mesas.',
                'preco' => 8.50,
                'stock' => 18,
                'imagem_url' => 'https://placehold.co/600x400/png?text=Peperomia',
            ],
            [
                'categoria_id' => $interior->id,
                'nome' => 'Hera Inglesa',
                'nome_cientifico' => 'Hedera helix',
                'descricao' => 'Trepardeira clássica de folhas lobadas, cresce bem em vasos suspensos.',
                'preco' => 7.90,
                'stock' => 22,
                'imagem_url' => 'https://placehold.co/600x400/png?text=Hera',
            ],
            [
                'categoria_id' => $interior->id,
                'nome' => 'Orquídea Phalaenopsis',
                'nome_cientifico' => 'Phalaenopsis sp.',
                'descricao' => 'Orquídea borboleta com flores elegantes que duram meses, cores variadas.',
                'preco' => 19.90,
                'stock' => 10,
                'imagem_url' => 'https://placehold.co/600x400/png?text=Orquidea',
            ],
        ];

        $plantasExterior = [
            [
                'categoria_id' => $exterior->id,
                'nome' => 'Lavanda',
                'nome_cientifico' => 'Lavandula angustifolia',
                'descricao' => 'Planta aromática com flores roxas e aroma suave, atrai polinizadores.',
                'preco' => 9.90,
                'stock' => 15,
                'imagem_url' => 'https://placehold.co/600x400/png?text=Lavanda',
            ],
            [
                'categoria_id' => $exterior->id,
                'nome' => 'Alecrim',
                'nome_cientifico' => 'Rosmarinus officinalis',
                'descricao' => 'Erva aromática perene, folhas em agulha, flores azuis, culinária e ornamental.',
                'preco' => 7.50,
                'stock' => 20,
                'imagem_url' => 'https://placehold.co/600x400/png?text=Alecrim',
            ],
            [
                'categoria_id' => $exterior->id,
                'nome' => 'Hortênsia',
                'nome_cientifico' => 'Hydrangea macrophylla',
                'descricao' => 'Arbusto com grandes inflorescências esféricas, cor varia com pH do solo.',
                'preco' => 18.00,
                'stock' => 10,
                'imagem_url' => 'https://placehold.co/600x400/png?text=Hortensia',
            ],
            [
                'categoria_id' => $exterior->id,
                'nome' => 'Gerânio',
                'nome_cientifico' => 'Pelargonium x hortorum',
                'descricao' => 'Florífera abundante em vasos e jardineiras, cores vivas todo o verão.',
                'preco' => 6.50,
                'stock' => 25,
                'imagem_url' => 'https://placehold.co/600x400/png?text=Gera+nio',
            ],
            [
                'categoria_id' => $exterior->id,
                'nome' => 'Buxo',
                'nome_cientifico' => 'Buxus sempervirens',
                'descricao' => 'Arbusto perene de folha pequena, ideal para topiaria e sebes formais.',
                'preco' => 12.00,
                'stock' => 15,
                'imagem_url' => 'https://placehold.co/600x400/png?text=Buxo',
            ],
            [
                'categoria_id' => $exterior->id,
                'nome' => 'Roseira Trepadeira',
                'nome_cientifico' => 'Rosa sp.',
                'descricao' => 'Rosa trepadeira com flores perfumadas, ideal para pérgulas e muros.',
                'preco' => 25.00,
                'stock' => 8,
                'imagem_url' => 'https://placehold.co/600x400/png?text=Roseira',
            ],
            [
                'categoria_id' => $exterior->id,
                'nome' => 'Camélia Japónica',
                'nome_cientifico' => 'Camellia japonica',
                'descricao' => 'Arbusto de folha perene com flores grandes e elegantes no inverno/primavera.',
                'preco' => 28.00,
                'stock' => 6,
                'imagem_url' => 'https://placehold.co/600x400/png?text=Camelia',
            ],
            [
                'categoria_id' => $exterior->id,
                'nome' => 'Jasmim Estrelado',
                'nome_cientifico' => 'Trachelospermum jasminoides',
                'descricao' => 'Trepardeira perene com flores brancas muito perfumadas na primavera/verão.',
                'preco' => 15.50,
                'stock' => 12,
                'imagem_url' => 'https://placehold.co/600x400/png?text=Jasmin',
            ],
            [
                'categoria_id' => $exterior->id,
                'nome' => 'Acer Palmatum',
                'nome_cientifico' => 'Acer palmatum',
                'descricao' => 'Ácer japonês com folhas delicadas, cores outonais espectaculares.',
                'preco' => 35.00,
                'stock' => 5,
                'imagem_url' => 'https://placehold.co/600x400/png?text=Acer',
            ],
            [
                'categoria_id' => $exterior->id,
                'nome' => 'Loropetalum',
                'nome_cientifico' => 'Loropetalum chinense',
                'descricao' => 'Arbusto com folhas roxas e flores rosa franjadas, muito ornamental.',
                'preco' => 14.00,
                'stock' => 10,
                'imagem_url' => 'https://placehold.co/600x400/png?text=Loropetalum',
            ],
            [
                'categoria_id' => $exterior->id,
                'nome' => 'Phormium',
                'nome_cientifico' => 'Phormium tenax',
                'descricao' => 'Planta arquitetónica com folhas longas em leque, cores verde/bronze/vermelho.',
                'preco' => 17.50,
                'stock' => 8,
                'imagem_url' => 'https://placehold.co/600x400/png?text=Phormium',
            ],
            [
                'categoria_id' => $exterior->id,
                'nome' => 'Buddleja',
                'nome_cientifico' => 'Buddleja davidii',
                'descricao' => 'Arbusto borboleta com espigas de flores perfumadas, atrai borboletas.',
                'preco' => 11.00,
                'stock' => 14,
                'imagem_url' => 'https://placehold.co/600x400/png?text=Buddleja',
            ],
        ];

        foreach ($plantasInterior as $planta) {
            Planta::firstOrCreate(
                ['nome' => $planta['nome']],
                $planta
            );
        }

        foreach ($plantasExterior as $planta) {
            Planta::firstOrCreate(
                ['nome' => $planta['nome']],
                $planta
            );
        }
    }
}