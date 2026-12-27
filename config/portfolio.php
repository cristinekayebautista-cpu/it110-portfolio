<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Portfolio Owner Email
    |--------------------------------------------------------------------------
    | Only the authenticated user with this email address is granted access to
    | Manage Projects and the private Contact Inbox.
    */
    'owner_email' => env('PORTFOLIO_OWNER_EMAIL', 'owner@portfolio.test'),
];
