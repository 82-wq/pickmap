<?php


namespace App\Traits;


trait MakeHtmlTagTrait
{
    public function makeUserAvatar($url)
    {
        return $this->makeImageTag($url,'img-circle rounded-circle','user avatar','40px','40px');
    }

    public function makeImageTag($src,$class,$alt='',$width='',$height='')
    {
        return '<img width="'.$width.'" height="'.$height.'" class="'.$class.'" src="' . $src . '" alt="'.$alt.'" title="'.$alt.'" />';
    }

    public function makeATag($href = '',$text = '',$class = '')
    {
        return '<a class="'.$class.'" href="' . $href . '" >'.$text.'</a>';
    }

    public function makeTooltip($text,$numberCharacter=50)
    {
        return '<p data-bs-toggle="tooltip" data-bs-placement="top"  data-bs-html="true" title="'.shortText($text, $numberCharacter*4).'" style="margin-bottom:0px;">'.shortText($text, $numberCharacter).'</p>';
    }

    public function makeBadgeTooltip($title,$text)
    {
        return '<p data-bs-toggle="tooltip" data-bs-placement="top"  data-bs-html="true" title="'.$text.'" style="margin-bottom:0px;"><span class="font-14 fw-normal badge bg-danger">' . $title . '</span></p>';
    }


    public function makeAppendText($text,$Append,$isSpace=true)
    {
        return (!empty($text) ? $text : 0) .($isSpace ? ' ' : '') . $Append;
    }

}
