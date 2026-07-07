<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CushionSeeder extends Seeder
{
    public function run(): void
    {
        $cushions = [
            // Glad2Glow
            ['id_admin'=>'1','nama_product'=>'Glad2Glow','jenis'=>'Perfect Cover','nama_shade'=>'00. Affogato','skintone'=>'fair','undertone'=>'cool'],
            ['id_admin'=>'1','nama_product'=>'Glad2Glow','jenis'=>'Perfect Cover','nama_shade'=>'01. Butter Cream','skintone'=> 'light','undertone'=>'cool'],
            ['id_admin'=>'1','nama_product'=>'Glad2Glow','jenis'=>'Perfect Cover','nama_shade'=>'02. Pralline','skintone'=>'light','undertone'=>'neutral'],
            ['id_admin'=>'1','nama_product'=>'Glad2Glow','jenis'=>'Perfect Cover','nama_shade'=>'03. Custard','skintone'=>'light medium','undertone'=>'neutral'],
            ['id_admin'=>'1','nama_product'=>'Glad2Glow','jenis'=>'Perfect Cover','nama_shade'=>'04. Ginger','skintone'=>'dark','undertone'=>'neutral'],
            ['id_admin'=>'1','nama_product'=>'Glad2Glow','jenis'=>'Perfect Cover','nama_shade'=>'05. Cinnamon','skintone'=>'dark','undertone'=>'warm'],
            //OMG
            ['id_admin'=>'1','nama_product'=>'OMG','jenis'=>'OMG Coverlast Cushion','nama_shade'=>'13C Ivory','skintone'=>'fair','undertone'=>'cool'],
            ['id_admin'=>'1','nama_product'=>'OMG','jenis'=>'OMG Coverlast Cushion','nama_shade'=>'32N Natural','skintone'=>'light medium','undertone'=>'neutral'],
            ['id_admin'=>'1','nama_product'=>'OMG','jenis'=>'OMG Coverlast Cushion','nama_shade'=>'21W Light','skintone'=>'light ','undertone'=>'warm'],
            ['id_admin'=>'1','nama_product'=>'OMG','jenis'=>'OMG Coverlast Cushion','nama_shade'=>'20N Vanilla','skintone'=>'fair','undertone'=>'neutral'],
            ['id_admin'=>'1','nama_product'=>'OMG','jenis'=>'OMG Coverlast Cushion','nama_shade'=>'31W Beige','skintone'=>'light medium','undertone'=>'warm'],
            ['id_admin'=>'1','nama_product'=>'OMG','jenis'=>'OMG Coverlast Cushion','nama_shade'=>'33W Almond','skintone'=>'dark','undertone'=>'warm'],
            ['id_admin'=>'1','nama_product'=>'OMG','jenis'=>'OMG Coverlast Cushion','nama_shade'=>'41W Sand','skintone'=>'dark','undertone'=>'cool'],
            ['id_admin'=>'1','nama_product'=>'OMG','jenis'=>'OMG Coverlast Cushion','nama_shade'=>'50N Crème','skintone'=>'dark','undertone'=>'neutral'],
            //dazzleme
            ['id_admin'=>'1','nama_product'=>'Dazzle Me','jenis'=>'Beter Than Filter Maxnificent Essence Cushion','nama_shade'=>'C01 Fair Porcelain','skintone'=>'fair','undertone'=>'cool'],
            ['id_admin'=>'1','nama_product'=>'Dazzle Me','jenis'=>'Beter Than Filter Maxnificent Essence Cushion','nama_shade'=>'N03 Wheat Beige','skintone'=>'light','undertone'=>'neutral'],
            ['id_admin'=>'1','nama_product'=>'Dazzle Me','jenis'=>'Beter Than Filter Maxnificent Essence Cushion','nama_shade'=>'N04 Medium Fawn','skintone'=>'light medium','undertone'=>'warm'],
            ['id_admin'=>'1','nama_product'=>'Dazzle Me','jenis'=>'Beter Than Filter Maxnificent Essence Cushion','nama_shade'=>'W05 Toffee Tan','skintone'=>'dark','undertone'=>'neutral'],
            ['id_admin'=>'1','nama_product'=>'Dazzle Me','jenis'=>'Beter Than Filter Maxnificent Essence Cushion','nama_shade'=>'W06 Deep Espresso','skintone'=>'dark','undertone'=>'warm'],
            ['id_admin'=>'1','nama_product'=>'Dazzle Me','jenis'=>'Beter Than Filter Maxnificent Essence Cushion','nama_shade'=>'C02 Light Crème','skintone'=>'fair','undertone'=>'neutral'],
            //glowshopy
            ['id_admin'=>'1','nama_product'=>'Glowshopy','jenis'=>'Cover Fit Serum Cushion','nama_shade'=>'Birch','skintone'=>'fair','undertone'=>'cool'],
            ['id_admin'=>'1','nama_product'=>'Glowshopy','jenis'=>'Cover Fit Serum Cushion','nama_shade'=>'Maple','skintone'=>'light','undertone'=>'neutral'],
            ['id_admin'=>'1','nama_product'=>'Glowshopy','jenis'=>'Cover Fit Serum Cushion','nama_shade'=>'Pine','skintone'=>'light medium','undertone'=>'warm'],
            ['id_admin'=>'1','nama_product'=>'Glowshopy','jenis'=>'Cover Fit Serum Cushion','nama_shade'=>'Cedar','skintone'=>'dark','undertone'=>'neutral'],
            ['id_admin'=>'1','nama_product'=>'Glowshopy','jenis'=>'Cover Fit Serum Cushion','nama_shade'=>'Oak','skintone'=>'dark','undertone'=>'warm'],
            //emina
            ['id_admin'=>'1','nama_product'=>'Emina','jenis'=>'3in1 Skincare Matte Cushion ','nama_shade'=>'C01 Frost','skintone'=>'fair','undertone'=>'cool'],
            ['id_admin'=>'1','nama_product'=>'Emina','jenis'=>'3in1 Skincare Matte Cushion ','nama_shade'=>'N01 Beam','skintone'=>'fair','undertone'=>'neutral'],
            ['id_admin'=>'1','nama_product'=>'Emina','jenis'=>'3in1 Skincare Matte Cushion ','nama_shade'=>'W02 Buff','skintone'=>'fair','undertone'=>'warm'],
            ['id_admin'=>'1','nama_product'=>'Emina','jenis'=>'3in1 Skincare Matte Cushion ','nama_shade'=>'N02 Amber','skintone'=>'light','undertone'=>'neutral'],
            ['id_admin'=>'1','nama_product'=>'Emina','jenis'=>'3in1 Skincare Matte Cushion ','nama_shade'=>'W03 Maple','skintone'=>'light medium','undertone'=>'warm'],
            ['id_admin'=>'1','nama_product'=>'Emina','jenis'=>'3in1 Skincare Matte Cushion ','nama_shade'=>'N03 Crème','skintone'=>'dark','undertone'=>'neutral'],
            ['id_admin'=>'1','nama_product'=>'Emina','jenis'=>'3in1 Skincare Matte Cushion ','nama_shade'=>'C33 Chai','skintone'=>'dark','undertone'=>'cool'],
            ['id_admin'=>'1','nama_product'=>'Emina','jenis'=>'3in1 Skincare Matte Cushion ','nama_shade'=>'W04 Dune','skintone'=>'dark','undertone'=>'warm'],
            //pixy
            ['id_admin'=>'1','nama_product'=>'Pixy','jenis'=>'Airy Serum Cushion Glow','nama_shade'=>'C12 Fair Ivory','skintone'=>'fair','undertone'=>'cool'],
            ['id_admin'=>'1','nama_product'=>'Pixy','jenis'=>'Airy Serum Cushion Glow','nama_shade'=>'N23 Light Beige','skintone'=>'light medium','undertone'=>'neutral'],
            ['id_admin'=>'1','nama_product'=>'Pixy','jenis'=>'Airy Serum Cushion Glow','nama_shade'=>'N30 Neutral Beige','skintone'=>'light','undertone'=>'cool'],
            ['id_admin'=>'1','nama_product'=>'Pixy','jenis'=>'Airy Serum Cushion Glow','nama_shade'=>'N43 Medium Beige','skintone'=>'dark','undertone'=>'neutral'],
            ['id_admin'=>'1','nama_product'=>'Pixy','jenis'=>'Airy Serum Cushion Glow','nama_shade'=>'W44 Medium Warm','skintone'=>'dark','undertone'=>'warm'],
            //goute
            ['id_admin'=>'1','nama_product'=>'Goute','jenis'=>'Satin Stay Airy Perfection','nama_shade'=>'01 Grand Louvre  ','skintone'=>'fair','undertone'=>'warm'],
            ['id_admin'=>'1','nama_product'=>'Goute','jenis'=>'Satin Stay Airy Perfection','nama_shade'=>'02 Royal Palais','skintone'=>'light','undertone'=>'cool'],
            ['id_admin'=>'1','nama_product'=>'Goute','jenis'=>'Satin Stay Airy Perfection','nama_shade'=>'03 Musee Picasso','skintone'=>'light medium','undertone'=>'cool'],
            ['id_admin'=>'1','nama_product'=>'Goute','jenis'=>'Satin Stay Airy Perfection','nama_shade'=>'04 Ritz Grande','skintone'=>'dark','undertone'=>'warm'],
            //skintific
            ['id_admin'=>'1','nama_product'=>'Skintific','jenis'=>'Cover All perfect Cushion','nama_shade'=>'01 Vanilla','skintone'=>'light','undertone'=>'neutral'],
            ['id_admin'=>'1','nama_product'=>'Skintific','jenis'=>'Cover All perfect Cushion','nama_shade'=>'02 Ivory','skintone'=>'light medium','undertone'=>'neutral'],
            ['id_admin'=>'1','nama_product'=>'Skintific','jenis'=>'Cover All perfect Cushion','nama_shade'=>'02N Natural Ivory','skintone'=>'light medium','undertone'=>'neutral'],
            ['id_admin'=>'1','nama_product'=>'Skintific','jenis'=>'Cover All perfect Cushion','nama_shade'=>'03 Petal','skintone'=>'light medium','undertone'=>'neutral'],
            ['id_admin'=>'1','nama_product'=>'Skintific','jenis'=>'Cover All perfect Cushion','nama_shade'=>'03W Warm Almond','skintone'=>'light medium','undertone'=>'warm'],
            ['id_admin'=>'1','nama_product'=>'Skintific','jenis'=>'Cover All perfect Cushion','nama_shade'=>'03A Almond','skintone'=>'light medium','undertone'=>'warm'],
            ['id_admin'=>'1','nama_product'=>'Skintific','jenis'=>'Cover All perfect Cushion','nama_shade'=>'04 Beige','skintone'=>'dark','undertone'=>'neutral'],
            ['id_admin'=>'1','nama_product'=>'Skintific','jenis'=>'Cover All perfect Cushion','nama_shade'=>'05 Sand','skintone'=>'dark','undertone'=>'warm'],
            ['id_admin'=>'1','nama_product'=>'Skintific','jenis'=>'Cover All perfect Cushion','nama_shade'=>'06 Honey','skintone'=>'dark','undertone'=>'cool'],
            //seamakeup
            ['id_admin'=>'1','nama_product'=>'Sea Makeup','jenis'=>'Fix And Flawless Silk Cushion','nama_shade'=>'Fiona','skintone'=>'light','undertone'=>'cool'],
            ['id_admin'=>'1','nama_product'=>'Sea Makeup','jenis'=>'Fix And Flawless Silk Cushion','nama_shade'=>'Mary','skintone'=>'light','undertone'=>'neutral'],
            ['id_admin'=>'1','nama_product'=>'Sea Makeup','jenis'=>'Fix And Flawless Silk Cushion','nama_shade'=>'Blair','skintone'=>'light medium','undertone'=>'cool'],
            ['id_admin'=>'1','nama_product'=>'Sea Makeup','jenis'=>'Fix And Flawless Silk Cushion','nama_shade'=>'Ivy','skintone'=>'light medium','undertone'=>'neutral'],
            ['id_admin'=>'1','nama_product'=>'Sea Makeup','jenis'=>'Fix And Flawless Silk Cushion','nama_shade'=>'Lyla','skintone'=>'light medium','undertone'=>'cool'],
            ['id_admin'=>'1','nama_product'=>'Sea Makeup','jenis'=>'Fix And Flawless Silk Cushion','nama_shade'=>'Hazel','skintone'=>'light medium','undertone'=>'neutral'],
            ['id_admin'=>'1','nama_product'=>'Sea Makeup','jenis'=>'Fix And Flawless Silk Cushion','nama_shade'=>'Cecil','skintone'=>'light medium','undertone'=>'warm'],
            ['id_admin'=>'1','nama_product'=>'Sea Makeup','jenis'=>'Fix And Flawless Silk Cushion','nama_shade'=>'Tiana','skintone'=>'dark','undertone'=>'warm'],
            ['id_admin'=>'1','nama_product'=>'Sea Makeup','jenis'=>'Fix And Flawless Silk Cushion','nama_shade'=>'Fawn','skintone'=>'dark','undertone'=>'neutral'],
            ['id_admin'=>'1','nama_product'=>'Sea Makeup','jenis'=>'Fix And Flawless Silk Cushion','nama_shade'=>'Gwen','skintone'=>'dark','undertone'=>'warm'],
            //wardah
            ['id_admin'=>'1','nama_product'=>'Wardah Colorfit','jenis'=>'5D Blur Cloud Cushion','nama_shade'=>'21C Shell','skintone'=>'fair','undertone'=>'cool'],
            ['id_admin'=>'1','nama_product'=>'Wardah Colorfit','jenis'=>'5D Blur Cloud Cushion','nama_shade'=>'22N Light Ivory','skintone'=>'light','undertone'=>'neutral'],
            ['id_admin'=>'1','nama_product'=>'Wardah Colorfit','jenis'=>'5D Blur Cloud Cushion','nama_shade'=>'21W Linen','skintone'=>'light','undertone'=>'warm'],
            ['id_admin'=>'1','nama_product'=>'Wardah Colorfit','jenis'=>'5D Blur Cloud Cushion','nama_shade'=>'23W Warm Ivory','skintone'=>'light','undertone'=>'warm'],
            ['id_admin'=>'1','nama_product'=>'Wardah Colorfit','jenis'=>'5D Blur Cloud Cushion','nama_shade'=>'32N Neutral Beige','skintone'=>'light medium','undertone'=>'neutral'],
            ['id_admin'=>'1','nama_product'=>'Wardah Colorfit','jenis'=>'5D Blur Cloud Cushion','nama_shade'=>'33W Olive Beige','skintone'=>'light medium','undertone'=>'warm'],
            ['id_admin'=>'1','nama_product'=>'Wardah Colorfit','jenis'=>'5D Blur Cloud Cushion','nama_shade'=>'31W Warm Beige','skintone'=>'dark','undertone'=>'warm'],
            ['id_admin'=>'1','nama_product'=>'Wardah Colorfit','jenis'=>'5D Blur Cloud Cushion','nama_shade'=>'42N Neutral Sand','skintone'=>'dark','undertone'=>'neutral'],
        ];


        foreach ($cushions as $cushion) {
            DB::table('cushions')->insert([
                ...$cushion,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
