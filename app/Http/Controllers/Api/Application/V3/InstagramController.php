<?php

namespace App\Http\Controllers\Api\Application\V3;

use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Storage;

class InstagramController extends BaseController
{
    /**
     * @OA\Get(
     *     path="/api/v3/instagram-feed/get-post",
     *     security={ {"sanctum": {} }},
     *     tags={"main","all"},
     *     @OA\Response(
     *         response=200,
     *         description="get response",
     *         @OA\JsonContent()
     *     )  ,
     *     @OA\Response(
     *         response=422,
     *         description="دسترسی ندارید"
     *     )
     * )
     */
    public function getPost()
    {
//        if (Storage::disk('local')->exists('instagram_posts/instagram_posts.json')) {
//            $posts = Storage::disk('local')->get('instagram_posts/instagram_posts.json');
//            return ['data' => json_decode($posts), 'status' => 'success'];
//        }
//
        $data = [
            [
                'id' => 1,
                'caption' => '🔸شرایط ویزای کاری استرالیا
1. سن بین 18 تا 44
2. مدرک زبان IELTS6 یا PTE50
3. دریافت اسسمنت
4. داشتن حداقل 50 امتیاز خالص
5. ثبت EOI
برای اطلاع از شرایط خودتون به ما دایرکت بدید.
@visapick
---------------------
#ویزاپیک #ویزا #مهاجرت #ویزای_کار #ویزای_کاری #اسکیلدورکر #ویزای_اسکیلدورکر #مهاجرت_کاری #استرالیا #کاری #اسکیل',
                'media_url' => 'https://www.instagram.com/visapick/reel/C7wvqlIsNT3/',
                'media_type' => 'post',
                'permalink' => 'https://www.instagram.com/visapick/reel/C7wvqlIsNT3/',
                'thumbnail_url' => 'https://scontent-lhr6-1.cdninstagram.com/v/t51.29350-15/447609294_1152459306072010_405866024360348785_n.jpg?stp=dst-jpg_e15&efg=eyJ2ZW5jb2RlX3RhZyI6ImltYWdlX3VybGdlbi43MjB4MTI4MC5zZHIuZjI5MzUwLmRlZmF1bHRfY292ZXJfZnJhbWUifQ&_nc_ht=scontent-lhr6-1.cdninstagram.com&_nc_cat=110&_nc_ohc=_4yuGAX0wJ4Q7kNvgGfHMGx&_nc_gid=3e93ac9dfc1448b59cab91f22a6c162d&edm=AP4sbd4BAAAA&ccb=7-5&ig_cache_key=MzM4MjQxMjk1NDQzMzU0MTM2NzEyNzA0MDE2MjA1ODY2NDI%3D.3-ccb7-5&oh=00_AYBgr45Yjp6c9eKSuZQTEDqcZy6pz3Cgjt9VasESei2d5g&oe=673A2560&_nc_sid=7a9f4b'
            ],
            [
                'id' => 2,
                'caption' => '🔸شرایط ویزای کاری استرالیاچرا ویزاپیک اولین استارت‌آپ مهاجرتی تخصصی در ایران است؟
.
.
.

در ویزاپیک ما با رویکردی متفاوت به پروسه مهاجرت نگاه می‌کنیم؛
 بر همین اساس «خدمات مهاجرت به استرالیا» با نگرشی متفاوت و در قالبی ‌به‌روز ارائه می‌شود.
 تنوع خدمات ویزاپیک بسیار گسترده است و از لحظه‌‌ تصمیم شما برای مهاجرت آغاز می‌شود.
 خدمات ما در لحظه شیرین صدور ویزا به پایان نمی‌رسد؛ یا حتی وقتی با هیجان، اشتیاق و دلهره قدم به سرزمین استرالیا می‌گذارید…

#ویزاپیک #ویزا #مهاجرت #موسسه_مهاجرتی #وکیل #وکیل_مهاجرتی #پروسه_مهاجرت #خدمات #استرالیا',
                'media_url' => 'https://www.instagram.com/visapick/reel/C6MBmyhrXyy/',
                'media_type' => 'post',
                'permalink' => 'https://www.instagram.com/visapick/reel/C6MBmyhrXyy/',
                'thumbnail_url' => 'https://scontent-lhr8-1.cdninstagram.com/v/t51.29350-15/443889549_404450139233864_970645491143709149_n.jpg?stp=dst-jpg_e15&efg=eyJ2ZW5jb2RlX3RhZyI6ImltYWdlX3VybGdlbi41NDB4OTYwLnNkci5mMjkzNTAuZGVmYXVsdF9jb3Zlcl9mcmFtZSJ9&_nc_ht=scontent-lhr8-1.cdninstagram.com&_nc_cat=108&_nc_ohc=zW2YDIAOh34Q7kNvgGudjSq&_nc_gid=3e93ac9dfc1448b59cab91f22a6c162d&edm=AP4sbd4BAAAA&ccb=7-5&ig_cache_key=MzM1NDA2Mjg4NjEyMjkxMjk0NjExMzczODgzNDc0NjY5MTE%3D.3-ccb7-5&oh=00_AYDE1DQJOre10Qe-CMvHBROR91c_0Us87diyaoxx3tSrJQ&oe=673A3F31&_nc_sid=7a9f4b'
            ],
            [
                'id' => 2,
                'caption' => '🔸شرایط ویزای کاری استرالیاچرا ویزاپیک اولین استارت‌آپ مهاجرتی تخصصی در ایران است؟
.
.
.

در ویزاپیک ما با رویکردی متفاوت به پروسه مهاجرت نگاه می‌کنیم؛
 بر همین اساس «خدمات مهاجرت به استرالیا» با نگرشی متفاوت و در قالبی ‌به‌روز ارائه می‌شود.
 تنوع خدمات ویزاپیک بسیار گسترده است و از لحظه‌‌ تصمیم شما برای مهاجرت آغاز می‌شود.
 خدمات ما در لحظه شیرین صدور ویزا به پایان نمی‌رسد؛ یا حتی وقتی با هیجان، اشتیاق و دلهره قدم به سرزمین استرالیا می‌گذارید…

#ویزاپیک #ویزا #مهاجرت #موسسه_مهاجرتی #وکیل #وکیل_مهاجرتی #پروسه_مهاجرت #خدمات #استرالیا',
                'media_url' => 'https://www.instagram.com/visapick/reel/C6MBmyhrXyy/',
                'media_type' => 'post',
                'permalink' => 'https://www.instagram.com/visapick/reel/C6MBmyhrXyy/',
                'thumbnail_url' => 'https://scontent-lhr8-1.cdninstagram.com/v/t51.29350-15/443889549_404450139233864_970645491143709149_n.jpg?stp=dst-jpg_e15&efg=eyJ2ZW5jb2RlX3RhZyI6ImltYWdlX3VybGdlbi41NDB4OTYwLnNkci5mMjkzNTAuZGVmYXVsdF9jb3Zlcl9mcmFtZSJ9&_nc_ht=scontent-lhr8-1.cdninstagram.com&_nc_cat=108&_nc_ohc=zW2YDIAOh34Q7kNvgGudjSq&_nc_gid=3e93ac9dfc1448b59cab91f22a6c162d&edm=AP4sbd4BAAAA&ccb=7-5&ig_cache_key=MzM1NDA2Mjg4NjEyMjkxMjk0NjExMzczODgzNDc0NjY5MTE%3D.3-ccb7-5&oh=00_AYDE1DQJOre10Qe-CMvHBROR91c_0Us87diyaoxx3tSrJQ&oe=673A3F31&_nc_sid=7a9f4b'
            ],
        ];

        return ['data' => $data, 'status' => 'success'];
    }
}
