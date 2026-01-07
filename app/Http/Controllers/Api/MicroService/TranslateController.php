<?php

namespace App\Http\Controllers\Api\MicroService;

use App\Models\Degree;
use App\Models\Hashtag;
use App\Models\Country;
use App\Models\Institute;
use Illuminate\Http\Request;
use App\Constants\HashtagConstant;
use App\Http\Controllers\Controller;

class TranslateController extends Controller
{

    function googleTranslate(Request $request){
        $source = $request->get('from','en');
        $target = $request->get('to','fa');
        $text = $request->get('text',null);
        if (!empty($text)){
            $translateText = $this->requestTranslation($source,$target,$text);
            return success_true(['text'=>$text,'translateText'=>$translateText],'متن شما با موفقیت ترجمه شد');
        }else{
            return success_false(null,'متن ترجمه نمیتواند خالی باشد');
        }
    }

    public function requestTranslation($source, $target, $text)
    {
        $url = "https://translate.google.com/translate_a/single?client=at&dt=t&dt=ld&dt=qca&dt=rm&dt=bd&dj=1&hl=es-ES&ie=UTF-8&oe=UTF-8&inputm=2&otf=2&iid=1dd3b944-fa62-4b55-b330-74909a99969e";
        $fields = array(
            'sl' => urlencode($source),
            'tl' => urlencode($target),
            'q'  => urlencode($text)
        );

        $fields_string = "";
        foreach ($fields as $key => $value) {
            $fields_string .= $key . '=' . $value . '&';
        }

        rtrim($fields_string, '&');
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, count($fields));
        curl_setopt($ch, CURLOPT_POSTFIELDS, $fields_string);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_ENCODING, 'UTF-8');
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_USERAGENT, 'AndroidTranslate/5.3.0.RC02.130475354-53000263 5.1 phone TRANSLATE_OPM5_TEST_1');

        $result = curl_exec($ch);

        curl_close($ch);
        $sentencesArray = json_decode($result, true);
//        return json_decode($result, true);
        $sentences = "";
        if (array_key_exists('sentences',$sentencesArray)){
            foreach ($sentencesArray["sentences"] as $s) {
                if (array_key_exists('trans',$s)){
                    $sentences .= $s["trans"];
                }
            }
        }
        return $sentences;
    }

    function GoogleTranslateLanguage(Request $request)
    {
        $LanguageTranslet = [
            'af'    => "Afrikaans",
            'ga'    => "Irish",
            'sq'    => "Albanian",
            'it'    => "Italian",
            'ar'    => "Arabic",
            'ja'    => "Japanese",
            'az'    => "Azerbaijani",
            'kn'    => "Kannada",
            'eu'    => "Basque",
            'ko'    => "Korean",
            'bn'    => "Bengali",
            'la'    => "Latin",
            'be'    => "Belarusian",
            'lv'    => "Latvian",
            'bg'    => "Bulgarian",
            'lt'    => "Lithuanian",
            'ca'    => "Catalan",
            'mk'    => "Macedonian",
            'zh-CN' => "ChineseSimplified",
            'ms'    => "Malay",
            'zh-TW' => "ChineseTraditional",
            'mt'    => "Maltese",
            'hr'    => "Croatian",
            'no'    => "Norwegian",
            'cs'    => "Czech",
            'fa'    => "Persian",
            'da'    => "Danish",
            'pl'    => "Polish",
            'nl'    => "Dutch",
            'pt'    => "Portuguese",
            'en'    => "English",
            'ro'    => "Romanian",
            'eo'    => "Esperanto",
            'ru'    => "Russian",
            'et'    => "Estonian",
            'sr'    => "Serbian",
            'tl'    => "Filipino",
            'sk'    => "Slovak",
            'fi'    => "Finnish",
            'sl'    => "Slovenian",
            'fr'    => "French",
            'es'    => "Spanish",
            'gl'    => "Galician",
            'sw'    => "Swahili",
            'ka'    => "Georgian",
            'sv'    => "Swedish",
            'de'    => "German",
            'ta'    => "Tamil",
            'el'    => "Greek",
            'te'    => "Telugu",
            'gu'    => "Gujarati",
            'th'    => "Thai",
            'ht'    => "Haitian",
            'tr'    => "Turkish",
            'he'    => "Hebrew",
            'uk'    => "Ukrainian",
            'hi'    => "Hindi",
            'ur'    => "Urdu",
            'hu'    => "Hungarian",
            'vi'    => "Vietnamese",
            'is'    => "Icelandic",
            'cy'    => "Welsh",
            'id'    => "Indonesian",
            'yi'    => "Yiddish",
        ];
        $LanguageSort = collect($LanguageTranslet)->sort()->toArray();
        return success_true($LanguageSort,'لیست کد زبان های گوگل ترنسلیت');
    }
}
