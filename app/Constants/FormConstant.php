<?php



namespace App\Constants;
class FormConstant
{
    const TYPE_Input       = 'input';
    const TYPE_Textarea    = 'textarea';
    const TYPE_Date        = 'date';
    const TYPE_File        = 'file';
    const TYPE_Checkbox    = 'checkbox';
    const TYPE_MultiSelect = 'multiselect';
    const TYPE_Radio       = 'radio';
    const TYPE_Done        = 'done';
    const TYPE_HTML        = 'html';

    const TYPES = [
        //self::TYPE_Done,
        self::TYPE_Checkbox,
        self::TYPE_Input,
        self::TYPE_Textarea,
        self::TYPE_Date,
        self::TYPE_File,
        self::TYPE_Radio,
        self::TYPE_HTML,
        self::TYPE_MultiSelect,
    ];


    const FORMAT_Email  = 'email';
    const FORMAT_String = 'string';
    const FORMAT_Phone  = 'phone';
    const FORMAT_Number = 'number';

    const FORMAT_FIELD_INPUT = [
        ["value" => self::FORMAT_Email, "min" => 1, "max" => 191],
        ["value" => self::FORMAT_Phone, "min" => 10, "max" => 16],
        ["value" => self::FORMAT_Number, "min" => 1, "max" => 191],
        ["value" => self::FORMAT_String, "min" => 1, "max" => 191],
    ];


    const MASK_MOBILE_IRAN = '(+98) 000-000-0000';
    const MASK_MOBILE_AUSTRALIA = '(+61) 0-0000-0000';
    const MASKS = [
        self::MASK_MOBILE_IRAN,
        self::MASK_MOBILE_AUSTRALIA,
    ];

    const FILE_TYPE_Video    = 'video';
    const FILE_TYPE_Image    = 'image';
    const FILE_TYPE_Audio    = 'audio';
    const FILE_TYPE_Document = 'document';

    const FORMAT_FILE_VIDEO_FORMAT    = ['mp4', 'mov', 'mkv', 'avi'];
    const FORMAT_FILE_IMAGE_FORMAT    = ['jpg', 'jpeg', 'png'];
    const FORMAT_FILE_AUDIO_FORMAT    = ['mp3', 'm4a', '3gp'];
    const FORMAT_FILE_DOCUMENT_FORMAT = ['pdf', 'docx','dotx', 'xlsx', 'xlsm', 'xls', 'xls', 'doc', 'csv'];

    const FILE_TYPES = [
        self::FILE_TYPE_Image,
        self::FILE_TYPE_Video,
        self::FILE_TYPE_Document,
        self::FILE_TYPE_Audio,
    ];

}
