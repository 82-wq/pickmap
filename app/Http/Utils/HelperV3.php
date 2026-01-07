<?php


use App\Http\Controllers\FarazSMS;
use App\Models\VerificationCode;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Morilog\Jalali\Jalalian;

include 'AuthHelper.php';

/***
 * @param $content
 * @return string|string[]
 */
function FixFroalaEditorContent($content)
{
    $froalaCopyRight = '<p data-f-id="pbf" style="text-align: center; font-size: 14px; margin-top: 30px; opacity: 0.65; font-family: sans-serif;">Powered by <a href="https://www.froala.com/wysiwyg-editor?pb=1" title="Froala Editor">Froala Editor</a></p>';
    $froalaCopyRight2 = 'Powered by';
    $froalaCopyRight3 = 'Froala Editor';
    return str_replace([$froalaCopyRight, $froalaCopyRight2, $froalaCopyRight3], '', $content);
}

/***
 * @param $date
 * @param string $fromFormat
 * @return string
 */
function ConvertDateJalaliToMiladi($date, string $fromFormat = 'Y/m/d'): string
{
    $result = Carbon::parse(Jalalian::fromFormat($fromFormat, $date)->toCarbon()->format('Y-m-d'))->format('Y/m/d');
    return $result;
}

/***
 * @param $date
 * @param string $toFormat
 * @return string
 */
function ConvertDateMiladiToJalali($date, string $toFormat = 'Y/m/d'): string | null
{
    if(!empty($date)){
        $result = Jalalian::forge(strtotime($date))->format($toFormat);
        return $result;
    }
    return null;
}

/**
 * generate ticket number
 * @return string
 */
function generateTicketNumber(): string
{
    return date('YmdHms') . rand(11111, 99999);
}

function uuid()
{
    return \Illuminate\Support\Str::uuid();
}


/**
 *
 *
 */
function SendLoginVerificationCodeIran($userId)
{
    $check = VerificationCode::query()
        ->where(['user_id' => $userId])
        ->whereBetween('expired_at', [Carbon::now(), Carbon::now()->addMinutes(2)])
        ->first();
    $user = User::where(['id' => $userId])->first();
    $mobileNumber = generateMobileNumber($user->country_code, $user->mobile);
    $rand = rand(111111, 999999);
    if (!$check && !empty($mobileNumber)) {
        $save = new VerificationCode();
        $save->user_id = $userId;
        $save->code = $rand;
        $save->expired_at = Carbon::now()->addMinutes(2);
        $save->save();


        $FarazSMS = new FarazSMS;
        $FarazSMS->SendByPattern(
            [$mobileNumber],
            'LoginSendVerificationCode',
            ['verification-code' => (integer)$rand]
        );
        //code send ...
        return true;
    }
    //Code send before
    return false;
}

function generateMobileNumber($country_code, $mobileNumber): ?string
{
    if (!empty($country_code)) {
        $country_code == '+98' ? $country_code = '' : $country_code = str_replace('+', '00', $country_code);
    } else {
        $country_code = '';
    }
    if (!empty($mobileNumber)) {
        $mobileNumber = ltrim($mobileNumber, '0');
    } else {
        return null;
    }
    return $country_code . $mobileNumber;
}


function formatMobileNumber($mobileNumber)
{
    // Remove any spaces or special characters
    $cleanedNumber = preg_replace('/\D/', '', $mobileNumber); // Remove non-digit characters

    // Check if the number starts with the correct international prefix
    //    if (substr($cleanedNumber, 0, 2) !== '98') {
    //        return "Invalid mobile number";
    //    }

    // Build the formatted number
    $formattedNumber = substr($cleanedNumber, 0, 5) . '*****' . substr($cleanedNumber, -4);

    return $formattedNumber;
}


