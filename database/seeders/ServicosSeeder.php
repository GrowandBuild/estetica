<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Servico;

class ServicosSeeder extends Seeder
{
    public function run()
    {
        // Serviços sincronizados automaticamente em 26/01/2026 01:02:51
        // Total de serviços: 6

        Servico::updateOrCreate(
            ['nome' => 'Degradê Navalhado'],
            [
                'nome' => 'Degradê Navalhado',
                'descricao' => 'Manicure tradicional com esmaltação',
                'preco' => 25.00,
                'duracao' => ,
                'ativo' => true,
            ]
        );

        Servico::updateOrCreate(
            ['nome' => 'Degrade'],
            [
                'nome' => 'Degrade',
                'descricao' => 'Pedicure tradicional com esmaltação',
                'preco' => 20.00,
                'duracao' => ,
                'ativo' => true,
            ]
        );

        Servico::updateOrCreate(
            ['nome' => 'Sobrancelha'],
            [
                'nome' => 'Sobrancelha',
                'descricao' => '',
                'preco' => 5.00,
                'duracao' => ,
                'ativo' => true,
            ]
        );

        Servico::updateOrCreate(
            ['nome' => 'Spa dos Pés'],
            [
                'nome' => 'Spa dos Pés',
                'descricao' => 'Tratamento completo dos pés com hidratação e esmaltação',
                'preco' => 60.00,
                'duracao' => ,
                'ativo' => true,
            ]
        );

        Servico::updateOrCreate(
            ['nome' => 'Unhas Decoradas'],
            [
                'nome' => 'Unhas Decoradas',
                'descricao' => 'Esmaltação com decorações e artes especiais',
                'preco' => 70.00,
                'duracao' => ,
                'ativo' => true,
            ]
        );

        Servico::updateOrCreate(
            ['nome' => 'Manicure + Pedicure'],
            [
                'nome' => 'Manicure + Pedicure',
                'descricao' => 'Pacote completo: manicure e pedicure',
                'preco' => 55.00,
                'duracao' => ,
                'ativo' => true,
            ]
        );

    }
}
