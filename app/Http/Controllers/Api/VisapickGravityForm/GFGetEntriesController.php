<?php

namespace App\Http\Controllers\Api\VisapickGravityForm;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


//change to visapick get entries
class GFGetEntriesController extends Controller
{
    private $consumer_key;
    private $consumer_secret;
    private $main_domain;
    private $authorization;

    public function __construct()
    {
        $this->consumer_key = config('visapick-gravify-form.VISAPICK_GRAVITY_FORM_CONSUMER_KEY');
        $this->consumer_secret = config('visapick-gravify-form.VISAPICK_GRAVITY_FORM_CONSUMER_SECRET');
        $this->main_domain = config('visapick-gravify-form.MAIN_DOMAIN');
        $this->authorization = 'Basic ' . base64_encode("{$this->consumer_key}:{$this->consumer_secret}");;
    }

    public function getFormEntries($formID)
    {
        $todayStartOfDay = Carbon::now()->startOfDay()->format('Y-m-d');
        $todayEndOfDay = Carbon::now()->endOfDay()->format('Y-m-d');
        $url = $this->main_domain . '/wp-json/gf/v2/forms/' . $formID . '/entries';

        $params = [
//            '_field_ids' => 'id,form_id,date_created',
            'sorting[key]' => 'date_created',
            'sorting[direction]' => 'DESC',
            'paging[page_size]' => '10000',
            'paging[current_page]' => '1',
            'search' => json_encode(
                [
                    'key' => 'date_created',
                    'start_date' => $todayStartOfDay,
                    'end_date' => $todayEndOfDay,
                ]),
        ];

        $query_string = http_build_query($params);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url . '?' . $query_string);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPGET, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: ' . $this->authorization,
            'Content-Type: application/json'
        ]);
        $response = json_decode(curl_exec($ch), true);

        if($response && isset($response['total_count']) && $response['total_count'] > 0){
            foreach ($response['entries'] as $entry){
                $check =   DB::connection('mysqlGravityForm')
                    ->table('entries')
                    ->where([
                        'form_id' => (int) $entry['form_id'],
                        'entry_id' => (int) $entry['id'],
                        'entry_created_at' => (string) $entry['date_created']
                            ])
                    ->exists();
                if(!$check){
                    DB::connection('mysqlGravityForm')->table('entries')
                        ->insert([
                                     'form_id' => (int) $entry['form_id'],
                                     'entry_id' => (int) $entry['id'],
                                     'entry_created_at' => (string) $entry['date_created'],
                                     'object' => json_encode($entry),
                                 ]);
                }
            }
        }
        return true;
    }

    public function getEntryById($entryID)
    {
        $url = $this->main_domain . '/wp-json/gf/v2/entries/' . $entryID;
        // Your Gravity Forms API keys

        $params = [
            'sorting[key]' => '1',
            //            'sorting[direction]' => 'DESC',
            //            'paging[page_size]' => '1',
            //            'paging[current_page]' => '1',
        ];
        $query_string = http_build_query($params);

        $ch = curl_init();

        // Set cURL options
        curl_setopt($ch, CURLOPT_URL, $url . '?' . $query_string);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPGET, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Basic ' . base64_encode($this->consumer_key . ':' . $this->consumer_secret),
            'Content-Type: application/json'
        ]);
        $response = curl_exec($ch);
        $data = json_decode($response, true);


        //        $total_count = $data['total_count'];
        //        $page_size =  round($total_count / 100);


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
