<?php

namespace App\Http\Controllers;


use App\Constants\TicketConstant;
use App\Exports\ApplyContractExport;
use App\Exports\UserExport;
use App\Http\Resources\Application\V3\InstallmentResource;
use App\Mail\UserAuthLoginNotificationEmail;
use App\Mail\UserAuthLoginNotificationEmailV2;
use App\Models\Apply;
use App\Models\ApplyAssessment;
use App\Models\ApplyLabelDuration;
use App\Models\ApplyLineup;
use App\Models\Category;
use App\Models\CriticsAndSuggestions;
use App\Models\Installment;
use App\Models\InstallmentLog;
use App\Models\Introduction;
use App\Models\Label;
use App\Models\LastActivityLogs;
use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Models\User;
use App\Models\UserMedia;
use App\Models\Visa;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use OpenAI\Laravel\Facades\OpenAI;

class TestController extends Controller
{



    public function index(Request $request)
    {
        abort(403);
        $data = Ticket::query()
            ->where('subject','ورکشاپ PTE Nutshell')
            ->where(['status'=>TicketConstant::Status_Waiting])
            ->get();

        $arr = [];
        foreach ($data as $item) {
            //check has message
            $ticketMessage = TicketMessage::query()->where(['ticket_id'=>$item->id])->latest()->first();
            if($ticketMessage && $ticketMessage->role == TicketConstant::TicketMessageRole_Support){
                Ticket::query()
                    ->where(['id'=>$item->id])
                    ->update(['status'=>TicketConstant::Status_Closed]);
            }
        }

        return 'DONE';



        $ids = [
            10, 71, 96, 100, 106, 114, 115, 150, 153, 161, 169, 183, 190, 197, 199, 209, 210, 219, 222, 232, 252, 255, 256, 284, 286, 291, 294, 299, 316, 327, 355, 356, 360, 364, 374, 375, 388, 390, 391, 395, 398, 404, 409, 420, 421, 427, 428, 430, 447, 451, 453, 458, 461, 469, 470, 474, 477, 478, 480, 496, 502, 507, 510, 531, 533, 536, 555, 559, 571, 572, 576, 580, 585, 595, 600, 602, 606, 607, 624, 635, 637, 641, 654, 663, 666, 669, 670, 674, 684, 689, 691, 694, 703, 714, 717, 718, 720, 728, 730, 737, 740, 767, 769, 784, 796, 818, 829, 838, 840, 854, 857, 859, 865, 869, 871, 872, 883, 896, 899, 902, 907, 956, 964, 965, 972, 983, 985, 1003, 1006, 1008, 1010, 1014, 1016, 1017, 1023, 1024, 1027, 1032, 1035, 1042, 1059, 1072, 1074, 1097, 1098, 1113, 1118, 1134, 1150, 1162, 1173, 1178, 1187, 1197, 1198, 1209, 1210, 1222, 1223, 1225, 1229, 1232, 1235, 1243, 1244, 1245, 1269, 1270, 1274, 1288, 1292, 1297, 1302, 1316, 1344, 1355, 1362, 1367, 1368, 1376, 1392, 1395, 1397, 1403, 1408, 1424, 1431, 1432, 1436, 1448, 1449, 1465, 1476, 1479, 1482, 1490, 1501, 1503, 1505, 1511, 1524, 1534, 1538, 1556, 1558, 1563, 1566, 1568, 1571, 1573, 1601, 1607, 1609, 1612, 1613, 1617, 1618, 1628, 1643, 1651, 1655, 1658, 1660, 1661, 1665, 1666, 1668, 1679, 1684, 1689, 1699, 1740, 1744, 1750, 1752, 1759, 1760, 1775, 1801, 1803, 1820, 1828, 1834, 1851, 1866, 1874, 1876, 1881, 1900, 1912, 1918, 1935, 1955, 1956, 1959, 1967, 1979, 1989, 1990, 1997, 2000, 2014, 2015, 2016, 2018, 2023, 2025, 2033, 2035, 2036, 2040, 2052, 2060, 2061, 2063, 2104, 2114, 2120, 2123, 2129, 2136, 2137, 2150, 2151, 2152, 2161, 2175, 2185, 2189, 2203, 2232, 2236, 2240, 2245, 2249, 2254, 2259, 2261, 2274, 2283, 2286, 2290, 2297, 2300, 2301, 2302, 2306, 2311, 2316, 2323, 2328, 2339, 2345, 2349, 2350, 2352, 2356, 2362, 2364, 2368, 2372, 2409, 2412, 2413, 2414, 2427, 2445, 2464, 2471, 2474, 2480, 2488, 2508, 2530, 2543, 2547, 2562, 2566, 2568, 2572, 2573, 2582, 2589, 2601, 2606, 2620, 2621, 2630, 2632, 2639, 2653, 2679, 2685, 2687, 2694, 2700, 2715, 2731, 2745, 2746, 2750, 2761, 2765, 2771, 2783, 2785, 2787, 2798, 2799, 2801, 2812, 2817, 2825, 2842, 2844, 2845, 2846, 2852, 2863, 2879, 2884, 2890, 2902, 2903, 2929, 2937, 2940, 2943, 2951, 2986, 2995, 3001, 3005, 3022, 3041, 3049, 3053, 3055, 3062, 3072, 3074, 3076, 3082, 3084, 3093, 3101, 3113, 3131, 3132, 3137, 3138, 3151, 3153, 3155, 3158, 3165, 3166, 3169, 3175, 3176, 3178, 3197, 3198, 3208, 3220, 3235, 3269, 3272, 3279, 3284, 3312, 3332, 3334, 3337, 3340, 3345, 3358, 3366, 3371, 3374, 3389, 3392, 3394, 3400, 3407, 3409, 3412, 3424, 3435, 3439, 3443, 3448, 3450, 3454, 3458, 3466, 3467, 3477, 3489, 3492, 3493, 3498, 3502, 3507, 3529, 3539, 3543, 3544, 3548, 3565, 3570, 3575, 3579, 3593, 3617, 3622, 3625, 3628, 3630, 3635, 3644, 3648, 3655, 3664, 3667, 3677, 3678, 3697, 3704, 3705, 3716, 3719, 3721, 3730, 3734, 3737, 3741, 3747, 3757, 3772, 3803, 3816, 3829, 3832, 3838, 3840, 3844, 3845, 3846, 3853, 3875, 3876, 3899, 3900, 3906, 3919, 3922, 3924, 3936, 3958, 3974, 3987, 3990, 3998, 4008, 4009, 4020, 4023, 4026, 4029, 4040, 4045, 4066, 4073, 4078, 4114, 4145, 4149, 4153, 4161, 4165, 4166, 4168, 4169, 4170, 4172, 4176, 4187, 4197, 4214, 4235, 4245, 4249, 4264, 4267, 4297, 4313, 4318, 4320, 4323, 4324, 4348, 4351, 4372, 4380, 4390, 4400, 4401, 4424, 4437, 4443, 4451, 4473, 4479, 4481, 4487, 4495, 4497, 4503, 4511, 4529, 4531, 4541, 4557, 4559, 4596, 4597, 4611, 4612, 4616, 4618, 4630, 4637, 4644, 4656, 4663, 4666, 4700, 4707, 4715, 4731, 4736, 4748, 4750, 4755, 4758, 4772, 4785, 4787, 4793, 4794, 4795, 4797, 4801, 4804, 4816, 4818, 4824, 4831, 4838, 4845, 4850, 4855, 4859, 4863, 4871, 4877, 4884, 4895, 4903, 4904, 4905, 4914, 4915, 4918, 4924, 4926, 4927, 4929, 4935, 4936, 4938, 4945, 4949, 4951, 4954, 4957, 4961, 4963, 4976, 4979, 4985, 4988, 4989, 4993, 4994, 5008, 5014, 5016, 5029, 5035, 5044, 5053, 5073, 5075, 5080, 5087, 5088, 5089, 5100, 5103, 5123, 5124, 5135, 5136, 5144, 5146, 5156, 5170, 5195, 5204, 5212, 5221, 5235, 5246, 5250, 5261, 5264, 5283, 5297, 5301, 5302, 5305, 5319, 5320, 5333, 5335, 5350, 5353, 5361, 5362, 5366, 5371, 5383, 5385, 5397, 5424, 5429, 5490, 5502, 5503, 5537, 5549, 5550, 5570, 5607, 5612, 5627, 5629, 5633, 5646, 5651, 5659, 5663, 5666, 5676, 5679, 5681, 5696, 5702, 5703, 5705, 5706, 5711, 5716, 5726, 5727, 5730, 5735, 5744, 5746, 5755, 5760, 5777, 5787, 5796, 5798, 5817, 5818, 5820, 5822, 5827, 5842, 5854, 5864, 5872, 5874, 5877, 5886, 5901, 5903, 5904, 5918, 5922, 5934, 5939, 5968, 5969, 5977, 5978, 5984, 5985, 5990, 6008, 6011, 6013, 6025, 6037, 6046, 6047, 6062, 6066, 6078, 6089, 6114, 6116, 6119, 6125, 6133, 6143, 6145, 6149, 6152, 6160, 6175, 6184, 6186, 6198, 6202, 6218, 6225, 6234, 6251, 6253, 6262, 6291, 6295, 6297, 6305, 6311, 6312, 6317, 6318, 6322, 6333, 6336, 6342, 6344, 6346, 6348, 6369, 6372, 6383, 6391, 6401, 6407, 6423, 6440, 6444, 6447, 6456, 6468, 6475, 6478, 6485, 6500, 6516, 6519, 6524, 6526, 6539, 6542, 6543, 6544, 6546, 6568, 6578, 6586, 6599, 6604, 6607, 6608, 6621, 6633, 6641, 6642, 6659, 6671, 6674, 6677, 6692, 6704, 6705, 6713, 6716, 6722, 6724, 6726, 6727, 6744, 6745, 6746, 6752, 6756, 6765, 6768, 6770, 6776, 6777, 6780, 6782, 6786, 6804, 6808, 6810, 6811, 6813, 6825, 6834, 6836, 6839, 6841, 6842, 6846, 6851, 6852, 6868, 6869, 6891, 6893, 6900, 6908, 6912, 6916, 6919, 6938, 6960, 6961, 6967, 6968, 6972, 6973, 6979, 6996, 6999, 7002, 7010, 7024, 7030, 7033, 7037, 7040, 7041, 7047, 7051, 7054, 7056, 7060, 7065, 7072, 7076, 7082, 7088, 7093, 7102, 7114, 7123, 7130, 7133, 7135, 7140, 7149, 7156, 7159, 7163, 7164, 7185, 7186, 7199, 7203, 7209, 7216, 7224, 7228, 7229, 7230, 7233, 7256, 7263, 7276, 7282, 7284, 7285, 7288, 7292, 7296, 7297, 7299, 7316, 7317, 7336, 7339, 7343, 7346, 7362, 7365, 7367, 7385, 7408, 7413, 7414, 7421, 7429, 7431, 7432, 7433, 7434, 7438, 7443, 7450, 7451, 7454, 7470, 7483, 7484, 7491, 7497, 7498, 7506, 7510, 7515, 7517, 7521, 7522, 7523, 7524, 7533, 7534, 7547, 7551, 7552, 7555, 7561, 7562, 7565, 7568, 7570, 7572, 7586, 7596, 7601, 7604, 7615, 7619, 7625, 7630, 7632, 7642, 7648, 7654, 7657, 7663, 7664, 7677, 7678, 7679, 7696, 7697, 7708, 7711, 7715, 7719, 7728, 7747, 7758, 7771, 7776, 7777, 7780, 7781, 7786, 7792, 7794, 7797, 7804, 7809, 7815, 7820, 7829, 7837, 7838, 7845, 7847, 7861, 7864, 7865, 7896, 7905, 7912, 7913, 7919, 7924, 7928, 7929, 7932, 7940, 7944, 7950, 7951, 7952, 7961, 7967, 7971, 7973, 7982, 7983, 7984, 8002, 8017, 8044, 8046, 8048, 8049, 8055, 8082, 8091, 8098, 8103, 8105, 8114, 8117, 8126, 8130, 8143, 8156, 8160, 8162, 8165, 8166, 8167, 8171, 8181, 8190, 8191, 8192, 8205, 8210, 8213, 8216, 8218, 8236, 8238, 8245, 8251, 8257, 8260, 8262, 8274, 8288, 8295, 8298, 8299, 8306, 8309, 8316, 8317, 8330, 8332, 8338, 8363, 8366, 8367, 8374, 8382, 8385, 8395, 8403, 8404, 8405, 8417, 8427, 8440, 8441, 8446, 8452, 8459, 8466, 8468, 8476, 8482, 8505, 8509, 8511, 8512, 8520, 8521, 8525, 8544, 8553, 8560, 8562, 8571, 8577, 8594, 8596, 8597, 8601, 8607, 8623, 8636, 8637, 8652, 8664, 8690, 8693, 8694, 8707, 8710, 8712, 8713, 8715, 8717, 8719, 8725, 8728, 8732, 8737, 8748, 8749, 8758, 8763, 8773, 8775, 8783, 8786, 8792, 8793, 8807, 8812, 8813, 8826, 8831, 8861, 8868, 8877, 8880, 8898, 8900, 8905, 8909, 8921, 8928, 8945, 8948, 8949, 8952, 8962, 8969, 8973, 8993, 8996, 8997, 8999, 9001, 9012, 9038, 9048, 9052, 9069, 9070, 9071, 9079, 9097, 9102, 9105, 9107, 9110, 9115, 9117, 9125, 9143, 9161, 9167, 9182, 9183, 9189, 9190, 9203, 9206, 9207, 9225, 9229, 9261, 9264, 9278, 9280, 9292, 9298, 9301, 9302, 9304, 9306, 9308, 9309, 9311, 9314, 9322, 9329, 9332, 9334, 9350, 9353, 9355, 9359, 9360, 9362, 9363, 9364, 9374, 9385, 9397, 9406, 9415, 9421, 9422, 9431, 9432, 9438, 9445, 9450, 9451, 9453, 9456, 9457, 9465, 9466, 9467, 9473, 9480, 9510, 9517, 9519, 9523, 9525, 9526, 9529, 9532, 9541, 9544, 9546, 9547, 9552, 9564
        ];
        $ids = [
            71, 183, 355, 360, 364, 395, 420, 670, 737, 796, 1162, 1448, 1613, 1760,
            2300, 2547, 2573, 2844, 2902, 3169, 3374, 3450, 3705, 4114, 4372, 4473,
            4903, 4935, 5053, 5297, 5984, 6025, 6202, 6225, 6291, 6633, 7033, 7056,
            7088, 7140, 7164, 7285, 7288, 7497, 7534, 7794, 8046, 8167, 8338, 8452,
            8525, 8715, 8717, 8868, 8928, 9125, 9143, 9529
        ];
        $data = UserMedia::query()
            ->where(['document_id'=>184])
            ->whereIn('mediaable_id',$ids)
            ->get();

        $aarr = [];
        foreach($data as $item){
            $aarr[] = [
                'id' => $item->id,
              'link'  => url($item->file)
            ];
        }

        return $aarr;
//        $labels = Label::query()->get();
//        foreach ($labels as $label) {
//            Label::query()->where('id', $label->id)
//                ->update([
//                    'min_step_duration' => $label->step_duration,
//                    ]);
//        }
        abort(403);

        $tomorrow = Carbon::today()->addDays(-1)->toDateString();

        $records = Apply::where(function ($q) use ($tomorrow) {
            $q->whereNotNull('contract_renewal_end_date')
                ->whereDate('contract_renewal_end_date', $tomorrow);
        })->orWhere(function ($q) use ($tomorrow) {
            $q->whereNull('contract_renewal_end_date')
                ->whereDate('contract_end_date', $tomorrow);
        })->get();

        return $records;
        return abort(403);
        return 1;
        $date = '2025/06/01';
        $apply = Apply::query()
            ->whereDate('contract_end_date', $date)
            ->orWhereDate('contract_renewal_end_date', $date)
            ->first();

        $labelIDs = [450, 430, 158, 176, 79, 161, 164, 167, 390, 380, 415, 399, 361, 332, 349, 222, 370, 26];

        $list = ApplyLabelDuration::query()->whereIn('label_id', $labelIDs)->where(['is_active' => 1])->get();

        return success_true($list);


        //        ini_set('memory_limit', '1G');
        //        ini_set('max_execution_time', 300);
        //         User::each(f unction ($u) {
        //            Auth::login($u);
        //            Auth::logout();
        //        });
        $list = Installment::query()
            ->where(['status' => 'Unpaid'])
            ->whereIn('category_id', [5, 6, 7, 8, 9, 148, 149, 150, 151, 152, 153, 154, 155, 156])
            ->get();

        return $list->count();
        foreach ($list as $item) {

            $installment = Installment::query()->where('id', $item->id)->first();

            $category = Category::query()->where(['id' => $installment->category_id])->first();

            $user = User::query()->where(['id' => $installment->user_id])->first();

            $visa_id = $installment->visa_id;

            $deposit_id = '1' . ($visa_id < 10 ? '0' . $visa_id : $visa_id) . ($category ? $category->symbol : '') . ($user ? $user->national_code : '');

            $installment->update(['deposit_id' => $deposit_id]);
        }
        dd(1);
        //        $lastActivity = Auth::user()->last_activity;

        //            dd($lastActivity);
        // اگر زمان فعالیت آخر موجود باشد
        if ($lastActivity) {
            $elapsedTime = Carbon::parse($lastActivity)->diffInMinutes(Carbon::now());
            //            $elapsedTime = Carbon::now()->diffInMinutes(Carbon::createFromTimestamp($lastActivity));

            // بررسی زمان (بیشتر از 1440 دقیقه)
            // hour * min
            if ($elapsedTime > (8 * 60)) { // 24 ساعت = 1440 دقیقه
                Auth::logout();
                return redirect('/login')->with('error', 'شما بیش از 3 ساعت غیرفعال بودید و از حساب کاربری خود خارج شدید.');
            }
        } else {
            Auth::user()->update(['last_activity' => Carbon::now()]);
        }
        dd(1);
        //        $list = LastActivityLogs::query()->where(['path'=>'dashboard'])->orderBy('id','ASC')->get();
        //        foreach ($list as $log) {
        //            User::query()->where(['id'=>$log->user_id])->update(['last_login'=>$log->created_at]);
        //        }
        //        dd($list);
        //        return \Maatwebsite\Excel\Facades\Excel::download(new ApplyContractExport($request), 'users.xlsx');
        $now = Carbon::now();

        $list = ApplyAssessment::query()
            ->whereNotNull('appraiser_organization_comment_date')
            ->get();
        if (sizeof($list) > 0) {
            foreach ($list as $item) {
                $comment_date = Carbon::parse($item->appraiser_organization_comment_date);
                return [
                    'a' => $now->diffInDays($comment_date, true),
                    'i' => $comment_date,
                ];
                if ($now->diff($comment_date)->days > 7) {
                    return [
                        'a' => $now->diff($comment_date)->days,
                        'i' => $now->diff($comment_date)->days,
                    ];
                }
            }
        }
        return $list;
        dd(1);

        return abort(404);
        $getSugg = CriticsAndSuggestions::query()->limit(10)->get();

        foreach ($getSugg as $sugg) {

            $prompt = "
    Analysed the following text into one of these categories: Satisfied, Question, Criticism:

    Text: \"{$sugg->content}\"

    Analysed:
    ";

            $result = OpenAI::chat()
                ->create([
                             'model' => 'gpt-3.5-turbo',
                             'messages' => [
                                 ['role' => 'user', 'content' => $prompt],
                             ],
                         ]);

            return $result->choices[0]->message->content;
        }

        return $getSugg;
        return abort(403);
        $applyAssessments = ApplyAssessment::query()->whereNull('complete_document_date')
            ->get(['id', 'assessment_submit_date', 'complete_document_date', 'assessment_result']);

        foreach ($applyAssessments as $AA) {
            if ($AA->assessment_result != null) {
                if ($AA->complete_document_date == null && $AA->assessment_submit_date != null) {
                    ApplyAssessment::query()
                        ->where(['id' => $AA->id])
                        ->update(['complete_document_date' => $AA->assessment_submit_date]);
                }
            }
        }
        return 1;//$applyAssessment->count();

        ini_set('memory_limit', '1G');
        ini_set('max_execution_time', 300);

        $applies = Apply::query()->get(['id', 'contract_start_date', 'contract_end_date', 'delivery_date_to_executive', 'delivery_date_to_client', 'visa_id']);

        foreach ($applies as $apply) {
            //check contract start date
            if ($apply->contract_start_date == null) {
                $getLineupID = $this->findContractStartID($apply->visa_id);
                if ($getLineupID) {
                    $getDateFromLineup = ApplyLineup::query()->where(['lineup_id' => $getLineupID, 'apply_id' => $apply->id])->first();
                    if ($getDateFromLineup && !empty($getDateFromLineup->date)) {
                        Apply::query()->where(['id' => $apply->id])
                            ->update(['contract_start_date' => $getDateFromLineup->date]);
                    }
                }
            }

            //check contract end date
            if ($apply->contract_end_date == null) {
                $getLineupID = $this->findContractEndID($apply->visa_id);
                if ($getLineupID) {
                    $getDateFromLineup = ApplyLineup::query()->where(['lineup_id' => $getLineupID, 'apply_id' => $apply->id])->first();
                    if ($getDateFromLineup && !empty($getDateFromLineup->date)) {
                        Apply::query()->where(['id' => $apply->id])
                            ->update(['contract_end_date' => $getDateFromLineup->date]);
                    }
                }
            }

            //check DeliveryToClientID
            if ($apply->delivery_date_to_client == null) {
                $getLineupID = $this->findDeliveryToClientID($apply->visa_id);
                if ($getLineupID) {
                    $getDateFromLineup = ApplyLineup::query()->where(['lineup_id' => $getLineupID, 'apply_id' => $apply->id])->first();
                    if ($getDateFromLineup && !empty($getDateFromLineup->date)) {
                        Apply::query()->where(['id' => $apply->id])
                            ->update(['delivery_date_to_client' => $getDateFromLineup->date]);
                    }
                }
            }

            //check DeliveryToExecutiveID
            if ($apply->delivery_date_to_executive == null) {
                $getLineupID = $this->findDeliveryToExecutiveID($apply->visa_id);
                if ($getLineupID) {
                    $getDateFromLineup = ApplyLineup::query()->where(['lineup_id' => $getLineupID, 'apply_id' => $apply->id])->first();
                    if ($getDateFromLineup && !empty($getDateFromLineup->date)) {
                        Apply::query()->where(['id' => $apply->id])
                            ->update(['delivery_date_to_executive' => $getDateFromLineup->date]);
                    }
                }
            }

            //            $applies->save();
        }
        return 1;


        return abort(403);
        $email = Mail::to('mehrdadshirvan@gmail.com')->send(new UserAuthLoginNotificationEmail(123456));
        dd($email);
        return 1;

        $salt = '7f38d9f4df88be71d8cbda940c78cc08578a37f29e20b706b9b221fe49ad8219';
        $message = "Hello there";

        $encodedMessage = encodeMessage($message, $salt);
        echo 'Encoded: ' . "<pre>$encodedMessage</pre>" . "<br/><br/>"; // Encoded output

        $decodedMessage = decodeMessage($encodedMessage, $salt);
        echo 'Decoded: ' . $decodedMessage; // Should output the original Persian message
    }


