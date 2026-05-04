<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin user
        User::factory()->create([
            'name' => 'Admin Restaurante',
            'email' => 'admin@admin.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Customer user
        User::factory()->create([
            'name' => 'Cliente Ejemplo',
            'email' => 'cliente@cliente.com',
            'password' => bcrypt('password'),
            'role' => 'cliente',
        ]);

        // Categories
        $categories = [
            'Entrantes',
            'Ensaladas',
            'Bebidas',
            'Postres',
            'Pizza',
            'Pasta'
        ];

        foreach ($categories as $catName) {
            \App\Models\Category::create(['name' => $catName]);
        }

        // Tables
        for ($i = 1; $i <= 10; $i++) {
            \App\Models\Table::create([
                'number' => $i,
                'capacity' => rand(2, 6)
            ]);
        }

        // Some Dishes
        $dishes = [
            // Entrantes (1)
            ['name' => 'Bruschetta al Pomodoro', 'description' => 'Pan rústico tostado con ajo, tomate fresco, albahaca y aceite de oliva virgen extra', 'price_tapa' => 3.50, 'price_media' => 5.50, 'price_plato' => 8.00, 'category_id' => 1, 'image' => 'https://images.unsplash.com/photo-1572695157366-5e585ab2b69f?auto=format&fit=crop&w=500&q=80'],
            ['name' => 'Provolone al Forno', 'description' => 'Queso provolone fundido al horno con orégano y salsa de tomate casera', 'price_tapa' => 4.50, 'price_media' => 7.00, 'price_plato' => 11.00, 'category_id' => 1, 'image' => 'https://images.unsplash.com/photo-1628840042765-356cda07504e?auto=format&fit=crop&w=500&q=80'],
            ['name' => 'Carpaccio di Manzo', 'description' => 'Finas láminas de solomillo de ternera con virutas de parmesano y rúcula', 'price_tapa' => 6.00, 'price_media' => 9.50, 'price_plato' => 14.50, 'category_id' => 1, 'image' => 'https://images.unsplash.com/photo-1626074962456-e9700cc3102c?auto=format&fit=crop&w=500&q=80'],
            
            // Ensaladas (2)
            ['name' => 'Ensalada Caprese', 'description' => 'Tomate, mozzarella fresca de búfala y hojas de albahaca con reducción de balsámico', 'price_tapa' => null, 'price_media' => 6.00, 'price_plato' => 10.00, 'category_id' => 2, 'image' => 'https://images.unsplash.com/photo-1529312266912-b33cfce2eefd?auto=format&fit=crop&w=500&q=80'],
            ['name' => 'Ensalada César Italiana', 'description' => 'Lechuga romana, picatostes, parmesano, pechuga de pollo asada y salsa César', 'price_tapa' => null, 'price_media' => 7.50, 'price_plato' => 12.00, 'category_id' => 2, 'image' => 'https://images.unsplash.com/photo-1550304943-4f24f54ddde9?auto=format&fit=crop&w=500&q=80'],
            ['name' => 'Burrata con Tomate Seco', 'description' => 'Auténtica burrata italiana sobre lecho de rúcula, tomates secos y nueces', 'price_tapa' => null, 'price_media' => 8.00, 'price_plato' => 13.50, 'category_id' => 2, 'image' => 'https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?auto=format&fit=crop&w=500&q=80'],

            // Bebidas (3)
            ['name' => 'Agua Mineral', 'description' => 'Botella de agua mineral 500ml', 'price_tapa' => null, 'price_media' => null, 'price_plato' => 2.00, 'category_id' => 3, 'image' => 'https://images.unsplash.com/photo-1523362628745-0c100150b504?auto=format&fit=crop&w=500&q=80'],
            ['name' => 'Refresco de Cola', 'description' => 'Lata 33cl', 'price_tapa' => null, 'price_media' => null, 'price_plato' => 2.50, 'category_id' => 3, 'image' => 'https://images.unsplash.com/photo-1622483767028-3f66f32aef97?auto=format&fit=crop&w=500&q=80'],
            ['name' => 'Vino Tinto Chianti', 'description' => 'Vino tinto italiano DOCG - Copa', 'price_tapa' => null, 'price_media' => null, 'price_plato' => 4.50, 'category_id' => 3, 'image' => 'https://images.unsplash.com/photo-1506377247377-2a5b3b417ebb?auto=format&fit=crop&w=500&q=80'],
            ['name' => 'Cerveza Peroni', 'description' => 'Cerveza rubia italiana muy refrescante', 'price_tapa' => null, 'price_media' => null, 'price_plato' => 3.50, 'category_id' => 3, 'image' => 'https://images.unsplash.com/photo-1614316682701-d7a8ceaf1d96?auto=format&fit=crop&w=500&q=80'],
            ['name' => 'Ron Cola', 'description' => 'Cubata clásico con ron añejo', 'price_tapa' => null, 'price_media' => null, 'price_plato' => 7.00, 'category_id' => 3, 'image' => 'https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?auto=format&fit=crop&w=500&q=80'],
            ['name' => 'Aperol Spritz', 'description' => 'Cóctel italiano clásico con Aperol, prosecco y soda', 'price_tapa' => null, 'price_media' => null, 'price_plato' => 6.50, 'category_id' => 3, 'image' => 'https://images.unsplash.com/photo-1560512823-829485b8bf24?auto=format&fit=crop&w=500&q=80'],

            // Postres (4)
            ['name' => 'Tiramisú Tradicional', 'description' => 'El clásico postre con mascarpone, café y cacao espolvoreado', 'price_tapa' => null, 'price_media' => null, 'price_plato' => 6.00, 'category_id' => 4, 'image' => 'https://images.unsplash.com/photo-1571115177098-24ec42ed204d?auto=format&fit=crop&w=500&q=80'],
            ['name' => 'Panna Cotta', 'description' => 'Crema cuajada italiana con coulis de frutos rojos', 'price_tapa' => null, 'price_media' => null, 'price_plato' => 5.50, 'category_id' => 4, 'image' => 'https://images.unsplash.com/photo-1623860533036-7c0b050c950d?auto=format&fit=crop&w=500&q=80'],
            ['name' => 'Cannoli Siciliani', 'description' => 'Canutos crujientes rellenos de ricotta dulce y chispas de chocolate (2 uds)', 'price_tapa' => null, 'price_media' => null, 'price_plato' => 7.00, 'category_id' => 4, 'image' => 'https://images.unsplash.com/photo-1551024601-bec78aea704b?auto=format&fit=crop&w=500&q=80'],

            // Pizza (5)
            ['name' => 'Pizza Margherita', 'description' => 'La clásica de Nápoles: salsa de tomate, mozzarella fior di latte y albahaca fresca', 'price_tapa' => null, 'price_media' => 8.50, 'price_plato' => 12.50, 'category_id' => 5, 'image' => 'https://images.unsplash.com/photo-1574071318508-1cdbab80d002?auto=format&fit=crop&w=500&q=80'],
            ['name' => 'Pizza Diavola', 'description' => 'Para los amantes del picante: tomate, mozzarella y salami picante pepperoni', 'price_tapa' => null, 'price_media' => 9.50, 'price_plato' => 14.00, 'category_id' => 5, 'image' => 'https://images.unsplash.com/photo-1534308983496-4fabb1a015ee?auto=format&fit=crop&w=500&q=80'],
            ['name' => 'Pizza Quattro Formaggi', 'description' => 'Mozzarella, gorgonzola, provolone y parmesano sobre base blanca sin tomate', 'price_tapa' => null, 'price_media' => 10.00, 'price_plato' => 15.00, 'category_id' => 5, 'image' => 'https://images.unsplash.com/photo-1513104890d38-7c0f4fff44f5?auto=format&fit=crop&w=500&q=80'],
            ['name' => 'Pizza Prosciutto e Funghi', 'description' => 'Tomate, mozzarella, jamón cocido italiano y champiñones frescos', 'price_tapa' => null, 'price_media' => 9.00, 'price_plato' => 13.50, 'category_id' => 5, 'image' => 'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&fit=crop&w=500&q=80'],

            // Pasta (6)
            ['name' => 'Spaghetti Carbonara Original', 'description' => 'La auténtica receta con guanciale, queso pecorino, yema de huevo y pimienta negra (sin nata)', 'price_tapa' => 5.00, 'price_media' => 9.00, 'price_plato' => 14.00, 'category_id' => 6, 'image' => 'https://images.unsplash.com/photo-1612874742237-6526221588e3?auto=format&fit=crop&w=500&q=80'],
            ['name' => 'Pappardelle al Ragù di Cinghiale', 'description' => 'Cinta ancha de pasta con ragú de jabalí cocinado a fuego lento', 'price_tapa' => 6.50, 'price_media' => 11.00, 'price_plato' => 16.50, 'category_id' => 6, 'image' => 'https://images.unsplash.com/photo-1551183053-bf91a1d81141?auto=format&fit=crop&w=500&q=80'],
            ['name' => 'Lasagna Clásica Bolognese', 'description' => 'Capas de pasta, salsa boloñesa tradicional, bechamel casera y parmesano', 'price_tapa' => null, 'price_media' => 9.50, 'price_plato' => 14.50, 'category_id' => 6, 'image' => 'https://images.unsplash.com/photo-1619881589316-56c7f9e6b587?auto=format&fit=crop&w=500&q=80'],
            ['name' => 'Ravioli de Trufa y Setas', 'description' => 'Raviolis rellenos de setas porcini en una suave crema de trufa negra', 'price_tapa' => 7.00, 'price_media' => 12.00, 'price_plato' => 18.00, 'category_id' => 6, 'image' => 'https://images.unsplash.com/photo-1550461716-e5b15b3c58b1?auto=format&fit=crop&w=500&q=80'],
        ];

        foreach ($dishes as $dish) {
            \App\Models\Dish::create($dish);
        }
    }
}
