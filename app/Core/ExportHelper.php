<?php
class ExportHelper
{
    public static function downloadExcel($filename, $title, array $headers, array $rows, array $options = [])
    {
        $safeFilename = self::sanitizeFilename($filename);
        $sheetName = self::sanitizeWorksheetName((string) ($options['sheet_name'] ?? 'Export'));
        $metaRows = self::normalizeMeta($options['meta'] ?? []);
        $emptyMessage = (string) ($options['empty_message'] ?? 'Tidak ada data untuk diexport.');
        $generatedAt = (string) ($options['generated_at'] ?? date('d-m-Y H:i:s'));
        $title = trim((string) $title) !== '' ? trim((string) $title) : 'Laporan Export';

        while (ob_get_level() > 0) {
            @ob_end_clean();
        }

        $headers = array_values(array_map([self::class, 'stringify'], $headers));
        if (!$headers) {
            $headers = ['Data'];
        }
        $colCount = count($headers);

        $tableRows = [];
        $titleRowIndex = 1;
        $tableRows[] = [['value' => $title, 'style' => 1]];
        $tableRows[] = [
            ['value' => 'Dibuat Pada', 'style' => 2],
            ['value' => $generatedAt, 'style' => 3],
        ];

        foreach ($metaRows as $meta) {
            $tableRows[] = [
                ['value' => (string) $meta[0], 'style' => 2],
                ['value' => (string) $meta[1], 'style' => 3],
            ];
        }

        $headerRowIndex = count($tableRows) + 1;
        $headerCells = [];
        foreach ($headers as $header) {
            $headerCells[] = ['value' => $header, 'style' => 4];
        }
        $tableRows[] = $headerCells;

        if (!$rows) {
            $tableRows[] = [['value' => $emptyMessage, 'style' => 6]];
        } else {
            foreach (array_values($rows) as $rowIndex => $row) {
                $normalized = self::normalizeRow($row, $colCount);
                $cells = [];
                foreach ($normalized as $cellIndex => $cellValue) {
                    $cells[] = [
                        'value' => $cellValue,
                        'style' => ($rowIndex % 2 === 0) ? 5 : 7,
                    ];
                }
                $tableRows[] = $cells;
            }
        }

        $sharedStrings = [];
        $sharedLookup = [];
        $worksheetRowsXml = '';
        $mergeCells = [];
        $widths = self::initialColumnWidths($colCount, $headers);

        foreach ($tableRows as $rowIndexZero => $rowCells) {
            $rowNumber = $rowIndexZero + 1;
            $rowXml = '';
            foreach ($rowCells as $cellIndexZero => $cell) {
                $columnNumber = $cellIndexZero + 1;
                $cellRef = self::columnName($columnNumber) . $rowNumber;
                $style = (int) ($cell['style'] ?? 0);
                $value = self::stringify($cell['value'] ?? '');
                $sharedIndex = self::sharedStringIndex($sharedLookup, $sharedStrings, $value);
                $rowXml .= '<c r="' . $cellRef . '" t="s" s="' . $style . '"><v>' . $sharedIndex . '</v></c>';
                $widths[$cellIndexZero] = max($widths[$cellIndexZero], self::suggestWidth($value, $cellIndexZero));
            }
            $worksheetRowsXml .= '<row r="' . $rowNumber . '">' . $rowXml . '</row>';

            if ($rowNumber === $titleRowIndex && $colCount > 1) {
                $mergeCells[] = 'A' . $rowNumber . ':' . self::columnName($colCount) . $rowNumber;
            }
            if ($rowNumber > $titleRowIndex && $rowNumber < $headerRowIndex && $colCount > 2 && count($rowCells) >= 2) {
                $mergeCells[] = 'B' . $rowNumber . ':' . self::columnName($colCount) . $rowNumber;
            }
            if (!$rows && $rowNumber === count($tableRows) && $colCount > 1) {
                $mergeCells[] = 'A' . $rowNumber . ':' . self::columnName($colCount) . $rowNumber;
            }
        }

        $lastRow = count($tableRows);
        $sheetXml = self::worksheetXml($colCount, $lastRow, $worksheetRowsXml, $mergeCells, $headerRowIndex, $widths);
        $xlsxBinary = self::buildXlsxBinary([
            '[Content_Types].xml' => self::contentTypesXml(),
            '_rels/.rels' => self::rootRelsXml(),
            'docProps/app.xml' => self::appXml($sheetName),
            'docProps/core.xml' => self::coreXml($title),
            'xl/workbook.xml' => self::workbookXml($sheetName),
            'xl/_rels/workbook.xml.rels' => self::workbookRelsXml(),
            'xl/styles.xml' => self::stylesXml(),
            'xl/theme/theme1.xml' => self::themeXml(),
            'xl/sharedStrings.xml' => self::sharedStringsXml($sharedStrings),
            'xl/worksheets/sheet1.xml' => $sheetXml,
        ]);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $safeFilename . '"');
        header('Content-Transfer-Encoding: binary');
        header('Pragma: public');
        header('Expires: 0');
        header('Cache-Control: max-age=0, must-revalidate, private');
        header('X-Content-Type-Options: nosniff');
        header('Content-Length: ' . strlen($xlsxBinary));

