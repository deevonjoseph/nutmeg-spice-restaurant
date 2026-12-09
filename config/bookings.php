<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Table reservations
    |--------------------------------------------------------------------------
    |
    | The dining room is described once, here. The public booking page, the
    | availability check and the admin list all read the same numbers, so they
    | can never disagree about how full the room is.
    |
    */

    // The restaurant's own clock. "Today", the smallest bookable date and the
    // day-of-week opening windows below are all read in this zone, so a guest
    // booking from another country still sees the right times.
    'timezone' => 'America/Grenada',

    // Slots are seating times, offered every slot_minutes from each opening
    // time: a 30-minute step gives 12:00, 12:30, 13:00 and so on.
    'slot_minutes' => 30,

    // Seats available at one seating time. A booking is refused when the seats
    // already taken at that time plus the party would go over this number, so
    // the last table can never be sold twice.
    'capacity' => 30,

    // The party sizes the form will accept, in people.
    'min_party' => 1,
    'max_party' => 12,

    // How far ahead the calendar opens (and the smallest lead time before a
    // seating), both in whole days.
    'max_lead_days' => 60,
    'min_lead_days' => 0,

    /*
    | Opening windows per day of the week: 0 is Sunday, 6 is Saturday. Each
    | entry is an [open, close] pair. The last slot starts one slot before the
    | close time, so nobody is seated after the kitchen stops taking orders.
    | Sunday is empty because the restaurant is closed, matching the hours
    | printed on the contact page.
    */
    'services' => [
        0 => [],
        1 => [['11:30', '14:30'], ['17:30', '21:30']],
        2 => [['11:30', '14:30'], ['17:30', '21:30']],
        3 => [['11:30', '14:30'], ['17:30', '21:30']],
        4 => [['11:30', '14:30'], ['17:30', '21:30']],
        5 => [['11:30', '14:30'], ['17:30', '22:00']],
        6 => [['11:30', '15:00'], ['17:00', '22:00']],
    ],

];
