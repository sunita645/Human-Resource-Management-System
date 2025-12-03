<?php
namespace App\Exports;
use App\Models\ManagerModel;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Request;

class ManagerExport implements FromCollection, ShouldAutoSize,WithMapping,WithHeadings{

    public function collection(){
        $request = Request::all();
        return ManagerModel::getRecord($request);
    }

    protected $index = 0;

    public function map($user):array{
      $create_At = date('d-m-Y', strtotime($user->created_at));

        return[
            ++$this->index,
            $user->id,
            $user->manager_name,
            $user->manager_email,
            $user->manager_mobile,
             $create_At
        ];
    }

    public function headings():array{
        return[
            'S.NO',
            'Table ID',
            'Manager Name',
            'Manager Email',
            'Manager Mobile',
            'Create Date'
        ];
    }
}

?>