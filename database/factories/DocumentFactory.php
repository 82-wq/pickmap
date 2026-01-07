<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Country;
use App\Models\Document;
use App\Models\State;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;

class DocumentFactory extends Factory
{

    protected $model = Document::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'category_id' => Category::factory(),
            'name' => $this->faker->name(),
            'en_name' => $this->faker->name(),
            'need_confirm_by_user' => rand(0,1),
            'is_for_user' => rand(0,1),
            'new_document_id' => NULL,
            'type' => new Sequence('image', 'video', 'audio', 'document'),
            'mimes' => $this->faker->mimeType(),
            'max_size' => rand(111111,999999),
            'description' => $this->faker->text(),
        ];
    }
}
