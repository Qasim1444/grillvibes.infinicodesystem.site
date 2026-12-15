<?php

namespace Database\Seeders;

use App\Models\FoodItem;
use App\Models\Ingredient;
use App\Models\RecipeItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/** Standard estimated per-serving recipes for the current Grill Vibes menu. */
class MenuRecipeDataSeeder extends Seeder
{
    public function run(): void
    {
        // Ingredient key => [display name, stock unit]. Existing Beef and Rice
        // records are matched case-insensitively and retain their master data.
        $ingredientMaster = [
            'beef' => ['Beef', 'kg'], 'rice' => ['Rice', 'kg'],
            'chicken' => ['Chicken', 'kg'], 'mutton' => ['Mutton', 'kg'],
            'onion' => ['Onion', 'kg'], 'tomato' => ['Tomato', 'kg'],
            'yogurt' => ['Yogurt', 'kg'], 'cream' => ['Cream', 'litre'],
            'cooking_oil' => ['Cooking Oil', 'litre'], 'butter' => ['Butter', 'kg'],
            'ghee' => ['Ghee', 'kg'], 'ginger_garlic' => ['Ginger Garlic Paste', 'kg'],
            'green_chili' => ['Green Chili', 'kg'], 'lemon' => ['Lemon', 'kg'],
            'tikka_spice' => ['Tikka Spice Mix', 'kg'], 'seekh_spice' => ['Seekh Kebab Spice Mix', 'kg'],
            'garam_masala' => ['Garam Masala', 'kg'], 'salt' => ['Salt', 'kg'],
            'black_pepper' => ['Black Pepper', 'kg'], 'cumin' => ['Cumin', 'kg'],
            'coriander' => ['Fresh Coriander', 'kg'], 'mint' => ['Fresh Mint', 'kg'],
            'bread_bun' => ['Burger Bun', 'pcs'], 'chicken_breast' => ['Chicken Breast', 'kg'],
            'breadcrumbs' => ['Breadcrumbs', 'kg'], 'flour' => ['Flour', 'kg'],
            'lettuce' => ['Lettuce', 'kg'], 'mayonnaise' => ['Mayonnaise', 'kg'],
            'ketchup' => ['Ketchup', 'kg'], 'mustard' => ['Mustard', 'kg'],
            'cheddar' => ['Cheddar Cheese', 'kg'], 'mozzarella' => ['Mozzarella Cheese', 'kg'],
            'pizza_dough' => ['Pizza Dough', 'pcs'], 'pizza_sauce' => ['Pizza Sauce', 'kg'],
            'pepperoni' => ['Pepperoni', 'kg'], 'mushroom' => ['Mushroom', 'kg'],
            'capsicum' => ['Capsicum', 'kg'], 'olives' => ['Olives', 'kg'],
            'lentils' => ['Black Lentils', 'kg'], 'kidney_beans' => ['Kidney Beans', 'kg'],
            'pasta' => ['Pasta', 'kg'], 'noodles' => ['Egg Noodles', 'kg'],
            'soy_sauce' => ['Soy Sauce', 'litre'], 'vinegar' => ['Vinegar', 'litre'],
            'cornflour' => ['Cornflour', 'kg'], 'stock' => ['Chicken Stock', 'litre'],
            'parmesan' => ['Parmesan Cheese', 'kg'], 'milk' => ['Milk', 'litre'],
            'egg' => ['Egg', 'pcs'], 'sugar' => ['Sugar', 'kg'],
            'cocoa' => ['Cocoa Powder', 'kg'], 'chocolate' => ['Chocolate', 'kg'],
            'baking_powder' => ['Baking Powder', 'kg'], 'vanilla' => ['Vanilla Essence', 'litre'],
            'ice_cream' => ['Ice Cream', 'litre'], 'wafer' => ['Wafer Biscuit', 'kg'],
            'lime' => ['Lime', 'pcs'], 'soda' => ['Soda Water', 'litre'],
            'mint_syrup' => ['Mint Syrup', 'litre'], 'mango' => ['Mango Pulp', 'kg'],
            'coffee' => ['Coffee', 'kg'], 'ice' => ['Ice', 'kg'],
            'water' => ['Water', 'litre'],
        ];

        // Quantities are per one serving and use each ingredient's stock unit.
        $recipes = [
            'Chicken Tikka' => ['chicken' => .30, 'yogurt' => .04, 'ginger_garlic' => .015, 'tikka_spice' => .012, 'lemon' => .02, 'cooking_oil' => .015],
            'Chicken Seekh Kabab' => ['chicken' => .18, 'onion' => .025, 'ginger_garlic' => .012, 'seekh_spice' => .01, 'cooking_oil' => .01],
            'Beef Seekh Kabab' => ['beef' => .18, 'onion' => .025, 'ginger_garlic' => .012, 'seekh_spice' => .01, 'cooking_oil' => .01],
            'Malai Boti' => ['chicken' => .25, 'cream' => .035, 'yogurt' => .03, 'ginger_garlic' => .012, 'black_pepper' => .002, 'butter' => .01],
            'Chicken BBQ Platter' => ['chicken' => .35, 'yogurt' => .04, 'ginger_garlic' => .02, 'tikka_spice' => .015, 'seekh_spice' => .008, 'lemon' => .025, 'cooking_oil' => .02],
            'Classic Chicken Burger' => ['chicken_breast' => .16, 'bread_bun' => 1, 'lettuce' => .02, 'mayonnaise' => .02, 'ketchup' => .015, 'cheddar' => .02],
            'Zinger Burger' => ['chicken_breast' => .18, 'bread_bun' => 1, 'breadcrumbs' => .04, 'flour' => .025, 'egg' => 1, 'lettuce' => .02, 'mayonnaise' => .02, 'cooking_oil' => .035],
            'Beef Smash Burger' => ['beef' => .18, 'bread_bun' => 1, 'cheddar' => .025, 'onion' => .02, 'lettuce' => .015, 'mayonnaise' => .015, 'ketchup' => .015],
            'Double Cheese Burger' => ['beef' => .20, 'bread_bun' => 1, 'cheddar' => .05, 'mozzarella' => .025, 'lettuce' => .015, 'mayonnaise' => .015],
            'Chicken Tikka Pizza' => ['pizza_dough' => 1, 'pizza_sauce' => .06, 'mozzarella' => .10, 'chicken' => .10, 'tikka_spice' => .004, 'onion' => .025, 'capsicum' => .025],
            'Pepperoni Pizza' => ['pizza_dough' => 1, 'pizza_sauce' => .06, 'mozzarella' => .12, 'pepperoni' => .06, 'olives' => .015],
            'Cheese Lovers Pizza' => ['pizza_dough' => 1, 'pizza_sauce' => .06, 'mozzarella' => .10, 'cheddar' => .05, 'parmesan' => .02],
            'Chicken Karahi' => ['chicken' => .30, 'tomato' => .12, 'onion' => .04, 'ginger_garlic' => .015, 'green_chili' => .008, 'cooking_oil' => .04, 'garam_masala' => .004, 'coriander' => .006],
            'Mutton Karahi' => ['mutton' => .30, 'tomato' => .12, 'onion' => .04, 'ginger_garlic' => .015, 'green_chili' => .008, 'cooking_oil' => .04, 'garam_masala' => .004, 'coriander' => .006],
            'Chicken Handi' => ['chicken' => .28, 'tomato' => .08, 'onion' => .04, 'cream' => .04, 'yogurt' => .04, 'ginger_garlic' => .012, 'butter' => .02, 'garam_masala' => .004],
            'Chicken Biryani' => ['chicken' => .16, 'rice' => .12, 'onion' => .04, 'tomato' => .025, 'yogurt' => .025, 'cooking_oil' => .02, 'ginger_garlic' => .008, 'garam_masala' => .003, 'mint' => .003],
            'Daal Makhni' => ['lentils' => .10, 'kidney_beans' => .035, 'tomato' => .04, 'onion' => .025, 'cream' => .025, 'butter' => .02, 'ginger_garlic' => .008, 'garam_masala' => .003],
            'Chicken Chow Mein' => ['noodles' => .14, 'chicken' => .10, 'cabbage' => .04, 'carrot' => .025, 'capsicum' => .02, 'soy_sauce' => .015, 'vinegar' => .008, 'cooking_oil' => .015],
            'Chicken Manchurian' => ['chicken' => .16, 'onion' => .025, 'capsicum' => .025, 'tomato' => .03, 'soy_sauce' => .012, 'vinegar' => .008, 'cornflour' => .015, 'cooking_oil' => .02],
            'Chicken Fried Rice' => ['rice' => .16, 'chicken' => .08, 'egg' => 1, 'carrot' => .02, 'green_peas' => .02, 'soy_sauce' => .01, 'cooking_oil' => .012],
            'Kung Pao Chicken' => ['chicken' => .16, 'capsicum' => .03, 'onion' => .025, 'peanuts' => .02, 'soy_sauce' => .015, 'vinegar' => .008, 'cornflour' => .01, 'cooking_oil' => .015],
            'Chicken Alfredo Pasta' => ['pasta' => .12, 'chicken' => .12, 'cream' => .08, 'milk' => .04, 'parmesan' => .025, 'butter' => .015, 'black_pepper' => .001],
            'Chicken Penne Arrabbiata' => ['pasta' => .12, 'chicken' => .10, 'tomato' => .08, 'onion' => .02, 'garlic' => .006, 'cooking_oil' => .012, 'chili_flakes' => .001],
            'Creamy Mushroom Pasta' => ['pasta' => .12, 'mushroom' => .08, 'cream' => .07, 'milk' => .03, 'parmesan' => .02, 'butter' => .015, 'garlic' => .005],
            'Chicken Pulao' => ['rice' => .14, 'chicken' => .12, 'onion' => .03, 'yogurt' => .015, 'ginger_garlic' => .008, 'cooking_oil' => .015, 'garam_masala' => .003],
            'Special Chicken Rice' => ['rice' => .16, 'chicken' => .12, 'egg' => 1, 'carrot' => .02, 'green_peas' => .02, 'soy_sauce' => .01, 'cooking_oil' => .012],
            'Gulab Jamun' => ['milk_powder' => .05, 'flour' => .012, 'baking_powder' => .001, 'egg' => .2, 'sugar' => .07, 'cooking_oil' => .02],
            'Chocolate Brownie' => ['chocolate' => .04, 'butter' => .03, 'sugar' => .035, 'flour' => .025, 'egg' => 1, 'cocoa' => .008],
            'Molten Lava Cake' => ['chocolate' => .05, 'butter' => .035, 'sugar' => .025, 'flour' => .015, 'egg' => 1, 'cocoa' => .004],
            'Ice Cream Sundae' => ['ice_cream' => .15, 'chocolate_syrup' => .025, 'wafer' => .015, 'chocolate' => .01],
            'Fresh Lime' => ['lime' => 2, 'sugar' => .025, 'water' => .25, 'ice' => .10],
            'Mint Margarita' => ['lime' => 1, 'mint' => .008, 'mint_syrup' => .025, 'soda' => .20, 'sugar' => .015, 'ice' => .12],
            'Mango Shake' => ['mango' => .12, 'milk' => .20, 'sugar' => .02, 'ice' => .05],
            'Cold Coffee' => ['milk' => .22, 'coffee' => .012, 'sugar' => .02, 'ice' => .10, 'chocolate_syrup' => .015],
        ];

        // Additional ingredients required only by a few menu dishes.
        $ingredientMaster += [
            'cabbage' => ['Cabbage', 'kg'], 'carrot' => ['Carrot', 'kg'],
            'green_peas' => ['Green Peas', 'kg'], 'peanuts' => ['Peanuts', 'kg'],
            'garlic' => ['Garlic', 'kg'], 'chili_flakes' => ['Chili Flakes', 'kg'],
            'milk_powder' => ['Milk Powder', 'kg'], 'chocolate_syrup' => ['Chocolate Syrup', 'litre'],
        ];

        DB::transaction(function () use ($ingredientMaster, $recipes) {
            $masterNames = collect($ingredientMaster)->pluck(0)->map(fn ($name) => mb_strtolower($name));
            $existing = Ingredient::withTrashed()->get()->keyBy(fn ($ingredient) => mb_strtolower($ingredient->name));
            $missingRows = [];
            foreach ($ingredientMaster as $key => [$name, $unit]) {
                if (! $existing->has(mb_strtolower($name))) {
                    $missingRows[] = [
                        'name' => $name,
                        'unit' => $unit,
                        'is_active' => true,
                        'reorder_level' => 0,
                        'notes' => 'Added for standard estimated menu recipe portions; confirm against kitchen specs.',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }
            if ($missingRows !== []) {
                DB::table('ingredients')->insert($missingRows);
            }

            $ingredientIds = Ingredient::withTrashed()->get()->keyBy(fn ($ingredient) => mb_strtolower($ingredient->name));
            $idsByKey = [];
            foreach ($ingredientMaster as $key => [$name]) {
                $ingredient = $ingredientIds->get(mb_strtolower($name));
                if ($ingredient && $ingredient->trashed()) {
                    $ingredient->restore();
                }
                $idsByKey[$key] = $ingredient->id;
            }

            $items = FoodItem::all()->keyBy('name');
            $existingRecipeIds = RecipeItem::query()->select('food_item_id')->distinct()->pluck('food_item_id')->flip();
            $recipeRows = [];
            foreach ($recipes as $dish => $lines) {
                $item = $items->get($dish);
                if (! $item || $existingRecipeIds->has($item->id)) {
                    continue; // Preserve existing recipes; seed only empty menu items.
                }
                foreach ($lines as $ingredientKey => $quantity) {
                    $ingredientId = $idsByKey[$ingredientKey] ?? null;
                    if (! $ingredientId) {
                        throw new \RuntimeException("Missing ingredient master for {$ingredientKey}.");
                    }
                    $recipeRows[] = [
                        'food_item_id' => $item->id,
                        'ingredient_id' => $ingredientId,
                        'quantity' => $quantity,
                        'note' => 'Standard estimated quantity per serving; verify with kitchen recipe.',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }
            foreach (array_chunk($recipeRows, 300) as $chunk) {
                DB::table('recipe_items')->insert($chunk);
            }
        });
    }
}
