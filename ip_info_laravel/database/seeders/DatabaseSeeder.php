<?php

namespace Database\Seeders;

use App\Models\Commodity;
use App\Models\CommodityType;
use App\Models\Vendor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $vendorIntel = Vendor::factory()->create(['name' => 'Intel']);
        $vendorAmd = Vendor::factory()->create(['name' => 'AMD']);
        $vendorAsus = Vendor::factory()->create(['name' => 'ASUS']);
        $vendorGigabyte = Vendor::factory()->create(['name' => 'Gigabyte']);
        $vendorMicrosoft = Vendor::factory()->create(['name' => 'Microsoft']);
        $vendorSony = Vendor::factory()->create(['name' => 'Sony']);
        $vendorApple = Vendor::factory()->create(['name' => 'Apple']);
        $vendorMotorola = Vendor::factory()->create(['name' => 'Motorola']);

        $typeMotherboard = CommodityType::factory()->create(['type' => 'Motherboard']);
        $typeRam = CommodityType::factory()->create(['type' => 'RAM Memory']);
        $typeHdd = CommodityType::factory()->create(['type' => 'HDD']);
        $typeCpu = CommodityType::factory()->create(['type' => 'CPU']);
        $typeGpu = CommodityType::factory()->create(['type' => 'GPU']);
        $typePsu = CommodityType::factory()->create(['type' => 'PSU']);
        $typeConsole = CommodityType::factory()->create(['type' => 'Console']);
        $typeMobile = CommodityType::factory()->create(['type' => 'Mobile']);

// GPU and CPU FACTORIES
        Commodity::factory()->count(3)->sequence(
            ['model' => 'Ryzen 5 5600X'],
            ['model' => 'Ryzen 7 5800X'],
            ['model' => 'Ryzen 9 5900X'],
        )->create(['vendor_id' => $vendorAmd->id, 'commodity_type_id' => $typeCpu->id]);

        Commodity::factory()->count(3)->sequence(
            ['model' => 'RX 6600'],
            ['model' => 'RX 6700 XT'],
            ['model' => 'RX 6800 XT'],
        )->create(['vendor_id' => $vendorAmd->id, 'commodity_type_id' => $typeGpu->id]);

        Commodity::factory()->count(3)->sequence(
            ['model' => 'Core i5-12400'],
            ['model' => 'Core i7-12700K'],
            ['model' => 'Core i9-12900K'],
        )->create(['vendor_id' => $vendorIntel->id, 'commodity_type_id' => $typeCpu->id]);

        Commodity::factory()->count(3)->sequence(
            ['model' => 'Arc A380'],
            ['model' => 'Arc A580'],
            ['model' => 'Arc A770'],
        )->create(['vendor_id' => $vendorIntel->id, 'commodity_type_id' => $typeGpu->id]);



// HDD - MOTHERBOARD - RAM - PSU (ASUS)
        Commodity::factory()->count(3)->sequence(
            ['model' => 'ASUS HDD 1TB'],
            ['model' => 'ASUS HDD 2TB'],
            ['model' => 'ASUS HDD 4TB'],
        )->create(['vendor_id' => $vendorAsus->id, 'commodity_type_id' => $typeHdd->id]);

        Commodity::factory()->count(3)->sequence(
            ['model' => 'ASUS ROG Strix B550-F'],
            ['model' => 'ASUS TUF Gaming X570'],
            ['model' => 'ASUS Prime Z690-P'],
        )->create(['vendor_id' => $vendorAsus->id, 'commodity_type_id' => $typeMotherboard->id]);

        Commodity::factory()->count(3)->sequence(
            ['model' => 'ASUS ROG Strix DDR4 8GB'],
            ['model' => 'ASUS ROG Strix DDR4 16GB'],
            ['model' => 'ASUS ROG Strix DDR5 32GB'],
        )->create(['vendor_id' => $vendorAsus->id, 'commodity_type_id' => $typeRam->id]);

        Commodity::factory()->count(3)->sequence(
            ['model' => 'ASUS ROG Thor 650W'],
            ['model' => 'ASUS ROG Thor 850W'],
            ['model' => 'ASUS ROG Loki 1000W'],
        )->create(['vendor_id' => $vendorAsus->id, 'commodity_type_id' => $typePsu->id]);



// HDD - MOTHERBOARD - RAM - PSU (GIGABYTE)
        Commodity::factory()->count(3)->sequence(
            ['model' => 'Gigabyte HDD 1TB'],
            ['model' => 'Gigabyte HDD 2TB'],
            ['model' => 'Gigabyte HDD 4TB'],
        )->create(['vendor_id' => $vendorGigabyte->id, 'commodity_type_id' => $typeHdd->id]);

        Commodity::factory()->count(3)->sequence(
            ['model' => 'Gigabyte B550 AORUS Elite'],
            ['model' => 'Gigabyte Z490 AORUS Ultra'],
            ['model' => 'Gigabyte X570 AORUS Master'],
        )->create(['vendor_id' => $vendorGigabyte->id, 'commodity_type_id' => $typeMotherboard->id]);

        Commodity::factory()->count(3)->sequence(
            ['model' => 'Gigabyte DDR4 8GB 3200MHz'],
            ['model' => 'Gigabyte DDR4 16GB 3600MHz'],
            ['model' => 'Gigabyte DDR5 32GB 4800MHz'],
        )->create(['vendor_id' => $vendorGigabyte->id, 'commodity_type_id' => $typeRam->id]);

        Commodity::factory()->count(3)->sequence(
            ['model' => 'Gigabyte P650B 650W'],
            ['model' => 'Gigabyte P750GM 750W'],
            ['model' => 'Gigabyte UD1000GM 1000W'],
        )->create(['vendor_id' => $vendorGigabyte->id, 'commodity_type_id' => $typePsu->id]);



// CONSOLES
        Commodity::factory()->count(2)->sequence(
            ['model' => 'Xbox Series S'],
            ['model' => 'Xbox Series X'],
        )->create(['vendor_id' => $vendorMicrosoft->id, 'commodity_type_id' => $typeConsole->id]);

        Commodity::factory()->count(2)->sequence(
            ['model' => 'PlayStation 4'],
            ['model' => 'PlayStation 5'],
        )->create(['vendor_id' => $vendorSony->id, 'commodity_type_id' => $typeConsole->id]);



// MOBILES
        Commodity::factory()->count(2)->sequence(
            ['model' => 'Moto G84'],
            ['model' => 'Motorola Edge 40'],
        )->create(['vendor_id' => $vendorMotorola->id, 'commodity_type_id' => $typeMobile->id]);

        Commodity::factory()->count(2)->sequence(
            ['model' => 'iPhone 15'],
            ['model' => 'iPhone 15 Pro Max'],
        )->create(['vendor_id' => $vendorApple->id, 'commodity_type_id' => $typeMobile->id]);
    }
}
