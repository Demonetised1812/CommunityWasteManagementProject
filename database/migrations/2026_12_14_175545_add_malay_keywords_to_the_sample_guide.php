<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Adds Malay keywords to the sample guide items already in a database, so the
 * guide answers questions asked in Bahasa Melayu. Items management has
 * renamed or added are left alone. New databases get these from the seeder.
 */
return new class extends Migration
{
    private const MALAY_KEYWORDS = [
        'Drink can' => 'tin minuman, tin aluminium, tin air, tin soda',
        'Food tin' => 'tin makanan, tin sardin, tin susu pekat, makanan dalam tin',
        'Aerosol can (empty)' => 'tin semburan, penyembur serangga, penyegar udara',
        'PET drink bottle' => 'botol plastik, botol air mineral, botol air',
        'Detergent / shampoo bottle' => 'botol syampu, botol sabun, pencuci pinggan, pelembut fabrik',
        'Plastic bag' => 'beg plastik, plastik beli-belah, pembalut plastik',
        'Polystyrene food box' => 'polistirena, bekas bungkus, kotak makanan, styrofoam',
        'Newspaper & magazines' => 'surat khabar, majalah, risalah, kertas',
        'Cardboard box' => 'kotak, kadbod, kotak bungkusan, kotak kasut',
        'Drink carton' => 'kotak susu, kotak jus, karton minuman',
        'Pizza box (greasy)' => 'kotak piza, kertas berminyak, kadbod kotor',
        'Glass bottle or jar' => 'balang, botol kaca, botol sos, balang jem',
        'Broken glass / mirror' => 'kaca pecah, cermin, kaca tingkap, gelas, seramik',
        'Used cooking oil' => 'minyak masak, minyak goreng, minyak terpakai',
        'Old phone or charger' => 'telefon, pengecas, kabel, elektronik, fon telinga',
        'Batteries' => 'bateri, bateri aa, bank kuasa, litium',
        'Food scraps' => 'sisa makanan, kulit sayur, sampah organik, lebihan makanan',
    ];

    public function up(): void
    {
        foreach (self::MALAY_KEYWORDS as $name => $keywords) {
            DB::table('guide_items')
                ->where('name', $name)
                ->where('keywords', 'not like', '%'.explode(',', $keywords)[0].'%')
                ->update(['keywords' => DB::raw("COALESCE(keywords, '') || ', ' || ".DB::getPdo()->quote($keywords))]);
        }
    }

    public function down(): void
    {
        // Keywords are harmless to keep.
    }
};
