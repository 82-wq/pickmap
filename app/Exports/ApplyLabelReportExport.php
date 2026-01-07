<?php

namespace App\Exports;

use App\Models\Apply;
use App\Models\ApplyLabelDuration;
use App\Models\Label;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class ApplyLabelReportExport implements FromCollection, WithHeadings, WithStyles, WithEvents, ShouldAutoSize
{
    use Exportable;

    private $request;

    public function __construct($request)
    {
        $this->request = $request ?? null;
    }

    public function collection()
    {
        $visaId = (int) $this->request->visa_id;
        $operatorId = (int)  $this->request->operator_id;


        $labels = Label::query()
            ->where(['visa_id' => $visaId])
            ->orderBy('position', 'ASC')
            ->select(['id','name','bg_color','text_color'])
            ->get();

        $applies = Apply::query()
            ->where('visa_id', $visaId)
            ->where('operator_id', $operatorId)
            ->select(['id',
                      'visa_id',
                      'operator_id',
                      'user_id',
                      'label_id',
                      'status',
                      'sign_contract_date',
                      'contract_start_date',
                      'delivery_date_to_executive'
                     ])
            ->with([
                       'user:id,first_name,last_name',
                       'label:id,name'
                   ])
            ->get();

        // یکجا گرفتن ApplyLabelDurations های مربوطه
        $applyIds = $applies->pluck('id')->toArray();

        $applyLabelDurations = ApplyLabelDuration::query()
            ->whereIn('apply_id', $applyIds)
            ->select(['apply_id', 'label_id', 'created_at', 'extends_date'])
            ->orderBy('created_at', 'ASC')
            ->get()
            ->groupBy(function ($item) {
                return $item->apply_id . '_' . $item->label_id;
            });

        $arr = [];

        foreach ($applies as $k => $apply) {
            $arr[$k] = [
                $apply->user->full_name ?? '---',
                $apply->label->name ?? '--',
                $apply->status ?? '--',
                $apply->show_sign_contract_date ?? '--',
                $apply->show_contract_start_date ?? '--',
                $apply->show_delivery_date_to_executive ?? '--',
            ];

            foreach ($labels as $label) {
                $key = $apply->id . '_' . $label->id;
                $durations = $applyLabelDurations->get($key);

                $firstDuration = $durations ? $durations->first() : null;
                $lastDuration = $durations ? $durations->last() : null;
                $createdAt = $firstDuration ? $firstDuration->show_created_at : '';
                $diff = $lastDuration && $firstDuration
                    ? Carbon::parse($lastDuration->exit_date)->diffInDays(Carbon::parse($firstDuration->created_at), true)
                    : '';
                $extends = $durations ? $durations->sum('extends_date') : 0;


                array_push($arr[$k], $createdAt);
                array_push($arr[$k], $diff ? round($diff) : '');
                array_push($arr[$k], $extends > 0 ? ("\t+" . $extends) : '');
                array_push($arr[$k], ''); // ستون فاصله

            }
        }

        return collect($arr);
    }

    public function headings(): array
    {
        $arr = [
            'کلاینت',
            'مرحله فعلی پرونده',
            'وضعیت اجرایی پرونده',
            'امضای قرارداد',
            'شروع قرارداد و تایید مالی',
            'تحویل به اجرا',
        ];

        $labels = Label::query()
            ->where(['visa_id' => $this->request->visa_id])
            ->orderBy('position', 'ASC')
            ->pluck('name');

        foreach ($labels as $label) {
            array_push($arr, $label);
            array_push($arr, 'حضور در مرحله');
            array_push($arr, 'اضافه شده');
            array_push($arr, '');
        }

        return $arr;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $worksheet = $event->sheet->getDelegate();
                // فریز کردن ردیف و ستون در صورت نیاز
                $worksheet->freezePane('B2');

                // فعال‌سازی AutoFilter روی همه ستون‌ها
                $highestColumn = $worksheet->getHighestColumn();
                $highestRow = $worksheet->getHighestRow();
                $worksheet->setAutoFilter("A1:{$highestColumn}{$highestRow}");

                // رنگ‌آمیزی یکی درمیون (خاکستری روشن) از ردیف 2 به بعد
                for ($row = 2; $row <= $highestRow; $row++) {
                    if ($row % 2 == 0) { // اگر زوج است
                        $range = "A{$row}:{$highestColumn}{$row}";
                        $worksheet->getStyle($range)->getFill()->setFillType(Fill::FILL_SOLID)
                            ->getStartColor()->setARGB('FFF7F7F7'); // خاکستری خیلی روشن
                    }
                }


                /**
                 * 🎨 رنگ‌بندی ستون‌های مرتبط با هر Label
                 */
                $labels = \App\Models\Label::query()
                    ->where(['visa_id' => $this->request->visa_id])
                    ->orderBy('position', 'ASC')
                    ->get(['bg_color', 'text_color']);

                $baseColumns = 6; // ستون‌های اولیه بدون Label ها
                $columnsPerLabel = 4; // برای هر Label چهار ستون اضافه می‌شود

                foreach ($labels as $index => $label) {
                    // فقط 3 ستون اول رنگ شوند
                    for ($i = 0; $i < 3; $i++) {
                        $columnIndex = $baseColumns + ($index * $columnsPerLabel) + 1 + $i;
                        $columnLetter = Coordinate::stringFromColumnIndex($columnIndex);

                        $range = "{$columnLetter}2:{$columnLetter}{$highestRow}";

                        $bgColor = $label->bg_color ? str_replace('#', 'FF', $label->bg_color) : 'FFFFFFFF';
                        $textColor = $label->text_color ? str_replace('#', 'FF', $label->text_color) : 'FF000000';

                        $worksheet->getStyle($range)->getFill()->setFillType(Fill::FILL_SOLID)
                            ->getStartColor()->setARGB($bgColor);

                        $worksheet->getStyle($range)->getFont()->getColor()->setARGB($textColor);
                    }
                }

                /**
                 * 🌿 اضافه کردن Border به همه محدوده‌ها برای حفظ مرزبندی
                 */
                $rangeAll = "A1:{$highestColumn}{$highestRow}";
                $worksheet->getStyle($rangeAll)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN)
                    ->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FFCCCCCC')); // خاکستری ملایم
            },
        ];
    }

    public function styles(Worksheet $sheet)
    {
        //$sheet->setRightToLeft(true);
        // گرفتن بالاترین ستون استفاده‌شده
        $highestColumn = $sheet->getHighestColumn();
        $highestRow = $sheet->getHighestRow();

        // محدوده هدرها (ردیف اول)
        $headerRange = "A1:{$highestColumn}1";

        // محدوده‌ای که می‌خواهید وسط‌چین شود
        $cellRange = "A1:{$highestColumn}{$highestRow}";

        // وسط‌چین کردن کل محدوده
        $sheet->getStyle($cellRange)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);


        // رنگ پس‌زمینه خاکستری روشن
        $sheet->getStyle($headerRange)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        $sheet->getStyle($headerRange)->getFill()->getStartColor()->setARGB('f3f7f9');

        // افزایش ارتفاع ردیف اول
        $sheet->getRowDimension(1)->setRowHeight(30); // ارتفاع به دلخواه، مثلا 30


        return [];
    }
}
