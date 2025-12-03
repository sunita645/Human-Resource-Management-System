<?php

namespace App\Exports;
use App\Models\CountriesModel;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Request;

class CountriesExport implements FromCollection, ShouldAutoSize, WithMapping, WithHeadings{
    public function collection(){
        $request = Request::all();
        return CountriesModel::getRecord($request);
    }

    protected $index = 0;
    public function map($user):array{
        $CreateAtFormat = date('d-m-Y H:i A', strtotime($user->created_at));
        $UpdateAtFormat = date('d-m-Y H:i A', strtotime($user->updated_at));

        return[
            ++$this->index,
            $user->id,
            $user->country_name,
            $user->region_name,
            $CreateAtFormat,
            $UpdateAtFormat

        ];
    }
     public function headings():array{
        return[
            'S.NO',
            'Table ID',
            'Country Name',
            'Region Name',
            'Create At',
            'Update At'
        ];
    }

}