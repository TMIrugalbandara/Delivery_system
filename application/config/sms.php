<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| ---------------------------------------------------------------
| KOTAXI SMS Provider Configuration
| Set 'provider' to: textlocal | twilio | dialog | dummy
| ---------------------------------------------------------------
*/

$config['provider'] = 'dummy'; // Change to your provider

// TextLocal
$config['textlocal_apikey'] = 'YOUR_TEXTLOCAL_API_KEY';
$config['textlocal_sender'] = 'KOTAXI';

// Twilio
$config['twilio_sid']   = 'YOUR_TWILIO_ACCOUNT_SID';
$config['twilio_token'] = 'YOUR_TWILIO_AUTH_TOKEN';
$config['twilio_from']  = '+1XXXXXXXXXX';

// Dialog Axiata (Sri Lanka)
$config['dialog_username'] = 'YOUR_DIALOG_USERNAME';
$config['dialog_password'] = 'YOUR_DIALOG_PASSWORD';
$config['dialog_address']  = 'KOTAXI';
