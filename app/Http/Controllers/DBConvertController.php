<?php

namespace App\Http\Controllers;


use App\Models\Apply;
use App\Models\Country;
use App\Models\Document;
use App\Models\Form;
use App\Models\Media;
use App\Models\Reservation;
use App\Models\ReservationSession;
use App\Models\Service;
use App\Models\Structure;
use App\Models\User;
use App\Models\UserStructure;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use phpDocumentor\Reflection\Types\Null_;


class DBConvertController extends Controller
{
    public function index()
    {
        abort(403);
//        return 1;


//        App::setLocale('fa');
//        return $this->ConvertMediaUser();
    }

    public function convertServiceReservition()
    {
        $service = Service::query()->where('id', 90)->first();
        $reservations = Reservation::where('service_id', 90)->with('reservationSessions')->get();
        $result = [];
        foreach ($reservations as $reservation) {
            //            return $reservation;
            $old_price = ($reservation->original_price * $reservation->discount_percent) / 100;
            $new_price = (500 * $reservation->discount_percent) / 100;
            $final_price = $new_price - $old_price;
            $apply = Apply::where('id', $reservation->apply_id)->first();
            $is_convert = false;
            if ($final_price <= $apply->balance_gift_wallet) {
                $is_convert = true;
                $reservation->update(['original_price' => 500, 'max_amount' => 5]);
                ReservationSession::insert([
                    'reservation_id' => $reservation->id,
                    'session_number' => 5,
                    'participate'    => 0
                ]);
                $apply->increment('use_gift_wallet', $final_price);

            }
            $result[] = [
                'is_convert'          => $is_convert,
                'id'                  => $reservation->id,
                'apply_id'            => $reservation->apply_id,
                'final_price'         => $final_price,
                'balance_gift_wallet' => $apply->balance_gift_wallet,
                'apply'               => $apply,
            ];
        }
        $reservations = Reservation::where('service_id', 90)->with('reservationSessions')->get();
        return ['count' => count($result), 'result' => $result,'okey'=>$reservations];
    }

    public function convertPath()
    {
        $applies = Apply::get();
        $result = [];
        foreach ($applies as $apply) {
            $new_state_requirements = str_replace('/filemanager/filemanager/', '/filemanager/', $apply->state_requirements);
            $new_en_state_requirements = str_replace('/filemanager/filemanager/', '/filemanager/', $apply->en_state_requirements);

            $result[] = [
                'state_requirements'        => $apply->state_requirements,
                'en_state_requirements'     => $apply->en_state_requirements,
                'new_state_requirements'    => $new_state_requirements,
                'new_en_state_requirements' => $new_en_state_requirements,
            ];

            $apply->update([
                'state_requirements'    => $new_state_requirements,
                'en_state_requirements' => $new_en_state_requirements,
            ]);
        }
        return ['count' => count($result), 'result' => $result];
    }

    public function ConvertMediaUser()
    {
    }

    public function ConverConvert(Request $request)
    {
        //        $numOld = "2712345678";
        //        $num = preg_replace('/^(?:\+?27|0)?/','+27', $numOld);
        //        return $num;

        $countries = Country::get();
        $c = [];
        foreach ($countries as $country) {
            $phone = $this->changePhoneNumber($country->phonecode);
            $country->update(['phone' => $phone]);
            $c[] = [
                'name'      => $country->name,
                "phonecode" => $country->phonecode,
                "phone"     => $phone
            ];
        }

        $users = User::get();
        $u = [];
        foreach ($users as $user) {
            if (!empty($user->country_code)) {
                $country_code = $this->changePhoneNumber($user->country_code);
                $u[] = [
                    'name'              => $user->full_name,
                    "country_code"      => $user->country_code,
                    "country_code_okey" => $country_code
                ];
                $user->update(['country_code' => $country_code]);
            }

        }
        return ['country' => $c, 'users' => $u];
    }

    public function changePhoneNumber($phone)
    {
        $oneFirstCharacter = substr($phone, 0, 1);
        $towFirstCharacter = substr($phone, 0, 2);
        if ($oneFirstCharacter == '+') {
            return $phone;
        }
        elseif ($towFirstCharacter == "00") {
            return "+" . substr($phone, 2);
        }
        elseif ($oneFirstCharacter == '0') {
            return "+" . substr($phone, 1);
        }
        else {
            return "+" . $phone;
        }
    }

    public function ConvertFormRadio(Request $request)
    {
        $forms = Form::where('type', 'radio')->get();
        $structure = Structure::whereIn('form_id', $forms->pluck('id'))->with(['form', 'amount'])->get();
        $structures = UserStructure::whereIn('structure_id', $structure->pluck('id'))->with(['structure.form'])->get();
        //        return $structures;
        $NotAmountResult = [];
        $OtherResult = [];
        $OkeyResult = [];
        $ErrorResult = [];
        foreach ($structures as $item) {
            $amount = $item->value;
            if ($amount == Null) {
                $NotAmountResult[] = $item;
            }
            else {
                $optionsJson = collect($item->structure->form->options_json);
                foreach ($optionsJson as $option) {
                    if ($option["en_name"] == $amount || $option["fa_name"] == $amount) {
                        //                        $item->update(['value'=>$option['key']]);
                        $ErrorResult[] = ["true_select" => $option['key'], 'item' => $item];
                        break;
                    }
                    if ($option["key"] == $amount) {
                        $OkeyResult[] = $item;
                        break;
                    }
                }
            }
        }
        return [
            'all'                   => $structures->count(),
            'NotAmountResult_count' => count($NotAmountResult),
            'ErrorResult_count'     => count($ErrorResult),
            'OkeyResult_count'      => count($OkeyResult),
            'OtherResult_count'     => count($OtherResult),
            'ErrorResult'           => $ErrorResult,
            'OkeyResult'            => $OkeyResult,
            'OtherResult'           => $OtherResult,
            'NotAmountResult'       => $NotAmountResult,
        ];
    }


}
