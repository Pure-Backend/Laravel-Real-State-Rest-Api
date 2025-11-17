<?php

namespace App\Http\Controllers;

use App\Mail\ContactSeller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Models\Property;
use Illuminate\Http\JsonResponse;

class ContactSellerController extends Controller
{
    
    public function send(Request $request, Property $property): JsonResponse {

        $message = $request->validate([

            'name'    => 'required|string|max:100',
            'email'   => 'required|email',
            'subject' => 'required|string|max:150',
            'message' => 'required|string|max:1000'

        ]);

        $seller_mail = $property->user->email;

        Mail::to($seller_mail)->send(new ContactSeller($message));

        return response()->json(['message' => 'Sent Message']);

    }

}
