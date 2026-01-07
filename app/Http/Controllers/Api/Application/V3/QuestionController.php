<?php

namespace App\Http\Controllers\Api\Application\V3;

use App\Http\Requests\Api\Application\V3\Address\UpdateRequest;
use App\Http\Requests\Api\Application\V3\Address\StoreRequest;
use App\Http\Resources\Application\V3\AddressCollection;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use App\Models\Address;


class QuestionController extends BaseController
{

    public function __construct()
    {
//        $this->middleware('auth:sanctum');
//        $this->middleware('ApiLocalization');
    }

    /**
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        $questions_and_answers = [
            [
                "position" => 1,
                "id" => 1,
                "question" => "رویکرد خود را در حل مسئله چگونه توصیف می‌کنید؟",
                "option" => [
                    ["key" => "a", "value" => "تحلیلی و منطقی"],
                    ["key" => "b", "value" => "خلاق و با ذهن‌باز"],
                    ["key" => "c", "value" => "عملی و مبتنی بر تجربه"],
                    ["key" => "d", "value" => "استراتژیک و آینده‌نگر"],
                ],
            ],
            [
                "position" => 2,
                "id" => 2,
                "question" => "وقتی با یک محیط یا فرهنگ جدید مواجه می‌شوید، معمولاً چگونه واکنش نشان می‌دهید؟",
                "option" => [
                    ["key" => "a", "value" => "هیجان‌زده و مشتاق برای کشف"],
                    ["key" => "b", "value" => "محتاط اما کنجکاو"],
                    ["key" => "c", "value" => "ناظر و محافظه کار"],
                    ["key" => "d", "value" => "سریعاً سازگار و درگیر محیط جدید می‌شوم"],
                ],
            ],
            [
                "position" => 3,
                "id" => 3,
                "question" => "چگونه ترجیح می‌دهید وظایف و مسئولیت‌های خود را مدیریت کنید؟",
                "option" => [
                    ["key" => "a", "value" => "دوست دارم از قبل برنامه‌ریزی کنم و یک روال ساختاریافته را دنبال کنم."],
                    ["key" => "b", "value" => "با تغییرات سازگار می‌شوم و انعطاف‌پذیری را ترجیح می‌دهم."],
                    ["key" => "c", "value" => "با دستورالعمل‌های واضح و مرحله‌به‌مرحله بهترین عملکرد را دارم."],
                    ["key" => "d", "value" => "دوست دارم پروژه‌ها را به صورت مستقل و خلاقانه انجام دهم."],
                ],
            ],
            [
                "position" => 4,
                "id" => 4,
                "question" => "کدام‌یک از گزینه‌های زیر بهترین توصیف از علایق شغلی شماست؟",
                "option" => [
                    ["key" => "a", "value" => "واقع‌گرایانه (کار با دست، ماشین‌آلات یا ابزارها)"],
                    ["key" => "b", "value" => "پژوهشی (تحقیق، حل مسئله)"],
                    ["key" => "c", "value" => "هنری (طراحی، بیان خلاقانه)"],
                    ["key" => "d", "value" => "اجتماعی (کمک به دیگران، کار تیمی)"],
                    ["key" => "e", "value" => "کارآفرینی (رهبری، تجارت و کسب و کار)"],
                    ["key" => "f", "value" => "قراردادی/سازمانی (کار اداری، سازماندهی)"],
                ],
            ],
            [
                "position" => 5,
                "id" => 5,
                "question" => "چه فعالیت‌هایی را بیشتر دوست دارید؟",
                "option" => [
                    ["key" => "a", "value" => "کار با فناوری یا ساختن چیزها"],
                    ["key" => "b", "value" => "انجام تحقیقات یا حل مسائل پیچیده"],
                    ["key" => "c", "value" => "خلق آثار هنری یا نوشتن"],
                    ["key" => "d", "value" => "آموزش، مشاوره یا کمک به دیگران"],
                    ["key" => "e", "value" => "مدیریت افراد یا پروژه‌ها"],
                    ["key" => "f", "value" => "سازماندهی داده‌ها یا ایجاد فرآیندهای کارآمد"],
                ],
            ],
            [
                "position" => 6,
                "id" => 6,
                "question" => "تا چه اندازه هم‌راستایی رشته تحصیلی با فرصت‌های شغلی بلندمدت برای شما مهم است؟",
                "option" => [
                    ["key" => "a", "value" => "بسیار مهم - هدف شغلی مشخصی در ذهن دارم."],
                    ["key" => "b", "value" => "تا حدی مهم - مایل به بررسی مسیرهای مختلف هستم."],
                    ["key" => "c", "value" => "بی‌تفاوت - فعلاً تمرکز من بر مطالعه موضوعاتی است که بیشترین علاقه را برای آنها در حال حاضر دارم."],
                ],
            ],
            [
                "position" => 7,
                "id" => 7,
                "question" => "از نظر محیط کاری، کدام را ترجیح می‌دهید؟",
                "option" => [
                    ["key" => "a", "value" => "پرسرعت و رقابتی"],
                    ["key" => "b", "value" => "مشارکتی و تیم‌محور"],
                    ["key" => "c", "value" => "ساختاریافته و قابل پیش‌بینی"],
                    ["key" => "d", "value" => "انعطاف‌پذیر و پویا"],
                    ["key" => "e", "value" => "چالش‌برانگیز و محرک فکری"],
                ],
            ],
            [
                "position" => 8,
                "id" => 8,
                "question" => "سطح راحتی شما در پیش‌قدم شدن در محیط‌های ناآشنا را توصیف کنید.",
                "option" => [
                    ["key" => "a", "value" => "بسیار راحت - از چالش لذت می‌برم."],
                    ["key" => "b", "value" => "راحت - می‌توانم سازگار شوم و در صورت نیاز اقدام کنم."],
                    ["key" => "c", "value" => "تا حدی راحت - مقداری راهنمایی را ترجیح می‌دهم."],
                    ["key" => "d", "value" => "راحت نیستم - دستورالعمل‌ها و ساختار واضح را ترجیح می‌دهم."],
                ],
            ],
        ];



        return success_true($questions_and_answers);
    }
}
