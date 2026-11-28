<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(Munki_facts_model::class, function (Faker\Generator $faker) {
    $facts = [
        ['key' => 'architecture', 'value' => $faker->randomElement(['arm64', 'x86_64'])],
        ['key' => 'os_vers', 'value' => $faker->randomElement(['14.7', '15.2', '15.3'])],
        ['key' => 'machine_model', 'value' => $faker->randomElement(['Mac15,6', 'Mac14,2', 'MacBookPro18,1'])],
        ['key' => 'ipv4_address', 'value' => '10.0.' . $faker->numberBetween(0, 255) . '.' . $faker->numberBetween(2, 254)],
        ['key' => 'hostname', 'value' => 'demo-mac.local'],
        ['key' => 'serial_number', 'value' => 'DEMO' . strtoupper($faker->bothify('########'))],
        ['key' => 'munki_version', 'value' => $faker->numerify('#.#.#'),],
        ['key' => 'site', 'value' => $faker->randomElement(['HQ', 'Remote', 'Lab'])],
    ];
    $f = $faker->randomElement($facts);

    return [
        'fact_key' => $f['key'],
        'fact_value' => $f['value'],
    ];
});
