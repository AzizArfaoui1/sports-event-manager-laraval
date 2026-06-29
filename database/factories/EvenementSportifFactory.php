<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class EvenementSportifFactory extends Factory
{
public function definition()
{
return [
'nom' => $this->faker->sentence(),
'description' => $this->faker->words(2,true),
'lieu'=> $this->faker->state(),
'poster' => $this->faker->imageUrl(360, 360, true),
'dateDebut' => $this->faker->date(),
'dateFin' => $this->faker->date(),
];
}
}
