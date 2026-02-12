<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class TodosExport implements FromCollection, WithHeadings, WithMapping, WithEvents
{
    protected Collection $todos;
    protected int $totalTodos;
    protected int $totalTimeTracked;

    public function __construct(Collection $todos)
    {
        $this->todos = $todos;
        $this->totalTodos = $todos->count();
        $this->totalTimeTracked = $todos->sum('time_tracked');
    }

    public function collection()
    {
        return $this->todos;
    }

    public function headings(): array
    {
        return [
            'Title',
            'Assignee',
            'Due Date',
            'Time Tracked',
            'Status',
            'Priority',
        ];
    }

    public function map($todo): array
    {
        return [
            $todo->title,
            $todo->assignee,
            $todo->due_date,
            $todo->time_tracked,
            $todo->status,
            $todo->priority,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $row = $this->totalTodos + 2;

                $event->sheet->setCellValue("A{$row}", 'TOTAL');
                $event->sheet->setCellValue("D{$row}", $this->totalTimeTracked);

                $event->sheet->setCellValue("B{$row}", "Total Todos:");
                $event->sheet->setCellValue("C{$row}", $this->totalTodos);
            },
        ];
    }
}
