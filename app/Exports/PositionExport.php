<?php
namespace App\Exports;
use App\Models\PositionModel;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Request;

class PositionExport implements FromCollection, ShouldAutoSize,WithMapping,WithHeadings{

    public function collection(){
        $request = Request::all();
        return PositionModel::getRecord($request);
    }

    protected $index = 0;

    public function map($user):array{
      $created_At = date('d-m-Y H:s:i', strtotime($user->created_at));
      $updated_At = date('d-m-Y H:s:i', strtotime($user->updated_At));


        return[
            ++$this->index,
            $user->id,
            $user->position_name,
            $user->daily_rate,
            $user->monthly_rate,
            $user->working_days_per_month,
             $created_At,
             $updated_At
        ];
    }

    public function headings():array{
        return[
            'S.NO',
            'Table ID',
            'Position Name',
            'Daily Rate',
            'Monthly Rate',
            'Working Days Per Month',
            'Created At',
            'Updated At'
        ];
    }
}

?>