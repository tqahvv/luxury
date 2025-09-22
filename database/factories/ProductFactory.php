<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Category;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = $this->faker->randomElement([
            'Máy ảnh Canon EOS R50',
            'Máy ảnh kỹ thuật số Sony ZV-E10',
            'Máy ảnh Fujifilm Instax Mini Evo',
            'Máy ảnh kỹ thuật số Sony ZV-E10L',
            'Máy ảnh Fujifilm Instax Mini 12 chụp ảnh lấy liền',
            'Máy ảnh Canon EOS R100',
            'Điện thoại Nubia Z70 Ultra',
            'Điện thoại Meizu Mblu',
            'Điện thoại Nubia A36',
            'Điện thoại OPPO A55',
            'Điện thoại Meizu Mblu 21',
            'Điện thoại Itel P55 Plus NFC',
            'Tai nghe Bluetooth Apple AirPods 4',
            'Tai nghe Bluetooth Apple AirPods Pro 2',
            'Tai nghe Bluetooth chụp tai Sony WH-1000XM5',
            'Tai nghe Bluetooth chụp tai Sony WH-CH520',
            'Tai nghe chụp tai Gaming Hyperx Cloud 3n',
            'Tai nghe Bluetooth chụp tai JBL Tune 520BT',
            'iPad mini 7',
            'iPad Air 11 inch M3',
            'iPad A16',
            'iPad Air 13 inch M3',
            'iPad mini 7 2024',
            'iPad Pro M4 11 inch 5G',
        ]);
        return [
            'name' => ucfirst($name),
            'slug' => Str::slug($name) . '-' . $this->faker->unique()->numberBetween(1, 1000),
            'category_id' => Category::inRandomOrder()->first()->id,
            'description' => $this->faker->sentence(10),
            'price' => $this->faker->randomFloat(2, 1000000, 30000000),
            'stock' => $this->faker->numberBetween(0, 100),
            'status' => $this->faker->randomElement(['in_stock', 'out_of_stock']),
        ];
    }
}
