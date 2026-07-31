<?php

require __DIR__.'/vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

$validation = $sheet->getCell('A2')->getDataValidation();
$validation->setType(DataValidation::TYPE_LIST)
    ->setErrorStyle(DataValidation::STYLE_INFORMATION)
    ->setAllowBlank(true)
    ->setShowDropDown(true)
    ->setFormula1('"siswa,guru"');
$validation->setSqref("A2:A100"); // Let's see if this method exists

$writer = new Xlsx($spreadsheet);
$writer->save('test.xlsx');
echo "Success\n";
