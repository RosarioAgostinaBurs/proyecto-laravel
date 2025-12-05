<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('blog')->insert([
            [
                'id' => 1,
                'titulo' => 'Gracias Racing Club por confiar en Private Air',
                'contenido' => 'Nos enorgullece haber sido parte de su traslado en vuelo privado, ofreciendo la comodidad, seguridad y puntualidad que caracteriza a nuestros servicios. Cada viaje con nuestros clientes es una nueva oportunidad de demostrar que volar puede ser una experiencia exclusiva y sin preocupaciones.
                                ¡Les deseamos el mayor de los éxitos en su próximo encuentro!',
                'autor' => 'Private Air',
                'fecha_publicacion' => '2025-10-01',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id' => 2,
                'titulo' => 'Nuevos vuelos privados entre Buenos Aires y Punta del Este',
                'contenido' => '¡Largamos! Desde este mes, Private Air ofrece vuelos privados entre Buenos Aires y Punta del Este, una de las rutas más solicitadas por nuestros pasajeros.
                                Los vuelos operan con modernas aeronaves Cessna Citation CJ3, ofreciendo una experiencia exclusiva, segura y personalizada.
                                Con esta nueva conexión buscamos seguir acercando destinos premium del Cono Sur, brindando mayor comodidad y flexibilidad a quienes eligen volar con nosotros.',
                'autor' => 'Private Air',
                'fecha_publicacion' => '2025-09-22',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id' => 3,
                'titulo' => 'Vuelos privados vs Primera clase',
                'contenido' => 'Muchas personas asocian los vuelos privados con el lujo, pero la realidad es que representan una forma de viajar más segura, flexible y eficiente.
                                A diferencia de la primera clase, donde los pasajeros deben seguir horarios fijos y compartir espacios con otros viajeros, los vuelos privados ofrecen total privacidad, control de horarios y atención personalizada desde el embarque hasta el aterrizaje.
                                Además, el proceso de embarque es rápido y sin esperas, los controles son más simples y las aeronaves se preparan especialmente para cada vuelo, garantizando un nivel superior de limpieza y confort.
                                En Private Air, cada detalle está pensado para que el pasajero disfrute del viaje a su ritmo, con la comodidad y exclusividad que solo un vuelo privado puede ofrecer.',
                'autor' => 'Private Air',
                'fecha_publicacion' => '2025-09-06',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id' => 4,
                'titulo' => 'Los beneficios de los vuelos privados para empresas',
                'contenido' => 'Durante los últimos años, los vuelos privados dejaron de ser solo un símbolo de lujo para convertirse en una solución real para empresas que necesitan viajar con eficiencia, puntualidad y seguridad.
                                En el ámbito corporativo, cada minuto cuenta. Los vuelos privados permiten a los ejecutivos trasladarse rápidamente entre ciudades o países, evitando esperas, conexiones y aglomeraciones. La privacidad y el confort se combinan con la flexibilidad de elegir horarios y destinos según las necesidades del negocio.
                                En Private Air, comprendemos que la productividad también depende de la comodidad. Por eso ofrecemos soluciones personalizadas que permiten a las empresas optimizar tiempos y garantizar viajes seguros, discretos y eficientes.',
                'autor' => 'Private Air',
                'fecha_publicacion' => '2025-08-29',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
