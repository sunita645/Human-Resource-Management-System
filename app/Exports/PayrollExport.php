<?php
namespace App\Exports;
use App\Models\PayrollModel;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Request;

class PayrollExport implements FromCollection, ShouldAutoSize,WithMapping,WithHeadings{

    public function collection(){
        $request = Request::all();
        return PayrollModel::getRecord($request);
    }

    protected $index = 0;

    public function map($user):array{
      $createdAt = date('d-m-Y H:s:i', strtotime($user->created_at));
      $updatedAt = date('d-m-Y H:s:i', strtotime($user->updated_at));

        return[
            ++$this->index,
            $user->id,
            $user->name,
            $user->number_of_day_work,
            $user->bonus,
            $user->overtime,
            $user->gross_salary,
            $user->cash_advance,
            $user->late_hours,
            $user->absent_days,
            $user->sss_contribution,
            $user->philhealth,
            $user->total_deductions,
            $user->netpay,
            $user->payroll_monthly,
             $createdAt,
             $updatedAt

        ];
    }

    public function headings():array{
        return[
            'S.NO',
            'Table ID',
            'Employee Name',
            'number of Day work',
            'Bonus',
            'Overtime',
            'Gross Salary',
            'Cash Advance',
            'Late Hours',
            'Absent Days',
            'SSS Contribution',
            'Philhealth',
            'Total Deductions',
            'Netpay',
            'Payroll Monthly',
            'Created At',
            'Updated At'
        ];
    }
}

?>