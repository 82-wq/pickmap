<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Exception;

class ChangeAllFormat
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure                 $next
     *
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        try {
            $this->getDate($request, 'date');
            $this->getDate($request, 'end_date_period');
            $this->getDate($request, 'date_used');
            $this->getDate($request, 'maximum_usage_time');
            //$this->getDate($request, 'reminder_date');
            $this->getDate($request, 'from_date');
            $this->getDate($request, 'to_date');
            $this->getDate($request, 'birth_date');
            $this->getDate($request, 'death_date');
            $this->getDate($request, 'passport_expired_at');
            $this->getDate($request, 'married_at');
            $this->getDate($request, 'change_at');
            $this->getDate($request, 'get_at');
            $this->getDate($request, 'enter_country_at');
            $this->getDate($request, 'exit_country_at');
            $this->getDate($request, 'rejected_at');
            $this->getDate($request, 'get_certificate_at');
            $this->getDate($request, 'certificate_expired_at');
            $this->getDate($request, 'training_from_date');
            $this->getDate($request, 'training_to_date');
            $this->getDate($request, 'divorced_at');
            $this->getDate($request, 'assessment_date');
        } catch (Exception $exception) {
            return success_false(
                $exception->getMessage() .
                ' format is incorrect', $exception->getCode());
        }
        return $next($request);
    }


    private function getDate($request, $fieldName)
    {
        if ($request->has($fieldName) && !empty($request->get($fieldName))) {
            try {
                $newFormat = Carbon::createFromFormat(UserCustomFormat(false), $request->get($fieldName))->format('Y-m-d');
                $request->merge([
                    $fieldName => $newFormat,
                ]);
            } catch (Exception $exception) {
                throw new Exception($fieldName, 422);
            }
        }
    }
}
