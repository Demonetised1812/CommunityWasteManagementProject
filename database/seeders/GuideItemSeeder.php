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
     * Keywords include Malay words, so the guide also answers in Bahasa Melayu.
     */
    public function run(): void
    {
        $items = [
            ['Drink can', 'metal', true, 'Yellow bin · Metals', 'Empty, give it a quick rinse and squash it flat.', 'aluminium can, soda can, tin can, beverage can, coke can, 100plus, tin minuman, tin aluminium, tin air, tin soda'],
            ['Food tin', 'metal', true, 'Yellow bin · Metals', 'Scrape out food, rinse, and fold the sharp lid inwards.', 'sardine tin, canned food, condensed milk can, steel can, tin makanan, tin sardin, tin susu pekat, makanan dalam tin'],
            ['Aerosol can (empty)', 'metal', true, 'Yellow bin · Metals', 'Only when completely empty. Do not pierce or crush.', 'spray can, insect spray, air freshener, tin semburan, penyembur serangga, penyegar udara'],
            ['PET drink bottle', 'plastic', true, 'Orange bin · Plastics', 'Empty, rinse, remove the cap and crush to save space.', 'plastic bottle, mineral water bottle, soft drink bottle, pet bottle, botol plastik, botol air mineral, botol air'],
            ['Detergent / shampoo bottle', 'plastic', true, 'Orange bin · Plastics', 'Rinse out soap residue. Caps can stay on.', 'hdpe, shampoo, dishwashing liquid, softener bottle, botol syampu, botol sabun, pencuci pinggan, pelembut fabrik'],
            ['Plastic bag', 'plastic', false, 'General waste', 'Not collected at Desa Mentari — reuse it or return it to supermarket collection points.', 'shopping bag, grocery bag, plastic film, wrapper, beg plastik, plastik beli-belah, pembalut plastik'],
            ['Polystyrene food box', 'plastic', false, 'General waste', 'Not recyclable through our partner. Please avoid when buying takeaway.', 'styrofoam, polystyrene, takeaway box, food container, polistirena, bekas bungkus, kotak makanan, styrofoam'],
            ['Newspaper & magazines', 'paper', true, 'Blue bin · Paper', 'Keep dry. Stack and tie with string.', 'newspaper, magazine, flyers, paper, surat khabar, majalah, risalah, kertas'],
            ['Cardboard box', 'paper', true, 'Blue bin · Paper', 'Flatten, remove tape and keep dry.', 'carton, delivery box, parcel box, shoe box, kotak, kadbod, kotak bungkusan, kotak kasut'],
            ['Drink carton', 'paper', true, 'Blue bin · Paper', 'Empty, rinse, flatten. Straw goes in general waste.', 'milk carton, juice box, tetra pak, kotak susu, kotak jus, karton minuman'],
            ['Pizza box (greasy)', 'paper', false, 'General waste', 'Greasy or food-stained paper cannot be recycled. Tear off clean parts for the blue bin.', 'oily paper, food stained cardboard, kotak piza, kertas berminyak, kadbod kotor'],
            ['Glass bottle or jar', 'glass', true, 'Green bin · Glass', 'Rinse, remove lids. Do not include broken window glass or mirrors.', 'jam jar, sauce bottle, glass bottle, balang, botol kaca, botol sos, balang jem'],
            ['Broken glass / mirror', 'glass', false, 'General waste', 'Wrap safely in newspaper and label "glass" before disposal.', 'window glass, mirror, drinking glass, ceramic, kaca pecah, cermin, kaca tingkap, gelas, seramik'],
            ['Used cooking oil', 'cooking_oil', true, 'Drop-off point · Oil drum', 'Cool, strain and pour into a sealed plastic bottle.', 'cooking oil, frying oil, minyak masak, minyak masak, minyak goreng, minyak terpakai'],
            ['Old phone or charger', 'e_waste', true, 'Drop-off point · E-waste box', 'Remove batteries where possible and wipe personal data from devices.', 'mobile phone, cable, charger, electronics, earphones, telefon, pengecas, kabel, elektronik, fon telinga'],
            ['Batteries', 'e_waste', true, 'Drop-off point · E-waste box', 'Tape the terminals of lithium batteries before drop-off.', 'aa battery, aaa battery, power bank, lithium, bateri, bateri aa, bank kuasa, litium'],
            ['Food scraps', 'paper', false, 'General waste (or home compost)', 'Not collected for recycling. Consider composting at home.', 'leftovers, vegetable peel, organic waste, sisa makanan, kulit sayur, sampah organik, lebihan makanan'],
        ];

        foreach ($items as [$name, $material, $accepted, $bin, $preparation, $keywords]) {
            GuideItem::create(compact('name', 'material', 'accepted', 'bin', 'preparation', 'keywords'));
        }
    }
}
