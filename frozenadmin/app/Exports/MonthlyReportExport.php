<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class MonthlyReportExport implements FromCollection, WithHeadings, ShouldAutoSize, WithStyles
{
    protected $month;

    public function __construct($month)
    {
        $this->month = $month;
    }

    public function collection()
    {
        return DB::table('user_rewards')
            ->leftJoin('users', 'user_rewards.user_id', '=', 'users.id')
            ->leftJoin('rewards', 'user_rewards.reward_id', '=', 'rewards.id')
            ->leftJoin('reward_type', 'user_rewards.reward_type_id', '=', 'reward_type.id')
            ->select(
                'users.name',
                'users.email',
                'users.phone',
                'rewards.message',
                'reward_type.type',
                'user_rewards.claimed_at',
                'user_rewards.claimed_update_at'
            )
            ->whereMonth('user_rewards.claimed_at', $this->month)
            ->get();
    }

    public function headings(): array
    {
        return [
            'Name',
            'Email',
            'Phone',
            'Reward Message',
            'Reward Type',
            'Claimed At',
            'Updated At'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]], // heading bold
        ];
    }
}