    private function findContractStartID($VisaId)
    {
        if ($VisaId == 6) return 42; //skill
        if ($VisaId == 1) return 89; // 888
        if ($VisaId == 3) return 87;  //188
        if ($VisaId == 8) return 88;  //student
        if ($VisaId == 9) return 90;  //Spouse Assessment
        if ($VisaId == 10) return 98;  //Partner (Provisional and Migrant)
        if ($VisaId == 11) return 107;  //EOI to Skilled
        if ($VisaId == 12) return 118;  //Student Guardian
        if ($VisaId == 15) return 127;  //Visitor
        if ($VisaId == 9 || $VisaId == 17) return 145;  //Spouse Assessment,Assessment
        //Employer Nomination Scheme,Skills in Demand,Skilled Employer Sponsored
        if ($VisaId == 16 || $VisaId == 19 || $VisaId == 18) return 149;
        return null;
    }

    private function findContractEndID($VisaId)
    {
        if ($VisaId == 6) return 91; //skill
        if ($VisaId == 8) return 97;  //student
        if ($VisaId == 11) return 108;  //EOI to Skilled
        if ($VisaId == 12) return 119;  //Student Guardian
        if ($VisaId == 15) return 128;  //Visitor
        if ($VisaId == 9 || $VisaId == 17) return 143;  //Spouse Assessment,Assessment
        //Employer Nomination Scheme,Skills in Demand,Skilled Employer Sponsored
        if ($VisaId == 16 || $VisaId == 19 || $VisaId == 18) return 150;
        return null;
    }

    private function findDeliveryToExecutiveID($VisaId)
    {
        if ($VisaId == 6) return 139; //skill
        if ($VisaId == 8) return 139;  //student
        if ($VisaId == 11) return 139;  //EOI to Skilled
        if ($VisaId == 9 || $VisaId == 17) return 139;  //Spouse Assessment,Assessment
        //Employer Nomination Scheme,Skills in Demand,Skilled Employer Sponsored
        if ($VisaId == 16) return 151;
        return null;
    }

    private function findDeliveryToClientID($VisaId)
    {
        if ($VisaId == 6) return 115; //skill
        if ($VisaId == 8) return 115;  //student
        if ($VisaId == 11) return 115;  //EOI to Skilled
        if ($VisaId == 9 || $VisaId == 17) return 115;  //Spouse Assessment,Assessment
        return null;
    }


}
