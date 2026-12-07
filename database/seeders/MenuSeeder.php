<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Database\Seeder;

/**
 * The opening menu.
 *
 * Categories and dishes are created together so the menu always lands in a
 * state a visitor can read. The seeder is idempotent: running it twice
 * refreshes the existing rows instead of duplicating them, because the
 * category and dish names are used as the lookup keys.
 */
class MenuSeeder extends Seeder
{
    /** The opening menu, grouped by section. */
    private const array MENU = [
        'Mains' => [
            'description' => 'The dishes Grenada is known for, cooked to order.',
            'items' => [
                ['name' => 'Oil Down', 'price' => 28, 'image' => 'menu-oildown.jpg', 'description' => 'The national dish: breadfruit, callaloo, dumplings and salted meat simmered in coconut milk with chive and turmeric.'],
                ['name' => 'Chicken Roti', 'price' => 22, 'image' => 'menu-roti.jpg', 'description' => 'Curried chicken, potato and chickpeas folded into a soft dhal puri roti, served with pepper sauce.'],
                ['name' => 'Grilled Snapper', 'price' => 38, 'image' => 'menu-snapper.jpg', 'description' => 'Whole local snapper grilled with garlic, lime and thyme, finished with fried plantain and a side salad.'],
                ['name' => 'Curry Lambie', 'price' => 34, 'image' => 'menu-lambie.jpg', 'description' => 'Conch slow-cooked in island curry with coconut milk, chive and green fig.'],
                ['name' => 'Stewed Oxtail', 'price' => 36, 'image' => 'menu-oxtail.jpg', 'description' => 'Oxtail braised until it falls off the bone with butter beans, carrots and a rich gravy.'],
            ],
        ],
        'Sides' => [
            'description' => 'Small plates that go with everything.',
            'items' => [
                ['name' => 'Fried Plantain', 'price' => 8, 'image' => 'menu-plantain.jpg', 'description' => 'Ripe plantain fried in coconut oil until golden at the edges.'],
                ['name' => 'Macaroni Pie', 'price' => 10, 'image' => 'menu-macaroni.jpg', 'description' => 'Baked macaroni pie with sharp cheddar, evaporated milk and a browned top.'],
                ['name' => 'Callaloo', 'price' => 9, 'image' => 'menu-callaloo.jpg', 'description' => 'Dasheen leaves cooked down with okra, onion and coconut milk.'],
                ['name' => 'Roast Breadfruit', 'price' => 7, 'image' => 'menu-breadfruit.jpg', 'description' => 'Breadfruit roasted over the coals, split and spread with butter.'],
            ],
        ],
        'Drinks' => [
            'description' => 'Made in house, poured over ice.',
            'items' => [
                ['name' => 'Mauby', 'price' => 7, 'image' => 'menu-mauby.jpg', 'description' => 'Bark steeped with bay leaf and a little lime, bitter and refreshing.'],
                ['name' => 'Sorrel', 'price' => 7, 'image' => 'menu-sorrel.jpg', 'description' => 'Hibiscus petals boiled with ginger and clove, served cold.'],
                ['name' => 'Cocoa Tea', 'price' => 8, 'image' => 'menu-cocoa-tea.jpg', 'description' => 'Local cocoa sticks whisked with coconut milk, nutmeg and cinnamon.'],
                ['name' => 'Coconut Water', 'price' => 6, 'image' => 'menu-coconut-water.jpg', 'description' => 'Straight from the shell, chilled, with a wedge of lime.'],
            ],
        ],
        'Desserts' => [
            'description' => 'Sweet endings, all made on the premises.',
            'items' => [
                ['name' => 'Nutmeg Ice Cream', 'price' => 10, 'image' => 'menu-icecream.jpg', 'description' => 'Two scoops of house ice cream with freshly grated Grenada nutmeg.'],
                ['name' => 'Sweet Potato Pudding', 'price' => 8, 'image' => 'menu-pudding.jpg', 'description' => 'Slow-baked pudding with coconut, vanilla and a caramelised edge.'],
                ['name' => 'Black Cake', 'price' => 9, 'image' => 'menu-black-cake.jpg', 'description' => 'Fruit cake soaked in rum, served with a slice of hard sauce.'],
            ],
        ],
    ];

    public function run(): void
    {
        $position = 0;

        foreach (self::MENU as $sectionName => $section) {
            $position++;

            $category = Category::updateOrCreate(
                ['slug' => str($sectionName)->lower()->replace(' ', '-')],
                [
                    'name' => $sectionName,
                    'description' => $section['description'],
                    'position' => $position,
                ],
            );

            foreach ($section['items'] as $order => $dish) {
                MenuItem::updateOrCreate(
                    ['category_id' => $category->id, 'name' => $dish['name']],
                    [
                        'description' => $dish['description'],
                        'price' => $dish['price'],
                        'image' => $dish['image'] ?? null,
                        'is_available' => true,
                        'position' => $order + 1,
                    ],
                );
            }
        }
    }
}
