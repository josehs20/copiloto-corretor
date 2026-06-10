<?php

namespace Database\Seeders;

use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Seeder;

class PropertySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $clients = User::where('role', 'client')->get();

        $sampleInputs = [
            'Apartamento de 2 quartos, 1 suíte, vaga de garagem, condomínio com piscina e play. 65m², 4º andar, portaria 24h. Próximo ao metrô e comércios.',
            'Casa em condomínio fechado, 3 suítes, sala ampla com lareira, cozinha planejada, jardim com piscina, churrasqueira. 280m² de terreno.',
            'Kitnet mobiliada, ótima localização, 30m², cozinha americana, ar condicionado, prédio com segurança 24h. Ideal para estudantes.',
            'Sala comercial no centro, 50m², 2 banheiros, recepção, copa, ponto de ônibus na porta. Pronto para uso.',
            'Cobertura duplex, 4 suítes, terraço com vista panorâmica, piscina privativa, 3 vagas. Acabamento de alto padrão. 400m².',
        ];

        foreach ($clients as $client) {
            foreach ($sampleInputs as $i => $input) {
                Property::create([
                    'user_id' => $client->id,
                    'raw_input' => $input,
                    'portal_text' => "📋 {$input} \n\nCRECI: {$client->creci} \n🏠 Oportunidade única! Agende sua visita.",
                    'instagram_text' => "✨ {$input} \n\n👇 Chama no direct ou clica no link da bio! \n📱 WhatsApp: {$client->whatsapp} \n\n#apartamento #imoveis #suacidade #oportunidade",
                    'whatsapp_text' => "Olá! Tenho essa opção incrível: {$input} \nAceita visita? 🏠",
                ]);
            }
        }
    }
}