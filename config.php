<?php
//config.php

//Include Google Client Library for PHP autoload file
require_once 'google/vendor/autoload.php';

//Make object of Google API Client for call Google API
$google_client = new Google_Client();

//Set the OAuth 2.0 Client ID
$google_client->setClientId('943292566606-8gigbgsrq493oda12jlp1ag45ahuarq1.apps.googleusercontent.com');

//Set the OAuth 2.0 Client Secret key
$google_client->setClientSecret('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');

//Set the OAuth 2.0 Redirect URI
$google_client->setRedirectUri('http://localhost/whitehat/google_login.php');

// to get the email and profile 
$google_client->addScope('email');

$google_client->addScope('profile');

?> 