function wrapLinks($text)
{
    // Regex to match URLs (both HTTP and WWW links)
    $urlRegex = '/(https?:\/\/[^\s]+|www\.[^\s]+)/i';

    // Use preg_replace_callback to replace matches with <a> tags
    $wrappedText = preg_replace_callback($urlRegex, function ($matches) {
        // Get the matched URL
        $url = $matches[0];

        // If the URL starts with "www", prepend "http://"
        if (strpos($url, 'http://') === false && strpos($url, 'https://') === false) {
            $url = 'http://' . $url;
        }

        // Return the link wrapped in <a> tag
        return '<a href="' . htmlspecialchars($url) . '" target="_blank">' . htmlspecialchars($matches[0]) . '</a>';
    },                                   $text);

    return $wrappedText;
}


/**
 * قرارداد با ویزاپیک
 *
 * @param $visaID
 * @return int|null
 */
function findDocumentIDForContract($visaID)
{
    //اکستنشن ۱۸۸
    if ($visaID == 20) return 708;
    //888 AAT
    if ($visaID == 21) return 708;
    //اسپانسرشیپ ۴۸۲,اسپانسرشیپ ۴۹۴,اسپانسرشیپ ۱۸۶
    if ($visaID == 18 || $visaID == 19 || $visaID == 16) return 700;
    //توریستی
    if ($visaID == 15) return 687;
    //EOI تا ویزای اسکیل
    //    if($visaID == 11) return 573;
    //همراه
    if ($visaID == 10) return 558;
    //تحصیلی,دانش‌آموزی - گاردین
    if ($visaID == 8 || $visaID == 12) return 518;
    //بیزینسی 188
    if ($visaID == 3) return 215;
    //اسسمنت,EOI تا ویزای اسکیل,اسسمنت همراه,اسکیل ورکر
    if ($visaID == 6 || $visaID == 9 || $visaID == 17 || $visaID == 11) return 214;
    // EasyMove,بیزینسی 888
    if ($visaID == 1 || $visaID == 7) return 174;
    return null;
}

/**
 * تمدید قرارداد
 *
 * @param $visaID
 * @return int|null
 */
function findDocumentIDForContractRenewal($visaID)
{
    //اکستنشن ۱۸۸
    if ($visaID == 20) return 721;
    //888 AAT
    if ($visaID == 21) return 720;
    //اسپانسرشیپ ۴۸۲,اسپانسرشیپ ۴۹۴,اسپانسرشیپ ۱۸۶
    if ($visaID == 18 || $visaID == 19 || $visaID == 16) return 719;
    //توریستی
    if ($visaID == 15) return 718;
    //EOI تا ویزای اسکیل
    if ($visaID == 11) return 717;
    //همراه
    if ($visaID == 10) return 716;
    //تحصیلی,دانش‌آموزی - گاردین
    if ($visaID == 8 || $visaID == 12) return 715;
    //بیزینسی 188
    if ($visaID == 3) return 714;
    //اسسمنت,EOI تا ویزای اسکیل,اسسمنت همراه,اسکیل ورکر
    if ($visaID == 6 || $visaID == 9 || $visaID == 17 || $visaID == 11) return 710;
    // EasyMove,بیزینسی 888
    if ($visaID == 1 || $visaID == 7) return 713;
    return null;
}

/**
 * تغییر پکیج
 *
 * @param $visaID
 * @return int|null
 */
function findDocumentIDForChangeContractPackage($visaID)
{
    //اکستنشن ۱۸۸
    if ($visaID == 20) return 730;
    //888 AAT
    if ($visaID == 21) return 729;
    //اسپانسرشیپ ۴۸۲,اسپانسرشیپ ۴۹۴,اسپانسرشیپ ۱۸۶
    if ($visaID == 18 || $visaID == 19 || $visaID == 16) return 728;
    //توریستی
    if ($visaID == 15) return 727;
    //EOI تا ویزای اسکیل
    if ($visaID == 11) return 726;
    //همراه
    if ($visaID == 10) return 725;
    //تحصیلی,دانش‌آموزی - گاردین
    if ($visaID == 8 || $visaID == 12) return 724;
    //بیزینسی 188
    if ($visaID == 3) return 723;
    //اسسمنت,EOI تا ویزای اسکیل,اسسمنت همراه,اسکیل ورکر
    if ($visaID == 6 || $visaID == 9 || $visaID == 17 || $visaID == 11) return 711;
    // EasyMove,بیزینسی 888
    if ($visaID == 1 || $visaID == 7) return 722;
    return null;
}


