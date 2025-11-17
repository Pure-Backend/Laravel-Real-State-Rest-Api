<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use League\Csv\Reader;
use App\Models\PropertyImage;

class PropertyImageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        //load the CSV document from a file path
        $csv = Reader::createFromPath('C:\Users\fer\Documents\real_state_api\property_images.csv', 'r');

        $csv->setHeaderOffset(0);

        //returns all the records as
        $records = $csv->getRecords(); // an Iterator object containing arrays

        foreach ($records as $record) {

            PropertyImage::create([

                'property_id' => $record['property_id'],
                'path'        => $record['path'],
                'created_at'  => $record['created_at'] ?: now(),
                'updated_at'  => $record['updated_at'] ?: now(),

            ]);
        }

    }
}
