<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * KOTAXI SMS Helper
 * Supports: TextLocal, Twilio, Dialog Axiata (LK), Mobitel (LK)
 * Configure provider in application/config/sms.php
 */

if ( ! function_exists('kotaxi_send_sms'))
{
    /**
     * Send an SMS via configured provider
     *
     * @param  string $to      Recipient phone (E.164 or local format)
     * @param  string $message Message text
     * @return array  ['success'=>bool, 'response'=>string]
     */
    function kotaxi_send_sms($to, $message)
    {
        $CI =& get_instance();
        $CI->config->load('sms', TRUE);

        $provider = $CI->config->item('provider', 'sms');

        switch ($provider) {
            case 'textlocal':
                return _sms_textlocal($to, $message, $CI);
            case 'twilio':
                return _sms_twilio($to, $message, $CI);
            case 'dialog':
                return _sms_dialog($to, $message, $CI);
            default:
                return _sms_dummy($to, $message);
        }
    }
}

// ── TextLocal (Popular in Sri Lanka / India) ──────────────────
if ( ! function_exists('_sms_textlocal'))
{
    function _sms_textlocal($to, $message, $CI)
    {
        $apikey  = $CI->config->item('textlocal_apikey', 'sms');
        $sender  = $CI->config->item('textlocal_sender', 'sms');

        $data = array(
            'apikey'  => $apikey,
            'numbers' => _normalize_phone($to),
            'message' => rawurlencode($message),
            'sender'  => $sender,
        );

        $ch = curl_init('https://api.textlocal.in/send/?');
        curl_setopt($ch, CURLOPT_POST,           TRUE);
        curl_setopt($ch, CURLOPT_POSTFIELDS,     $data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, TRUE);
        $response = curl_exec($ch);
        $err      = curl_error($ch);
        curl_close($ch);

        if ($err) {
            return array('success' => FALSE, 'response' => $err);
        }

        $json = json_decode($response, TRUE);
        return array(
            'success'  => isset($json['status']) && $json['status'] === 'success',
            'response' => $response,
        );
    }
}

// ── Twilio ────────────────────────────────────────────────────
if ( ! function_exists('_sms_twilio'))
{
    function _sms_twilio($to, $message, $CI)
    {
        $sid   = $CI->config->item('twilio_sid',   'sms');
        $token = $CI->config->item('twilio_token', 'sms');
        $from  = $CI->config->item('twilio_from',  'sms');

        $url  = "https://api.twilio.com/2010-04-01/Accounts/{$sid}/Messages.json";
        $data = array(
            'From' => $from,
            'To'   => _normalize_phone($to),
            'Body' => $message,
        );

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST,           TRUE);
        curl_setopt($ch, CURLOPT_POSTFIELDS,     http_build_query($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_USERPWD,        "{$sid}:{$token}");
        $response = curl_exec($ch);
        curl_close($ch);

        $json = json_decode($response, TRUE);
        return array(
            'success'  => isset($json['sid']),
            'response' => $response,
        );
    }
}

// ── Dialog Axiata (Sri Lanka) ─────────────────────────────────
if ( ! function_exists('_sms_dialog'))
{
    function _sms_dialog($to, $message, $CI)
    {
        $username = $CI->config->item('dialog_username', 'sms');
        $password = $CI->config->item('dialog_password', 'sms');
        $address  = $CI->config->item('dialog_address',  'sms');

        $url = 'https://sms-service.dialog.lk/smsgw/services/send';
        $data = array(
            'username'    => $username,
            'password'    => $password,
            'address'     => 'tel:' . _normalize_phone($to, 'lk'),
            'senderaddress'=> $address,
            'message'     => $message,
        );

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST,           TRUE);
        curl_setopt($ch, CURLOPT_POSTFIELDS,     http_build_query($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        $response = curl_exec($ch);
        curl_close($ch);

        return array(
            'success'  => (strpos($response, '200') !== FALSE),
            'response' => $response,
        );
    }
}

// ── Dummy (dev/testing) ───────────────────────────────────────
if ( ! function_exists('_sms_dummy'))
{
    function _sms_dummy($to, $message)
    {
        log_message('info', "KOTAXI SMS [DUMMY] To:{$to} Msg:{$message}");
        return array('success' => TRUE, 'response' => 'dummy_ok');
    }
}

// ── Phone normalizer ──────────────────────────────────────────
if ( ! function_exists('_normalize_phone'))
{
    function _normalize_phone($phone, $country = 'lk')
    {
        $phone = preg_replace('/[^0-9+]/', '', $phone);
        if ($country === 'lk' && substr($phone, 0, 1) === '0') {
            $phone = '+94' . substr($phone, 1);
        }
        return $phone;
    }
}

// ── Tracking number generator ─────────────────────────────────
if ( ! function_exists('generate_tracking_number'))
{
    /**
     * Generate unique tracking number: KOTAXI-YYMMDD-XXXX
     *
     * @return string e.g. KOTAXI-250615-4F3A
     */
    function generate_tracking_number()
    {
        $date   = date('ymd');
        $random = strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));
        return "KOTAXI-{$date}-{$random}";
    }
}
