<?php
//config.php

//Include Google Client Library for PHP autoload file
require_once 'google/vendor/autoload.php';

//Make object of Google API Client for call Google API
$google_client = new Google_Client();

//Set the OAuth 2.0 Client ID
$google_client->setClientId('382829147396-8rh9lkbd1kfo1ttqard7usmogdu418p4.apps.googleusercontent.com');

//Set the OAuth 2.0 Client Secret key
$google_client->setClientSecret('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');

//Set the OAuth 2.0 Redirect URI
$google_client->setRedirectUri('http://localhost/whitehat/index.php');

// to get the email and profile 
$google_client->addScope('email');

$google_client->addScope('profile');

?> 