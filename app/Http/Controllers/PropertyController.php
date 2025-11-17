<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

use function Pest\Laravel\json;

class PropertyController extends Controller
{
    #[OA\Get(
        path: "/properties",
        summary: "Get list of properties",
        description: "Returns a list of properties. You can filter results by status, type, location, price range, size range, and other attributes.",
        tags: ["Properties"],
        parameters: [
            new OA\Parameter(name: "status", in: "query", required: false, schema: new OA\Schema(type: "string"), description: "Filter by property status (e.g. for sale, rented)"),
            new OA\Parameter(name: "location", in: "query", required: false, schema: new OA\Schema(type: "string"), description: "Filter by property location"),
            new OA\Parameter(name: "type", in: "query", required: false, schema: new OA\Schema(type: "string"), description: "Filter by property type (e.g. apartment, house)"),
            new OA\Parameter(name: "rooms", in: "query", required: false, schema: new OA\Schema(type: "integer"), description: "Filter by number of rooms"),
            new OA\Parameter(name: "bathrooms", in: "query", required: false, schema: new OA\Schema(type: "integer"), description: "Filter by number of bathrooms"),
            new OA\Parameter(name: "price_min", in: "query", required: false, schema: new OA\Schema(type: "number"), description: "Minimum price"),
            new OA\Parameter(name: "price_max", in: "query", required: false, schema: new OA\Schema(type: "number"), description: "Maximum price"),
            new OA\Parameter(name: "size_min", in: "query", required: false, schema: new OA\Schema(type: "integer"), description: "Minimum property size in square feet"),
            new OA\Parameter(name: "size_max", in: "query", required: false, schema: new OA\Schema(type: "integer"), description: "Maximum property size in square feet")
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "List of properties retrieved successfully",
                content: new OA\JsonContent(
                    type: "array",
                    items: new OA\Items(
                        properties: [
                            new OA\Property(property: "id", type: "integer", example: 1),
                            new OA\Property(property: "title", type: "string", example: "Modern Apartment in Downtown"),
                            new OA\Property(property: "price", type: "number", example: 250000),
                            new OA\Property(property: "images", type: "array", items: new OA\Items(type: "string", example: "/storage/images/house1.jpg"))
                        ]
                    )
                )
            )
        ]
    )]

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        
        //retrieving Properties Collection
        $properties = Property::with('images')->get();

        //Retrieving url from images
        $properties->transform(function ($property) {

            $property->images->transform(function ($image) {

                $url = Storage::url($image->path);

                return $url;

            });

            return $property;

        });

        if ($request->query()) {
            
            //filters
            $query = Property::query();

            if ($request->filled('status')) {
                
                $query->where('property_status', $request->status);

            }

            if ($request->filled('location')) {
                
                $query->where('location', $request->location);

            }

            if ($request->filled('type')) {
                
                $query->where('property_type', $request->type);

            }

            if ($request->filled('rooms')) {
                
                $query->where('rooms', $request->rooms);

            }

            if ($request->filled('bathrooms')) {
                
                $query->where('bathrooms', $request->bathrooms);

            }

            if ($request->filled('price_min') && $request->filled('price_max')) {
                
                $query->whereBetween('price', [$request->price_min, $request->price_max]);

            }

            if ($request->filled('size_min') && $request->filled('size_max')) {
                
                $query->whereBetween('size_sqft', [$request->size_min, $request->size_max]);

            }

            //Get the fill query
            $properties = $query->get();
            

        }

        return response()->json($properties);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    #[OA\Post(
        path: "/properties",
        summary: "Create a new property",
        description: "Stores a new property record along with its uploaded images. Requires authentication.",
        security: [["sanctum" => []]],
        tags: ["Properties"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: "multipart/form-data",
                schema: new OA\Schema(
                    required: ["title", "full_address", "zip_code", "country", "province_state", "price", "property_type", "property_status"],
                    properties: [
                        new OA\Property(property: "title", type: "string", example: "Beautiful Family Home"),
                        new OA\Property(property: "description", type: "string", example: "Spacious home with modern design."),
                        new OA\Property(property: "price", type: "number", example: 300000),
                        new OA\Property(property: "property_type", type: "string", example: "house"),
                        new OA\Property(property: "property_status", type: "string", example: "for sale"),
                        new OA\Property(property: "rooms", type: "integer", example: 3),
                        new OA\Property(property: "bathrooms", type: "integer", example: 2),
                        new OA\Property(property: "images[]", type: "array", items: new OA\Items(type: "string", format: "binary"))
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(response: 201, description: "Property created successfully", content: new OA\JsonContent(properties: [new OA\Property(property: "message", type: "string", example: "property created successfully")])),
            new OA\Response(response: 422, description: "Validation error")
        ]
    )]

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {

        //Validations
        $validated = $request->validate([

            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'full_address' => 'required|string|max:255',
            'zip_code' => 'required|string|max:20',
            'country' => 'required|string|max:100',
            'province_state' => 'required|string|max:100',
            'neighborhood' => 'string|max:100',
            'location' => 'string|max:255',
            'price' => 'required|numeric|min:0',
            'unit_price' => 'nullable|numeric|min:0',
            'before_price_label' => 'nullable|string|max:50',
            'after_price_label' => 'nullable|string|max:50',
            'property_type' => 'required|string|max:50',
            'property_status' => 'required|string|max:50',
            'property_label' => 'nullable|string|max:50',
            'size_sqft' => 'nullable|integer',
            'land_area_sqft' => 'nullable|integer',
            'property_id' => 'nullable|string|max:50|unique:properties',
            'rooms' => 'integer',
            'bedrooms' => 'integer',
            'bathrooms' => 'integer',
            'garages' => 'nullable|integer',
            'garage_size_sqft' => 'nullable|integer',
            'year_built' => 'nullable|integer|min:1800|max:' . date('Y'),
            'images' => 'array|max:10',
            'images.*' => 'image|mimes:jpg,jpeg,png|max:10000',

        ]);

        //creating a new property
        $property = Property::create($validated);

        // adding related images from images relationship
        foreach ($request->file('images') as $image) {

            $path = $image->store('images');

            $property->images()->create(['path' => $path]);
        }

        return response()->json(['message' => 'property created successfully']);
    }

    #[OA\Get(
        path: "/properties/{id}",
        summary: "Get property by ID",
        description: "Returns the details of a specific property by its ID.",
        tags: ["Properties"],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"), description: "Property ID")
        ],
        responses: [
            new OA\Response(response: 200, description: "Property found", content: new OA\JsonContent(type: "object")),
            new OA\Response(response: 404, description: "Property not found")
        ]
    )]

    /**
     * Display the specified resource.
     */
    public function show(Property $property)
    {
        
        return response()->json([$property]);

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Property $property)
    {
        //
    }

    #[OA\Put(
        path: "/properties/{id}",
        summary: "Update property",
        description: "Updates an existing property. Only the property owner can update it.",
        security: [["sanctum" => []]],
        tags: ["Properties"],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"), description: "Property ID")
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "title", type: "string", example: "Updated title"),
                    new OA\Property(property: "price", type: "number", example: 350000)
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Property updated successfully"),
            new OA\Response(response: 403, description: "User does not own this property")
        ]
    )]

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Property $property): JsonResponse
    {
        
            //Validations
            $validated = $request->validate([

                'title' => 'sometimes|required|string|max:255',
                'description' => 'nullable|string',
                'full_address' => 'sometimes|required|string|max:255',
                'zip_code' => 'sometimes|required|string|max:20',
                'country' => 'sometimes|required|string|max:100',
                'province_state' => 'sometimes|required|string|max:100',
                'neighborhood' => 'nullable|string|max:100',
                'location' => 'nullable|string|max:255',
                'price' => 'sometimes|required|numeric|min:0',
                'unit_price' => 'nullable|numeric|min:0',
                'before_price_label' => 'nullable|string|max:50',
                'after_price_label' => 'nullable|string|max:50',
                'property_type' => 'sometimes|required|string|max:50',
                'property_status' => 'sometimes|required|string|max:50',
                'property_label' => 'nullable|string|max:50',
                'size_sqft' => 'nullable|integer',
                'land_area_sqft' => 'nullable|integer',
                'property_id' => 'nullable|string|max:50|unique:properties,property_id,' . $property->id,
                'rooms' => 'nullable|integer',
                'bedrooms' => 'nullable|integer',
                'bathrooms' => 'nullable|integer',
                'garages' => 'nullable|integer',
                'garage_size_sqft' => 'nullable|integer',
                'year_built' => 'nullable|integer|min:1800|max:' . date('Y'),
                'images' => 'nullable|array|max:10',
                'images.*' => 'image|mimes:jpg,jpeg,png|max:10000',

            ]);

        if ($request->user()->can('update', $property)) {
            
            $property->update($validated);

            return response()->json(['message' => 'Property updated successfully']);

        }

        return response()->json(['message' => 'You do not own this propertie']);

    }

    #[OA\Delete(
        path: "/properties/{id}",
        summary: "Delete property",
        description: "Deletes a property. Only the owner can delete it.",
        security: [["sanctum" => []]],
        tags: ["Properties"],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"), description: "Property ID")
        ],
        responses: [
            new OA\Response(response: 200, description: "Property deleted successfully"),
            new OA\Response(response: 403, description: "User does not own this property")
        ]
    )]

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Property $property): JsonResponse
    {
        
        if ($request->user()->can('delete', $property)) {
            
            $property->delete();

            return response()->json(['message' => 'Deleted Property']);

        }

        return response()->json(['message' => 'You do not own this propertie']);

    }
}