        echo $xlsxBinary;
        exit;
    }

    private static function sanitizeFilename($filename)
    {
        $filename = trim((string) $filename);
        if ($filename === '') {
            $filename = 'export-' . date('Ymd-His') . '.xlsx';
        }
        $filename = preg_replace('/\.(xls|xlsx|csv|xml)$/i', '', $filename) . '.xlsx';
        return preg_replace('/[^A-Za-z0-9._-]+/', '-', $filename);
    }

    private static function sanitizeWorksheetName($name)
    {
        $name = trim((string) $name);
        if ($name === '') {
            $name = 'Export';
        }
        $name = preg_replace('#[\\/:?*\[\]]+#', '-', $name);
        return function_exists('mb_substr') ? mb_substr($name, 0, 31) : substr($name, 0, 31);
    }

    private static function normalizeMeta(array $meta)
    {
        $rows = [];
        foreach ($meta as $key => $value) {
            if (is_array($value) && array_key_exists(0, $value) && array_key_exists(1, $value)) {
                $rows[] = [(string) $value[0], self::stringify($value[1])];
            } else {
                $rows[] = [is_string($key) ? $key : 'Info', self::stringify($value)];
            }
        }
        return $rows;
    }

    private static function normalizeRow($row, $colspan)
    {
        if (!is_array($row)) {
            $row = [$row];
        }
        $row = array_values($row);
        $normalized = [];
        for ($i = 0; $i < $colspan; $i++) {
            $normalized[] = self::stringify($row[$i] ?? '');
        }
        return $normalized;
    }

    private static function stringify($value)
    {
        if ($value === null) {
            return '';
        }
        if (is_bool($value)) {
            return $value ? 'Ya' : 'Tidak';
        }
        if (is_scalar($value)) {
            return trim((string) $value);
        }
        return trim((string) json_encode($value, JSON_UNESCAPED_UNICODE));
    }

    private static function xml($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_XML1, 'UTF-8');
    }

    private static function sharedStringIndex(array &$lookup, array &$strings, $value)
    {
        $key = (string) $value;
        if (!array_key_exists($key, $lookup)) {
            $lookup[$key] = count($strings);
            $strings[] = $key;
        }
        return $lookup[$key];
    }

    private static function sharedStringsXml(array $strings)
    {
        $items = '';
        foreach ($strings as $string) {
            $items .= '<si><t xml:space="preserve">' . self::xml($string) . '</t></si>';
        }
        $count = count($strings);
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<sst xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" count="' . $count . '" uniqueCount="' . $count . '">' . $items . '</sst>';
    }

    private static function contentTypesXml()
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/docProps/app.xml" ContentType="application/vnd.openxmlformats-officedocument.extended-properties+xml"/>'
            . '<Override PartName="/docProps/core.xml" ContentType="application/vnd.openxmlformats-package.core-properties+xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '<Override PartName="/xl/theme/theme1.xml" ContentType="application/vnd.openxmlformats-officedocument.theme+xml"/>'
            . '<Override PartName="/xl/sharedStrings.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sharedStrings+xml"/>'
            . '</Types>';
    }

    private static function rootRelsXml()
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/package/2006/relationships/metadata/core-properties" Target="docProps/core.xml"/>'
            . '<Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/extended-properties" Target="docProps/app.xml"/>'
            . '</Relationships>';
    }

    private static function appXml($sheetName)
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Properties xmlns="http://schemas.openxmlformats.org/officeDocument/2006/extended-properties" xmlns:vt="http://schemas.openxmlformats.org/officeDocument/2006/docPropsVTypes">'
            . '<Application>Microsoft Excel</Application>'
            . '<DocSecurity>0</DocSecurity>'
            . '<ScaleCrop>false</ScaleCrop>'
            . '<HeadingPairs><vt:vector size="2" baseType="variant"><vt:variant><vt:lpstr>Worksheets</vt:lpstr></vt:variant><vt:variant><vt:i4>1</vt:i4></vt:variant></vt:vector></HeadingPairs>'
            . '<TitlesOfParts><vt:vector size="1" baseType="lpstr"><vt:lpstr>' . self::xml($sheetName) . '</vt:lpstr></vt:vector></TitlesOfParts>'
            . '<Company>EMHATECH</Company>'
            . '<LinksUpToDate>false</LinksUpToDate>'
            . '<SharedDoc>false</SharedDoc>'
            . '<HyperlinksChanged>false</HyperlinksChanged>'
            . '<AppVersion>16.0300</AppVersion>'
            . '</Properties>';
    }

    private static function coreXml($title)
    {
        $now = gmdate('Y-m-d\TH:i:s\Z');
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<cp:coreProperties xmlns:cp="http://schemas.openxmlformats.org/package/2006/metadata/core-properties" xmlns:dc="http://purl.org/dc/elements/1.1/" xmlns:dcterms="http://purl.org/dc/terms/" xmlns:dcmitype="http://purl.org/dc/dcmitype/" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">'
            . '<dc:title>' . self::xml($title) . '</dc:title>'
            . '<dc:creator>HRIS Premium</dc:creator>'
            . '<cp:lastModifiedBy>HRIS Premium</cp:lastModifiedBy>'
            . '<dcterms:created xsi:type="dcterms:W3CDTF">' . $now . '</dcterms:created>'
            . '<dcterms:modified xsi:type="dcterms:W3CDTF">' . $now . '</dcterms:modified>'
            . '</cp:coreProperties>';
    }

    private static function workbookXml($sheetName)
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<fileVersion appName="xl" lastEdited="7" lowestEdited="7" rupBuild="23426"/>'
            . '<workbookPr defaultThemeVersion="166925"/>'
            . '<bookViews><workbookView xWindow="0" yWindow="0" windowWidth="24000" windowHeight="12000" activeTab="0"/></bookViews>'
            . '<sheets><sheet name="' . self::xml($sheetName) . '" sheetId="1" r:id="rId1"/></sheets>'
            . '<calcPr calcId="191029"/>'
            . '</workbook>';
    }

    private static function workbookRelsXml()
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '<Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/theme" Target="theme/theme1.xml"/>'
            . '<Relationship Id="rId4" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/sharedStrings" Target="sharedStrings.xml"/>'
            . '</Relationships>';
    }

    private static function stylesXml()
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="4">'
            . '<font><sz val="11"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="16"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FF1E3A8A"/><name val="Calibri"/></font>'
            . '<font><i/><sz val="11"/><color rgb="FF64748B"/><name val="Calibri"/></font>'
            . '</fonts>'
            . '<fills count="6">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF1D4ED8"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFEFF6FF"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFF8FAFC"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFF8FAFC"/><bgColor indexed="64"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="2">'
            . '<border><left/><right/><top/><bottom/><diagonal/></border>'
            . '<border><left style="thin"><color rgb="FFD1D5DB"/></left><right style="thin"><color rgb="FFD1D5DB"/></right><top style="thin"><color rgb="FFD1D5DB"/></top><bottom style="thin"><color rgb="FFD1D5DB"/></bottom><diagonal/></border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="8">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="2" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="4" borderId="1" xfId="0" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="4" borderId="1" xfId="0" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="top" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="3" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="5" borderId="1" xfId="0" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="top" wrapText="1"/></xf>'
            . '</cellXfs>'
            . '<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
            . '</styleSheet>';
    }

    private static function themeXml()
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<a:theme xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" name="Office Theme">'
            . '<a:themeElements>'
            . '<a:clrScheme name="Office">'
            . '<a:dk1><a:sysClr val="windowText" lastClr="000000"/></a:dk1>'
            . '<a:lt1><a:sysClr val="window" lastClr="FFFFFF"/></a:lt1>'
            . '<a:dk2><a:srgbClr val="1F497D"/></a:dk2>'
            . '<a:lt2><a:srgbClr val="EEECE1"/></a:lt2>'
            . '<a:accent1><a:srgbClr val="4F81BD"/></a:accent1>'
            . '<a:accent2><a:srgbClr val="C0504D"/></a:accent2>'
            . '<a:accent3><a:srgbClr val="9BBB59"/></a:accent3>'
            . '<a:accent4><a:srgbClr val="8064A2"/></a:accent4>'
            . '<a:accent5><a:srgbClr val="4BACC6"/></a:accent5>'
            . '<a:accent6><a:srgbClr val="F79646"/></a:accent6>'
            . '<a:hlink><a:srgbClr val="0000FF"/></a:hlink>'
            . '<a:folHlink><a:srgbClr val="800080"/></a:folHlink>'
            . '</a:clrScheme>'
            . '<a:fontScheme name="Office"><a:majorFont><a:latin typeface="Calibri"/></a:majorFont><a:minorFont><a:latin typeface="Calibri"/></a:minorFont></a:fontScheme>'
            . '<a:fmtScheme name="Office"><a:fillStyleLst/><a:lnStyleLst/><a:effectStyleLst/><a:bgFillStyleLst/></a:fmtScheme>'
            . '</a:themeElements>'
            . '</a:theme>';
    }

    private static function worksheetXml($colCount, $lastRow, $rowsXml, array $mergeCells, $headerRowIndex, array $widths)
    {
        $colsXml = '';
        foreach ($widths as $index => $width) {
            $col = $index + 1;
            $colsXml .= '<col min="' . $col . '" max="' . $col . '" width="' . $width . '" customWidth="1"/>';
        }

        $mergeXml = '';
        if ($mergeCells) {
            $mergeXml .= '<mergeCells count="' . count($mergeCells) . '">';
            foreach ($mergeCells as $ref) {
                $mergeXml .= '<mergeCell ref="' . $ref . '"/>';
            }
            $mergeXml .= '</mergeCells>';
        }

        $lastColumn = self::columnName($colCount);
        $autoFilter = '<autoFilter ref="A' . $headerRowIndex . ':' . $lastColumn . $lastRow . '"/>';

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<dimension ref="A1:' . $lastColumn . $lastRow . '"/>'
            . '<sheetViews><sheetView workbookViewId="0" tabSelected="1"><pane ySplit="' . $headerRowIndex . '" topLeftCell="A' . ($headerRowIndex + 1) . '" activePane="bottomLeft" state="frozen"/><selection pane="bottomLeft" activeCell="A' . ($headerRowIndex + 1) . '" sqref="A' . ($headerRowIndex + 1) . '"/></sheetView></sheetViews>'
            . '<sheetFormatPr defaultRowHeight="18"/>'
            . '<cols>' . $colsXml . '</cols>'
            . '<sheetData>' . $rowsXml . '</sheetData>'
            . $autoFilter
            . $mergeXml
            . '<pageMargins left="0.5" right="0.5" top="0.75" bottom="0.75" header="0.3" footer="0.3"/>'
            . '<ignoredErrors><ignoredError sqref="A1:' . $lastColumn . $lastRow . '" numberStoredAsText="1"/></ignoredErrors>'
            . '</worksheet>';
    }

    private static function initialColumnWidths($colCount, array $headers)
    {
        $widths = [];
        for ($i = 0; $i < $colCount; $i++) {
            $header = isset($headers[$i]) ? (string) $headers[$i] : '';
            $widths[$i] = max(12, min(28, self::strlen($header) + 4));
        }
        return $widths;
    }

    private static function suggestWidth($value, $columnIndex)
    {
        $len = self::strlen((string) $value);
        if ($columnIndex === 0) {
            return max(8, min(10, $len + 2));
        }
        return max(12, min(32, $len + 3));
    }

    private static function strlen($value)
    {
        return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
    }

    private static function columnName($index)
    {
        $name = '';
        while ($index > 0) {
            $index--;
            $name = chr(65 + ($index % 26)) . $name;
            $index = (int) floor($index / 26);
        }
        return $name;
    }

    private static function buildXlsxBinary(array $entries)
    {
        if (class_exists('ZipArchive')) {
            $tmp = self::createTempXlsxPath();
            if (is_string($tmp) && $tmp !== '') {
                $zip = new ZipArchive();
                $opened = $zip->open($tmp, ZipArchive::CREATE | ZipArchive::OVERWRITE);
                if ($opened === true) {
                    foreach ($entries as $name => $content) {
                        $zip->addFromString($name, (string) $content);
                    }
                    $zip->close();
                    $binary = @file_get_contents($tmp);
                    @unlink($tmp);
                    if ($binary !== false && $binary !== '') {
                        return (string) $binary;
                    }
                } else {
                    @unlink($tmp);
                }
            }
        }

        return self::buildStoredZipBinary($entries);
    }

    private static function createTempXlsxPath()
    {
        $candidates = [];

        $sysTemp = function_exists('sys_get_temp_dir') ? sys_get_temp_dir() : '';
        if (is_string($sysTemp) && $sysTemp !== '') {
            $candidates[] = rtrim($sysTemp, DIRECTORY_SEPARATOR);
        }

        $projectRoot = dirname(__DIR__, 2);
        $candidates[] = $projectRoot . DIRECTORY_SEPARATOR . 'storage';
        $candidates[] = $projectRoot . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'tmp';

        foreach ($candidates as $dir) {
            if (!is_string($dir) || $dir === '') {
                continue;
            }
            if (!is_dir($dir)) {
                @mkdir($dir, 0775, true);
            }
            if (!is_dir($dir) || !is_writable($dir)) {
                continue;
            }

            $prefix = rtrim($dir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'xlsx_';
            $tmp = @tempnam($dir, 'xlsx_');
            if ($tmp === false || $tmp === '') {
                $tmp = $prefix . uniqid('', true) . '.tmp';
                $handle = @fopen($tmp, 'wb');
                if ($handle === false) {
                    continue;
                }
                fclose($handle);
            }
            return $tmp;
        }

        return null;
    }

    private static function buildStoredZipBinary(array $entries)
    {
        $archive = '';
        $centralDirectory = '';
        $offset = 0;
        list($dosTime, $dosDate) = self::dosDateTime();

        foreach ($entries as $name => $content) {
            $name = str_replace('\\', '/', (string) $name);
            $content = (string) $content;
            $crc = self::unsignedInt(crc32($content));
            $size = strlen($content);
            $nameLength = strlen($name);

            $localHeader = pack('VvvvvvVVVvv', 0x04034b50, 20, 0, 0, $dosTime, $dosDate, $crc, $size, $size, $nameLength, 0);
            $archive .= $localHeader . $name . $content;

            $centralHeader = pack('VvvvvvvVVVvvvvvVV', 0x02014b50, 20, 20, 0, 0, $dosTime, $dosDate, $crc, $size, $size, $nameLength, 0, 0, 0, 0, 0, $offset);
            $centralDirectory .= $centralHeader . $name;
            $offset += strlen($localHeader) + $nameLength + $size;
        }

        $end = pack('VvvvvVVv', 0x06054b50, 0, 0, count($entries), count($entries), strlen($centralDirectory), $offset, 0);
        return $archive . $centralDirectory . $end;
    }

    private static function dosDateTime($timestamp = null)
    {
        $timestamp = $timestamp ?: time();
        $parts = getdate($timestamp);
        $year = max(1980, (int) $parts['year']);
        $month = (int) $parts['mon'];
        $day = (int) $parts['mday'];
        $hour = (int) $parts['hours'];
        $minute = (int) $parts['minutes'];
        $second = (int) floor($parts['seconds'] / 2);
        return [($hour << 11) | ($minute << 5) | $second, (($year - 1980) << 9) | ($month << 5) | $day];
    }

    private static function unsignedInt($value)
    {
        return (int) sprintf('%u', $value);
    }
}
