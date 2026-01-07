<?php

namespace App\Http\Controllers\Api\Didar;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

//change to visapick get entries
class GFGetEntriesController extends Controller
{

    /**
     * first_name = string
     * last_name = string
     * mobile = string
     *
     *
     * @param Request $request
     * @return array
     */
    public function show ($formID) {
//        $url = 'https://visapick.com/fa/wp-json/gf/v2/entries?form_id=88' ;
//        $url = 'https://visapick.com/fa/wp-json/gf/v2/entries/'.$entryID ;
        $url = 'https://visapick.com/fa/wp-json/gf/v2/forms/'.$formID.'/entries';
        // Your Gravity Forms API keys

        $consumer_key = config('visapick-gravify-form.VISAPICK_GRAVITY_FORM_CONSUMER_KEY');
//        $consumer_key = 'ck_908fbce368ba60008329e83d79bd1afc69f42a2f';
        $consumer_secret = config('visapick-gravify-form.VISAPICK_GRAVITY_FORM_CONSUMER_SECRET');
//        $consumer_secret ='cs_aa38270b7ef7c5a6291195703a462a8d35d933a3';

        $params = [
            'sorting[key]' => 'date_created',
            'sorting[direction]' => 'DESC',
            'paging[page_size]' => '1',
            'paging[current_page]' => '1',
        ];
        $query_string = http_build_query($params);

        $ch = curl_init();

        // Set cURL options
        curl_setopt($ch, CURLOPT_URL, $url . '?' . $query_string); // Append query string to URL
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPGET, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Basic ' . base64_encode($consumer_key . ':' . $consumer_secret),
            'Content-Type: application/json'
        ]);
        $response = curl_exec($ch);
        $data = json_decode( $response , true );


        $total_count = $data['total_count'];
        $page_size =  round($total_count / 100);


//        $key_map = [
//            '276' => 'some_other_field',
//            ];
//
//        foreach ($key_map as $numeric_key => $text_key) {
//            if (isset($data[$numeric_key])) {
//                $data[$text_key] = $data[$numeric_key];
//                unset($data[$numeric_key]);
//            }
//        }

        return $data;//$data['total_count'];
        // Check if the request was successful
        if ($response->successful()) {
            $entries = $response->json(); // Decode the JSON response
            return response()->json($entries);
        } else {
            // Log the error or handle it appropriately
            return response()->json(['error' => 'Unable to fetch entries'], $response->status());
        }
    }

}
