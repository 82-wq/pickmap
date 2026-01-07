<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class InstagramPosts extends Command
{
    /*
     * The task of this command line is to receive Instagram posts.
     * Then save the images from the Instagram server on the Visapick server.
     */
    private $accessToken = 'IGQVJVTzcxaTFfSHdoOFAtdzdsTGJ5eHdFeUhvM2lzWjNFYVh6ZAUxNTDRzQmZAEYlhWTm1DYVI4enhSdTZA2UW1hNnMwVzZAxVmNHT3NMbk5WVm1ORmpId28tNV9lVTBjNzUtY2otUmFn';

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'instagram:posts';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Get and cache instagram posts.';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */

    //
    public function handle(){
        $this->info('processing ...');

        // get old files
        $oldFiles = Storage::disk('uploads')->files('uploads/instagram_posts');

        // get data from instagram
        $token = $this->accessToken();
        $result = $this->posts($token);
        $data = $result['data'];

        // move files to visapick server & replace files url
        $posts = $this->moveFilesToVisapick($data);

        // store file json
        Storage::disk('local')->put('instagram_posts/instagram_posts.json', json_encode($posts, JSON_UNESCAPED_UNICODE));

        // delete old Files
        Storage::disk('uploads')->delete($oldFiles);

        $this->info('Get and cache instagram posts successfully.');
    }


    private function accessToken()
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://graph.instagram.com/refresh_access_token?grant_type=ig_refresh_token&access_token='.$this->accessToken);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_ENCODING, 'UTF-8');
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Android/5.3.0.RC02.130475354-53000263 5.1 phone TRANSLATE_OPM5_TEST_1');

        $result = curl_exec($ch);

        curl_close($ch);
        $data = json_decode($result, true);
        if (!empty($data) && !empty($data->access_token)){
            $token = $data->access_token;
        }else{
            $token = $this->accessToken;
        }
        return $token;
    }

    private function posts($token)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://graph.instagram.com/me/media?fields=id,caption,media_url,media_type,permalink,thumbnail_url&access_token='.$token);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_ENCODING, 'UTF-8');
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Android/5.3.0.RC02.130475354-53000263 5.1 phone TRANSLATE_OPM5_TEST_1');

        $result = curl_exec($ch);

        curl_close($ch);
        return json_decode($result, true);
    }

    private function moveFilesToVisapick ($posts) {
        $rows = [];
        foreach ($posts as $key => $row) {

            if (isset($row['thumbnail_url']))
                $row['thumbnail_url'] = $this->saveAndMoveFile($row['thumbnail_url'], $key);
            else
                $row['media_url'] = $this->saveAndMoveFile($row['media_url'], $key);

            array_push( $rows, $row);
        }
        return $rows;
    }

    private function saveAndMoveFile ($fileUrl, $rowId) {
        $fileContents = file_get_contents($fileUrl);
        $size = getimagesize($fileUrl);
        $extension = image_type_to_extension($size[2]);
        $rand = rand() + $rowId + time();
        $fileName = md5(uniqid($rand, true));

        $fileNewName = "/uploads/instagram_posts/$fileName" . $extension;
        Storage::disk('uploads')->put($fileNewName, $fileContents);
        return 'https://visapickmap.com'.$fileNewName;
    }

}
