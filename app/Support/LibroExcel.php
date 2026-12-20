<?php

namespace App\Support;

use RuntimeException;
use ZipArchive;

/**
 * Crea un archivo .xlsx sencillo: un título, una tabla y sus totales. Los números quedan como números.
 */
class LibroExcel
{
    private const TITULO = 1;

    private const ENCABEZADO = 2;

    private const NUMERO = 3;

    private const TOTAL = 4;

    /**
     * Devuelve la ruta de un archivo temporal que debe borrarse después de enviarlo.
     */
    public static function crear(string $titulo, string $detalle, TablaReporte $tabla): string
    {
        $filas = [self::fila(1, [[$titulo, self::TITULO]]), self::fila(2, [[$detalle, 0]])];
        $filas[] = self::fila(4, array_map(fn (array $columna): array => [$columna['etiqueta'], self::ENCABEZADO], $tabla->columnas));
        $numero = 5;

        foreach ($tabla->filas as $fila) {
            $filas[] = self::fila($numero++, array_map(fn ($valor, array $columna): array => [$valor, $columna['tipo'] === 'texto' ? 0 : self::NUMERO], $fila, $tabla->columnas));
        }

        $totales = $tabla->totales();

        if ($tabla->filas !== [] && array_filter($totales, fn ($total): bool => $total !== null) !== []) {
            $filas[] = self::fila($numero, array_map(fn (?string $total, int $indice): array => [$indice === 0 && $total === null ? 'Total' : $total, $total === null ? self::ENCABEZADO : self::TOTAL], $totales, array_keys($totales)));
        }

        $ruta = tempnam(sys_get_temp_dir(), 'hilo');
        $zip = new ZipArchive;

        if ($ruta === false || $zip->open($ruta, ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('No se pudo crear el archivo de Excel.');
        }

        $principal = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';
        $relaciones = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships';
        $paquete = 'http://schemas.openxmlformats.org/package/2006';
        $tipo = 'application/vnd.openxmlformats-officedocument.spreadsheetml';
        $cabecera = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
        $columnas = count($tabla->columnas);

        $zip->addFromString('[Content_Types].xml', $cabecera."<Types xmlns=\"{$paquete}/content-types\"><Default Extension=\"rels\" ContentType=\"application/vnd.openxmlformats-package.relationships+xml\"/><Default Extension=\"xml\" ContentType=\"application/xml\"/><Override PartName=\"/xl/workbook.xml\" ContentType=\"{$tipo}.sheet.main+xml\"/><Override PartName=\"/xl/worksheets/sheet1.xml\" ContentType=\"{$tipo}.worksheet+xml\"/><Override PartName=\"/xl/styles.xml\" ContentType=\"{$tipo}.styles+xml\"/></Types>");
        $zip->addFromString('_rels/.rels', $cabecera."<Relationships xmlns=\"{$paquete}/relationships\"><Relationship Id=\"rId1\" Type=\"{$relaciones}/officeDocument\" Target=\"xl/workbook.xml\"/></Relationships>");
        $zip->addFromString('xl/workbook.xml', $cabecera."<workbook xmlns=\"{$principal}\" xmlns:r=\"{$relaciones}\"><sheets><sheet name=\"Reporte\" sheetId=\"1\" r:id=\"rId1\"/></sheets></workbook>");
        $zip->addFromString('xl/_rels/workbook.xml.rels', $cabecera."<Relationships xmlns=\"{$paquete}/relationships\"><Relationship Id=\"rId1\" Type=\"{$relaciones}/worksheet\" Target=\"worksheets/sheet1.xml\"/><Relationship Id=\"rId2\" Type=\"{$relaciones}/styles\" Target=\"styles.xml\"/></Relationships>");
        $zip->addFromString('xl/styles.xml', $cabecera."<styleSheet xmlns=\"{$principal}\"><fonts count=\"3\"><font><sz val=\"11\"/><name val=\"Calibri\"/></font><font><b/><sz val=\"15\"/><name val=\"Calibri\"/></font><font><b/><sz val=\"11\"/><name val=\"Calibri\"/></font></fonts><fills count=\"3\"><fill><patternFill patternType=\"none\"/></fill><fill><patternFill patternType=\"gray125\"/></fill><fill><patternFill patternType=\"solid\"><fgColor rgb=\"FFE3D9F2\"/></patternFill></fill></fills><borders count=\"1\"><border/></borders><cellStyleXfs count=\"1\"><xf/></cellStyleXfs><cellXfs count=\"5\"><xf/><xf fontId=\"1\" applyFont=\"1\"/><xf fontId=\"2\" fillId=\"2\" applyFont=\"1\" applyFill=\"1\"/><xf numFmtId=\"4\" applyNumberFormat=\"1\"/><xf numFmtId=\"4\" fontId=\"2\" fillId=\"2\" applyNumberFormat=\"1\" applyFont=\"1\" applyFill=\"1\"/></cellXfs></styleSheet>");
        $zip->addFromString('xl/worksheets/sheet1.xml', $cabecera."<worksheet xmlns=\"{$principal}\"><cols><col min=\"1\" max=\"{$columnas}\" width=\"20\" customWidth=\"1\"/></cols><sheetData>".implode('', $filas).'</sheetData></worksheet>');
        $zip->close();

        return $ruta;
    }

    /**
     * @param  array<int, array{string|int|float|null, int}>  $celdas  Valor y estilo
     */
    private static function fila(int $numero, array $celdas): string
    {
        $xml = '';

        foreach ($celdas as $indice => [$valor, $estilo]) {
            $celda = chr(65 + $indice).$numero;

            if ($valor !== null && in_array($estilo, [self::NUMERO, self::TOTAL], true)) {
                $xml .= "<c r=\"{$celda}\" s=\"{$estilo}\"><v>{$valor}</v></c>";
            } else {
                // Como texto literal, un nombre que empiece por "=" no se ejecuta como fórmula.
                $texto = htmlspecialchars(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', (string) $valor), ENT_XML1 | ENT_QUOTES);
                $xml .= "<c r=\"{$celda}\" s=\"{$estilo}\" t=\"inlineStr\"><is><t xml:space=\"preserve\">{$texto}</t></is></c>";
            }
        }

        return "<row r=\"{$numero}\">{$xml}</row>";
    }
}
