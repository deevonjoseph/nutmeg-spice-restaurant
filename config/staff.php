<?php

return [

    /*
    |--------------------------------------------------------------------------
    | The restaurant's own email domain
    |--------------------------------------------------------------------------
    |
    | An account registered with an address at this domain is treated as a
    | member of staff: it is given the staff role and, when it signs in, it
    | lands on the service board rather than the public site. Change the
    | domain in the environment when the real restaurant mailbox moves.
    |
    | A production build should also confirm that the person really works at
    | the restaurant (an invite code or a manual approval) — the domain check
    | is the rule the coursework asks for, not an employment check.
    |
    */

    'domain' => env('STAFF_EMAIL_DOMAIN', 'nutmegspice.gd'),

];
