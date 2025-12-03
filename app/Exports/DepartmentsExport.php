<?php
namespace App\Exports;
use App\Models\DepartmentsModel;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Request;

class DepartmentsExport implements FromCollection, ShouldAutoSize,WithMapping,WithHeadings{

    public function collection(){
        $request = Request::all();
        return DepartmentsModel::getRecord($request);
    }
    protected $index = 0;

   public function map($user):array{
    //   if($user->manager_id == 1){
    //         $manager_id = 'Vipul';
    //         }    else {
    //         $manager_id = 'Dio';

    //         }    
       $created_at_Format = date('d-m-Y H:i A', strtotime($user->created_at));

        return[
            ++$this->index,
            $user->id,
            $user->department_name,
             $user->manager_name,
              $user->street_address,
            $created_at_Format
           

        ];
    }

    public function headings():array{
        return[
            'S.NO',
            'Table ID',
            'Department Name',
            'Manager Name',
            'Location Name',
            'Create At'
        ];
    }
}

?>