<?php

namespace App\Data;

class FileData
{
    /**
     * @return array<int, array<string, string>>
     */
    public static function recent(): array
    {
        return [
            ['name' => 'Q4-Financial-Report.pdf', 'kind' => 'file', 'size' => '2.4 MB', 'updated' => '2 hours ago', 'tag' => 'Finance', 'color' => 'primary'],
            ['name' => 'Design-System-Assets', 'kind' => 'folder', 'size' => '148 MB', 'updated' => 'Yesterday', 'tag' => 'Design', 'color' => 'info'],
            ['name' => 'Release-Notes-v2.4.md', 'kind' => 'file', 'size' => '42 KB', 'updated' => '3 days ago', 'tag' => 'Approved', 'color' => 'success'],
            ['name' => 'Pending-Invoices-2026', 'kind' => 'folder', 'size' => '18.6 MB', 'updated' => 'Last week', 'tag' => 'Review', 'color' => 'warning'],
        ];
    }
}
