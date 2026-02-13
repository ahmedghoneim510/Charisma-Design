<?php

use GuzzleHttp\Client;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Mail\SentMessage;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Mail;

# Upload Images
if (!function_exists('uploadImage')) {
    /**
     * @throws Exception
     */
    function uploadImage($name, $file, ?Model $model)
    {
        if ($file instanceof UploadedFile) {
            $model?->clearMediaCollection($name);
            return $model->addMedia($file)->toMediaCollection($name);
        }
        throw new Exception('Invalid file type. Expected instance of UploadedFile.');
    }
}

# Remove Style From HTML Element
if (!function_exists('remove_style')) {
    function remove_style($data)
    {
        return preg_replace('/(<[^>]+) style=".*?"/i', '$1', strip_tags($data));
    }
}

# Handle Set And Get Setting
if (!function_exists('setting')) {
    function setting($key, $value = null, $default = null)
    {
        if ($value) {
            return data_get((new SettingHelper())->{$key}, $value, $default);
        }

        return (new App\Helpers\SettingHelper())->{$key};
    }
}

# Send OTP Mail
if (!function_exists('sendOtpMail')) {
    function sendOtpMail($code, $email)
    {
        $sentMessage = Mail::to($email)->send(
            new OTPMail($code)
        );
        return true;

        return $sentMessage instanceof SentMessage;
    }
}

# Get Current Lang
if (!function_exists('get_current_lang')) {
    function get_current_lang()
    {
        return App::getLocale();
    }
}

# Get Active Guard
if (!function_exists('activeGuard')) {

    function activeGuard(): int|string|null
    {
        foreach (array_keys(config('auth.guards')) as $guard) {

            if (auth()->guard($guard)->check()) {
                return $guard;
            }

        }
        return null;
    }
}

function translation($value)
{
    return __($value);
}

if (!function_exists('randomCode')) {
    /**
     * @param $length int size of randomly generated number max size 100
     * @param $type int 0 for alphanumeric , 1  for numeric only, 2 for alphapitical only
     * @return mixed
     */
    function randomCode($length, $type = 0)
    {
        $min_lenght = 1;
        $max_lenght = 100;
        $bigL = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $smallL = 'abcdefghijklmnopqrstuvwxyz';
        $number = '123456789';
        $bigB = str_shuffle($bigL);
        $smallS = str_shuffle($smallL);
        $numberS = str_shuffle($number);
        $subA = substr($bigB, 0, 5);
        $subB = substr($bigB, 6, 5);
        $subC = substr($bigB, 10, 5);
        $subD = substr($smallS, 0, 5);
        $subE = substr($smallS, 6, 5);
        $subF = substr($smallS, 10, 5);
        $subG = substr($numberS, 0, 5);
        $subH = substr($numberS, 6, 5);
        $subI = substr($numberS, 9, 5);
        switch ($type) {
            case 1:
                $RandCode1 = str_shuffle($subG . $subH . $subI);
                break;
            case 2:
                $RandCode1 = str_shuffle($subA . $subD . $subB . $subF . $subC . $subE);
                break;
            default:
                $RandCode1 = str_shuffle($subA . $subD . $subB . $subF . $subC . $subE . $subG . $subH . $subI);
                break;
        }
        $RandCode2 = str_shuffle($RandCode1);
        $RandCode = $RandCode1 . $RandCode2;

        if ($length > $min_lenght && $length < $max_lenght) {
            $CodeEX = substr($RandCode, 0, $length);
        } else {
            $CodeEX = $RandCode;
        }
        return $CodeEX;
    }
}

# Send SMS
if (!function_exists('sendSMS')) {
    function sendSMS($message, $mobile)
    {
        // $authdata = "username:pass:accountid";
        // $authdata = "11019383830476:gs2v;B(D_3/Bdkhu:871519";
        // base64 RFC 2045
        $encodedauthdata = 'MTEwMTkzODA0NzY6Z3MydjtCKERfMy9CaHU6MTUxOQ==';
        $result = ['sms' => true];

        if (!config('global.sms') == 'local') {
            $guzzelClient = new Client();
            $response = $guzzelClient->request('POST', 'http://weapi.connekio.com/sms/single', [
                'json' => [
                    'account_id' => 151915,
                    'text' => "{$message}",
                    'msisdn' => "2{$mobile}",
                    // "mnc" => "1",
                    // "mcc" => "602",
                    'sender' => 'masdfjsdfnjs',
                ],
                [
                    'connect_timeout' => 30
                ],
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Basic ' . $encodedauthdata,
                ]
            ]);

            $sms = false;
            if ($response->getStatusCode() === 200) {
                $data = json_decode((string)$response->getBody(), true);
                $sms = filter_var($data['status'], FILTER_VALIDATE_BOOLEAN);
            }

            $result['sms'] = $sms;
        }

        return $result;
    }
}

# Send OTP Mail
if (!function_exists('sendOtpMail')) {
    function sendOtpMail($code, $email)
    {

        try {
            Mail::to($email)->send(new OTPMail($code));
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
}
