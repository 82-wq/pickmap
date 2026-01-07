<?php


namespace App\Traits;


trait MakeSpanColorTrait
{
    public function makeSpan($status, $type = 'bg-soft', $extraClass = '')
    {
        $textGroups = [
            'notAccepted'              => 'danger',
            'accepted'                 => 'success',
            'active'                   => 'success',
            'open'                     => 'success',
            'close'                    => 'danger',
            'InvoiceAndReceipt'        => 'success',
            'PaidAndReceipt'           => 'primary',
            'Pending'                  => 'info',
            'Unpaid'                   => 'danger',
            'AskingForPayment'         => 'danger',
            'DifficultyPaying'         => 'danger',
            'reject'                   => 'danger',
            'pendding'                 => 'blue',
            'processing'               => 'primary',
            'accept'                   => 'success',
            'suspend'                  => 'danger',
            'fake'                     => 'danger',
            'Read'                     => 'success',
            'Unread'                   => 'danger',
            'danger'                   => 'danger',
            'normal'                   => 'info',
            'waiting'                  => 'blue',
            'Yes'                      => 'success',
            'No'                       => 'danger',
            'Done'                     => 'success',
            'introductionswaiting'     => 'blue',
            'introductionsaccepted'    => 'success',
            'introductionscommission'  => 'success',
            'introductionsnotAccepted' => 'danger',
            'introductionsprocessing'  => 'primary',
            'introductionspending'     => 'primary',
            'introductionspaid'        => 'success',
            'introductionscancelled'   => 'danger',
            'executionAgent888'        => 'primary',
            'executionAgent188'        => 'primary',
            'auditAgent'               => 'primary',
            'accountantAgent'          => 'primary',
            'lawyerAgent'              => 'primary',
            'executionAgent'           => 'danger',
            'execution188'             => 'danger',
            'execution'                => 'danger',
            'accounting'               => 'danger',
            'admin'                    => 'success',
            'client'                   => 'info',
            'superAdmin'               => 'dark',
            'New'                      => 'blue',
            'Answered'                 => 'success',
            'borrow'                   => 'info',
            'installment'              => 'danger',
            'thirdparty'               => 'success',
            'no one'                   => 'dark',
            'submit'                   => 'success',
            'yes'                      => 'success',
            'no'                       => 'secondary',
            'not submit'               => 'danger',
            'vital'                       => 'danger',
            'important'                       => 'warning',
            'in_progress'                       => 'success',
            'granted'                       => 'success',
            'refused'                       => 'info',
            'pend'                       => 'warning',
            'rescinded'                       => 'danger',
        ];
        $color = isset($textGroups[$status]) ? $textGroups[$status] : 'secondary';
        if ($type == 'text') {
            $class = 'text-' . $color;
        }
        elseif ($type == 'bg-soft') {
            $class = 'badge bg-soft-' . $color . ' text-' . $color;
        }
        else {
            $class = 'badge bg-' . $color;
        }
        $result = '<span class="font-14 fw-normal ' . $extraClass . ' ' . $class . '">' . __($status) . '</span>';
        return $result;
    }

    public function makeFullLabelSpan($label)
    {
        $result = '';
        if (!empty($label)) {
            $result = '<span class="badge p-1 text-center" style="background:' . $label->bg_color . ';color:' . $label->text_color . '">' . __($label->full_name) . '</span>';
        }
        return $result;
    }


    public function makeLabelSpan($label)
    {
        $result = '';
        if (!empty($label)) {
            $result = '<span class="badge p-1 text-center" style="background:' . $label->bg_color . ';color:' . ($label->text_color??$label->auto_text_color) . '">' . __($label->name) . '</span>';
        }
        return $result;
    }

    public function makeEnLabelSpan($label)
    {
        $result = '';
        if (!empty($label)) {
            $result = '<span class="badge p-1 text-center" style="background:' . $label->bg_color . ';color:' . ($label->text_color??$label->auto_text_color) . '">' . __($label->en_name) . '</span>';
        }
        return $result;
    }

    public function makeCustomSpan($text, $class, $style = '')
    {
        $result = '<span class="' . $class . '" style="' . $style . '">' . __($text) . '</span>';
        return $result;
    }

    public function makeBadge($count, $rounded = true, $bg_color = "bg-danger", $width = 'auto')
    {
        $result = '';
        if (!empty($count)) {
            $result = '<span class="badge ' . ($rounded ? 'rounded-circle' : '') . ' noti-icon-badge ' . $bg_color . '"  style="width: ' . $width . ';font-size:13px">' . $count . '</span> ';
        }
        return $result;
    }

}
