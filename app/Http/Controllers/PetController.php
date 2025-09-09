<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PetController extends Controller
{
    public function index(Request $request)
    {
        $pets = [
            ['name' => 'Milo', 'breed' => 'Pomeranian White', 'age' => '1 year old', 'image' => 'images/dog1.jpg', 'description' => 'Milo is a playful pup who loves walks.'],
            ['name' => 'Bella', 'breed' => 'Shih Tzu', 'age' => '2 years old', 'image' => 'images/dog2.jpg', 'description' => 'Bella is cuddly and great with kids.'],
            // Add more pets like in the original JS array (up to 12)
            ['name' => 'Charlie', 'breed' => 'Poodle', 'age' => '6 months old', 'image' => 'images/dog3.jpg', 'description' => 'Charlie is energetic and smart.'],
            ['name' => 'Daisy', 'breed' => 'Bulldog', 'age' => '1 year old', 'image' => 'images/dog4.jpg', 'description' => 'Daisy loves naps and treats.'],
            ['name' => 'Max', 'breed' => 'Labrador', 'age' => '3 years old', 'image' => 'images/dog5.jpg', 'description' => 'Max is loyal and friendly.'],
            ['name' => 'Luna', 'breed' => 'Husky', 'age' => '8 months old', 'image' => 'images/dog6.jpg', 'description' => 'Luna has beautiful blue eyes.'],
            ['name' => 'Rocky', 'breed' => 'Boxer', 'age' => '2 years old', 'image' => 'images/dog7.jpg', 'description' => 'Rocky is strong and protective.'],
            ['name' => 'Sophie', 'breed' => 'Chihuahua', 'age' => '1 year old', 'image' => 'images/dog8.jpg', 'description' => 'Sophie is tiny but full of personality.'],
            ['name' => 'Buddy', 'breed' => 'Golden Retriever', 'age' => '4 years old', 'image' => 'images/dog9.jpg', 'description' => 'Buddy loves fetching balls.'],
            ['name' => 'Zoe', 'breed' => 'Beagle', 'age' => '1 year old', 'image' => 'images/dog10.jpg', 'description' => 'Zoe is curious and loves sniffing around.'],
            ['name' => 'Oscar', 'breed' => 'Pug', 'age' => '2 years old', 'image' => 'images/dog11.jpg', 'description' => 'Oscar has a funny face and loves food.'],
            ['name' => 'Lily', 'breed' => 'Corgi', 'age' => '9 months old', 'image' => 'images/dog12.jpg', 'description' => 'Lily has short legs and big energy.']
        ];

        $query = strtolower($request->input('search', ''));
        if ($query) {
            $pets = array_filter($pets, function ($pet) use ($query) {
                return str_contains(strtolower($pet['name']), $query) || str_contains(strtolower($pet['breed']), $query);
            });
        }

        return view('welcome', ['pets' => $pets]);
    }
}