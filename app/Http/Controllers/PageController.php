<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Pages that are written by hand and do not read from the database.
 */
class PageController extends Controller
{
    /**
     * The story of the restaurant.
     */
    public function about(): View
    {
        return view('pages.about');
    }

    /**
     * The photo gallery. The captions live with the images so the markup and
     * the alt text stay next to each other in one place.
     */
    public function gallery(): View
    {
        $photos = [
            ['file' => 'gallery-01.jpg', 'alt' => 'A plate of pan-seared red snapper with a wedge of lime and a salad.', 'caption' => 'Snapper from the grill'],
            ['file' => 'gallery-02.jpg', 'alt' => 'Golden fried plantain slices piled on a white plate.', 'caption' => 'Fried plantain'],
            ['file' => 'gallery-03.jpg', 'alt' => 'A breakfast plate of ackee and saltfish with callaloo and fried dumplings.', 'caption' => 'A breakfast plate'],
            ['file' => 'gallery-04.jpg', 'alt' => 'Open sacks of coloured spices in a market stall.', 'caption' => 'Island spices'],
            ['file' => 'gallery-05.jpg', 'alt' => 'Fresh nutmeg seeds and split cocoa pods side by side.', 'caption' => 'Nutmeg and cocoa'],
            ['file' => 'gallery-06.jpg', 'alt' => 'The dining room, with wooden tables set and lamps above them.', 'caption' => 'The dining room'],
        ];

        return view('pages.gallery', ['photos' => $photos]);
    }
}
