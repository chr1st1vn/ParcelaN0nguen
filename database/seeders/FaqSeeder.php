<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            [
                'question' => '¿Qué es QRioso?',
                'answer' => 'QRioso es una aplicación móvil que permite a parques, reservas y espacios naturales entregar información oficial a sus visitantes mediante códigos QR instalados en terreno, incluso en zonas sin conexión a internet.',
                'sort_order' => 1,
            ],
            [
                'question' => '¿Necesito conexión a internet para usar QRioso?',
                'answer' => 'No. QRioso está diseñada para funcionar en zonas con baja o nula conectividad. Una vez escaneado el código QR, el contenido puede visualizarse sin necesidad de señal.',
                'sort_order' => 2,
            ],
            [
                'question' => '¿Quién administra la información que aparece en la aplicación?',
                'answer' => 'Cada parque o institución es responsable de administrar y actualizar su propia información a través de un panel de gestión, asegurando contenidos oficiales y confiables.',
                'sort_order' => 3,
            ],
            [
                'question' => '¿Qué tipo de información puedo encontrar al escanear un QR?',
                'answer' => 'Puedes encontrar mapas, normas del parque, recomendaciones de seguridad, información educativa sobre el entorno natural, rutas sugeridas y avisos importantes para los visitantes.',
                'sort_order' => 4,
            ],
            [
                'question' => '¿QRioso reemplaza la señalética tradicional?',
                'answer' => 'No la reemplaza, la complementa. QRioso reduce la dependencia de folletería impresa y permite entregar información actualizada de forma más flexible y sostenible.',
                'sort_order' => 5,
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::create([
                ...$faq,
                'is_active' => true,
            ]);
        }
    }
}
