<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use League\Csv\Reader;
use App\Models\Property;

class PropertySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        //load the CSV document from a file path
        $csv = Reader::createFromPath('C:\Users\fer\Documents\real_state_api\properties_seeder.csv', 'r');

        $csv->setHeaderOffset(0);

        //returns all the records as
        $records = $csv->getRecords(); // an Iterator object containing arrays

        foreach ($records as $record) {

            Property::create([

                'title' => $record['title'],
                'description' => $record['description'],
                'full_address'=> $record['full_address'],
                'zip_code' => $record['zip_code'],
                'country' => $record['country'],
                'province_state' => $record['province_state'],
                'neighborhood' => $record['neighborhood'],
                'location'=> $record['location'],
                'price' => $record['price'],
                'user_id' => $record['user_id'],
                'unit_price' => $record['unit_price'] ?: null,
                'before_price_label' => $record['before_price_label'] ?: null,
                'after_price_label' => $record['after_price_label'] ?: null,
                'property_type' => $record['property_type'],
                'property_status' => $record['property_status'],
                'property_label' => $record['property_label'] ?: null,
                'size_sqft' => $record['size_sqft'] ?: null,
                'land_area_sqft' => $record['land_area_sqft'] ?: null,
                'property_id' => $record['property_id'],
                'rooms' => $record['rooms'],
                'bedrooms' => $record['bedrooms'],
                'bathrooms' => $record['bathrooms'],
                'garages' => $record['garages'] ?: null,
                'garage_size_sqft' => $record['garage_size_sqft'] ?: null,
                'year_built' => $record['year_built'] ?: null,
                'created_at' => $record['created_at'] ?: now(),
                'updated_at' => now(),

            ]);
        }
    }
}
