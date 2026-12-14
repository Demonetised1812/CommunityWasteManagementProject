<?php

namespace Database\Seeders;

use App\Models\GuideItem;
use Illuminate\Database\Seeder;

class GuideItemSeeder extends Seeder
{
    /**
     * Seed the SAMPLE accepted-materials list for the Desa Mentari collection.
     *
     * The list is editable by management in the app and stays labelled as a
     * sample until it has been agreed with the recycling partner.
     */
    public function run(): void
    {
        $items = [
            ['Drink can', 'metal', true, 'Yellow bin · Metals', 'Empty, give it a quick rinse and squash it flat.', 'aluminium can, soda can, tin can, beverage can, coke can, 100plus'],
            ['Food tin', 'metal', true, 'Yellow bin · Metals', 'Scrape out food, rinse, and fold the sharp lid inwards.', 'sardine tin, canned food, condensed milk can, steel can'],
            ['Aerosol can (empty)', 'metal', true, 'Yellow bin · Metals', 'Only when completely empty. Do not pierce or crush.', 'spray can, insect spray, air freshener'],
            ['PET drink bottle', 'plastic', true, 'Orange bin · Plastics', 'Empty, rinse, remove the cap and crush to save space.', 'plastic bottle, mineral water bottle, soft drink bottle, pet bottle'],
            ['Detergent / shampoo bottle', 'plastic', true, 'Orange bin · Plastics', 'Rinse out soap residue. Caps can stay on.', 'hdpe, shampoo, dishwashing liquid, softener bottle'],
            ['Plastic bag', 'plastic', false, 'General waste', 'Not collected at Desa Mentari — reuse it or return it to supermarket collection points.', 'shopping bag, grocery bag, plastic film, wrapper'],
            ['Polystyrene food box', 'plastic', false, 'General waste', 'Not recyclable through our partner. Please avoid when buying takeaway.', 'styrofoam, polystyrene, takeaway box, food container'],
            ['Newspaper & magazines', 'paper', true, 'Blue bin · Paper', 'Keep dry. Stack and tie with string.', 'newspaper, magazine, flyers, paper'],
            ['Cardboard box', 'paper', true, 'Blue bin · Paper', 'Flatten, remove tape and keep dry.', 'carton, delivery box, parcel box, shoe box'],
            ['Drink carton', 'paper', true, 'Blue bin · Paper', 'Empty, rinse, flatten. Straw goes in general waste.', 'milk carton, juice box, tetra pak'],
            ['Pizza box (greasy)', 'paper', false, 'General waste', 'Greasy or food-stained paper cannot be recycled. Tear off clean parts for the blue bin.', 'oily paper, food stained cardboard'],
            ['Glass bottle or jar', 'glass', true, 'Green bin · Glass', 'Rinse, remove lids. Do not include broken window glass or mirrors.', 'jam jar, sauce bottle, glass bottle'],
            ['Broken glass / mirror', 'glass', false, 'General waste', 'Wrap safely in newspaper and label "glass" before disposal.', 'window glass, mirror, drinking glass, ceramic'],
            ['Used cooking oil', 'cooking_oil', true, 'Drop-off point · Oil drum', 'Cool, strain and pour into a sealed plastic bottle.', 'cooking oil, frying oil, minyak masak'],
            ['Old phone or charger', 'e_waste', true, 'Drop-off point · E-waste box', 'Remove batteries where possible and wipe personal data from devices.', 'mobile phone, cable, charger, electronics, earphones'],
            ['Batteries', 'e_waste', true, 'Drop-off point · E-waste box', 'Tape the terminals of lithium batteries before drop-off.', 'aa battery, aaa battery, power bank, lithium'],
            ['Food scraps', 'paper', false, 'General waste (or home compost)', 'Not collected for recycling. Consider composting at home.', 'leftovers, vegetable peel, organic waste'],
        ];

        foreach ($items as [$name, $material, $accepted, $bin, $preparation, $keywords]) {
            GuideItem::create(compact('name', 'material', 'accepted', 'bin', 'preparation', 'keywords'));
        }
    }
}