/**
 * تغییر قرارداد
 *
 * @param $visaID
 * @return int|null
 */
function findDocumentIDForChangeContract($visaID)
{
    //اکستنشن ۱۸۸
    if ($visaID == 20) return 739;
    //888 AAT
    if ($visaID == 21) return 738;
    //اسپانسرشیپ ۴۸۲,اسپانسرشیپ ۴۹۴,اسپانسرشیپ ۱۸۶
    if ($visaID == 18 || $visaID == 19 || $visaID == 16) return 737;
    //توریستی
    if ($visaID == 15) return 736;
    //EOI تا ویزای اسکیل
    if ($visaID == 11) return 735;
    //همراه
    if ($visaID == 10) return 734;
    //تحصیلی,دانش‌آموزی - گاردین
    if ($visaID == 8 || $visaID == 12) return 733;
    //بیزینسی 188
    if ($visaID == 3) return 732;
    //اسسمنت,EOI تا ویزای اسکیل,اسسمنت همراه,اسکیل ورکر
    if ($visaID == 6 || $visaID == 9 || $visaID == 17 || $visaID == 11) return 712;
    // EasyMove,بیزینسی 888
    if ($visaID == 1 || $visaID == 7) return 731;
    return null;
}


function encodeMessage($message, $salt)
{
    // Ensure the message is UTF-8 encoded
    $message = mb_convert_encoding(htmlspecialchars($message), 'UTF-16');

    // Concatenate the salt and message
    $combined = $salt . $message;

    // Base64 encode the combined string and split into chunks
    return "/" . implode('/', str_split(base64_encode($combined), 5));
}

function decodeMessage($encodedMessage, $salt)
{
    // Remove slashes from the encoded message
    $encodedMessage = str_replace('/', '', $encodedMessage);

    // Base64 decode the message
    $decoded = base64_decode($encodedMessage, true); // Enable strict mode

    // Check if decoding was successful
    if ($decoded === false) {
        return null; // Return null if decoding failed
    }

    // Check for salt prefix
    if (strpos($decoded, $salt) === 0) {
        // Return the original message after removing the salt
        return htmlspecialchars_decode(substr($decoded, strlen($salt)));
    }

    return null; // Return null if invalid salt
}


function getStorageTemporaryUrl($path)
{

    $disk = Storage::disk('private');
    if (!$disk->exists($path)) {
        return null;
    }

    $fileName = basename(File::basename($path));
    $contents = $disk->get($path);
    $fileMimeType = $disk->mimeType($path);
    $at = Str::random(150);
    $hash_hmac = hash_hmac('sha256', Str::random(150), config('visapick-hash.VISAPICK_HASH_SECRET_KEY'));
    $queryPara = '&_at='.$at;
    $queryPara .= '&_secT='. $hash_hmac;

    $temporaryUrl = $disk->temporaryUrl($path, now()->addSeconds(15), [
            'access-control-allow-origin' => '*',
            'access-control-allow-methods' => 'GET',
            'access-control-allow-headers' => 'Content-Type',
            'content-type' => $fileMimeType . "; charset=utf-8",
            'content-length' => strlen($contents),
            'ResponseContentType' => 'application/octet-stream',
            'ResponseContentDisposition' => 'inline; filename="' . $fileName . '"',
        ]) . $queryPara;

    parse_str(parse_url($temporaryUrl)['query'], $queryParams);
    $signature = $queryParams['signature'];
    $expires = $queryParams['expires'];

    \App\Models\StorageAccess::query()->insert(
        [
            'signature' => $signature,
            'expires' => $expires,
            'hash_hmac' => $hash_hmac,
            'at' => $at,
        ]);

    return $temporaryUrl;
}
