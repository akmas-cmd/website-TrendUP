<?php

class DocxReportGenerator {
    private string $bodyXml = '';
    private string $font = 'Times New Roman';

    private function escape(string $text): string {
        return htmlspecialchars($text, ENT_XML1, 'UTF-8');
    }

    public function addParagraph(string $text, array $opts = []): void {
        $align = $opts['align'] ?? 'both';
        $bold = $opts['bold'] ?? false;
        $italic = $opts['italic'] ?? false;
        $size = $opts['size'] ?? 24; // 12pt (in half-points)
        $before = $opts['before'] ?? 60;
        $after = $opts['after'] ?? 60;
        $line = $opts['line'] ?? 360; // 1.5 line spacing (360 twips)
        $indentLeft = $opts['indentLeft'] ?? 0;
        $firstLine = $opts['firstLine'] ?? 0;
        $pageBreakBefore = $opts['pageBreakBefore'] ?? false;

        $pPr = "<w:pPr>";
        if ($pageBreakBefore) {
            $pPr .= "<w:pageBreakBefore/>";
        }
        $pPr .= "<w:jc w:val=\"{$align}\"/>";
        $pPr .= "<w:spacing w:before=\"{$before}\" w:after=\"{$after}\" w:line=\"{$line}\" w:lineRule=\"auto\"/>";
        if ($indentLeft > 0 || $firstLine > 0) {
            $pPr .= "<w:ind w:left=\"{$indentLeft}\" w:firstLine=\"{$firstLine}\"/>";
        }
        $pPr .= "</w:pPr>";

        $rPr = "<w:rPr><w:rFonts w:ascii=\"{$this->font}\" w:hAnsi=\"{$this->font}\"/>";
        if ($bold) $rPr .= "<w:b/>";
        if ($italic) $rPr .= "<w:i/>";
        $rPr .= "<w:sz w:val=\"{$size}\"/><w:szCs w:val=\"{$size}\"/></w:rPr>";

        $escaped = $this->escape($text);
        $this->bodyXml .= "<w:p>{$pPr}<w:r>{$rPr}<w:t xml:space=\"preserve\">{$escaped}</w:t></w:r></w:p>";
    }

    public function addPageBreak(): void {
        $this->bodyXml .= "<w:p><w:pPr><w:spacing w:before=\"0\" w:after=\"0\"/></w:pPr><w:r><w:br w:type=\"page\"/></w:r></w:p>";
    }

    public function addCoverTitle(string $title): void {
        $this->addParagraph($title, [
            'align' => 'center',
            'bold' => true,
            'size' => 28, // 14pt
            'before' => 120,
            'after' => 120,
            'line' => 360
        ]);
    }

    public function addChapterHeading(string $chapNumber, string $chapTitle): void {
        $this->addPageBreak();
        $this->addParagraph($chapNumber, [
            'align' => 'center',
            'bold' => true,
            'size' => 28, // 14pt
            'before' => 240,
            'after' => 80,
            'line' => 360
        ]);
        $this->addParagraph($chapTitle, [
            'align' => 'center',
            'bold' => true,
            'size' => 28, // 14pt
            'before' => 0,
            'after' => 280,
            'line' => 360
        ]);
    }

    public function addSectionHeading(string $title): void {
        $this->addParagraph($title, [
            'align' => 'left',
            'bold' => true,
            'size' => 24, // 12pt
            'before' => 240,
            'after' => 80,
            'line' => 360
        ]);
    }

    public function addSubSectionHeading(string $title): void {
        $this->addParagraph($title, [
            'align' => 'left',
            'bold' => true,
            'italic' => true,
            'size' => 24, // 12pt
            'before' => 160,
            'after' => 60,
            'line' => 360
        ]);
    }

    public function addBodyParagraph(string $text, bool $indent = true): void {
        $this->addParagraph($text, [
            'align' => 'both',
            'bold' => false,
            'size' => 24, // 12pt
            'before' => 60,
            'after' => 60,
            'line' => 360, // 1.5 line spacing
            'firstLine' => $indent ? 720 : 0 // 0.5 inch / 1.27 cm indent
        ]);
    }

    public function addBullet(string $boldPrefix, string $text, int $level = 1): void {
        $indent = $level * 480;
        $pPr = "<w:pPr><w:jc w:val=\"both\"/><w:spacing w:before=\"40\" w:after=\"40\" w:line=\"340\" w:lineRule=\"auto\"/><w:ind w:left=\"{$indent}\" w:hanging=\"280\"/></w:pPr>";
        
        $rPrBullet = "<w:rPr><w:rFonts w:ascii=\"{$this->font}\" w:hAnsi=\"{$this->font}\"/><w:sz w:val=\"24\"/></w:rPr>";
        $rPrBold = "<w:rPr><w:rFonts w:ascii=\"{$this->font}\" w:hAnsi=\"{$this->font}\"/><w:b/><w:sz w:val=\"24\"/></w:rPr>";
        $rPrText = "<w:rPr><w:rFonts w:ascii=\"{$this->font}\" w:hAnsi=\"{$this->font}\"/><w:sz w:val=\"24\"/></w:rPr>";

        $escapedPrefix = $this->escape($boldPrefix);
        $escapedText = $this->escape($text);

        $this->bodyXml .= "<w:p>{$pPr}";
        $this->bodyXml .= "<w:r>{$rPrBullet}<w:t xml:space=\"preserve\">•  </w:t></w:r>";
        if (!empty($boldPrefix)) {
            $this->bodyXml .= "<w:r>{$rPrBold}<w:t xml:space=\"preserve\">{$escapedPrefix} </w:t></w:r>";
        }
        $this->bodyXml .= "<w:r>{$rPrText}<w:t xml:space=\"preserve\">{$escapedText}</w:t></w:r>";
        $this->bodyXml .= "</w:p>";
    }

    public function addNumbered(string $num, string $boldPrefix, string $text): void {
        $pPr = "<w:pPr><w:jc w:val=\"both\"/><w:spacing w:before=\"40\" w:after=\"40\" w:line=\"340\" w:lineRule=\"auto\"/><w:ind w:left=\"560\" w:hanging=\"360\"/></w:pPr>";
        
        $rPrNum = "<w:rPr><w:rFonts w:ascii=\"{$this->font}\" w:hAnsi=\"{$this->font}\"/><w:b/><w:sz w:val=\"24\"/></w:rPr>";
        $rPrBold = "<w:rPr><w:rFonts w:ascii=\"{$this->font}\" w:hAnsi=\"{$this->font}\"/><w:b/><w:sz w:val=\"24\"/></w:rPr>";
        $rPrText = "<w:rPr><w:rFonts w:ascii=\"{$this->font}\" w:hAnsi=\"{$this->font}\"/><w:sz w:val=\"24\"/></w:rPr>";

        $escapedNum = $this->escape($num);
        $escapedPrefix = $this->escape($boldPrefix);
        $escapedText = $this->escape($text);

        $this->bodyXml .= "<w:p>{$pPr}";
        $this->bodyXml .= "<w:r>{$rPrNum}<w:t xml:space=\"preserve\">{$escapedNum}. </w:t></w:r>";
        if (!empty($boldPrefix)) {
            $this->bodyXml .= "<w:r>{$rPrBold}<w:t xml:space=\"preserve\">{$escapedPrefix} </w:t></w:r>";
        }
        $this->bodyXml .= "<w:r>{$rPrText}<w:t xml:space=\"preserve\">{$escapedText}</w:t></w:r>";
        $this->bodyXml .= "</w:p>";
    }

    public function addTableCaption(string $caption): void {
        $this->addParagraph($caption, [
            'align' => 'left',
            'bold' => true,
            'italic' => true,
            'size' => 22, // 11pt
            'before' => 160,
            'after' => 60,
            'line' => 280
        ]);
    }

    public function addTable(array $headers, array $rows, array $colWidths = []): void {
        $tblPr = "<w:tblPr>
            <w:tblW w:w=\"0\" w:type=\"auto\"/>
            <w:jc w:val=\"center\"/>
            <w:tblBorders>
                <w:top w:val=\"single\" w:sz=\"6\" w:space=\"0\" w:color=\"333333\"/>
                <w:left w:val=\"single\" w:sz=\"6\" w:space=\"0\" w:color=\"333333\"/>
                <w:bottom w:val=\"single\" w:sz=\"6\" w:space=\"0\" w:color=\"333333\"/>
                <w:right w:val=\"single\" w:sz=\"6\" w:space=\"0\" w:color=\"333333\"/>
                <w:insideH w:val=\"single\" w:sz=\"4\" w:space=\"0\" w:color=\"AAAAAA\"/>
                <w:insideV w:val=\"single\" w:sz=\"4\" w:space=\"0\" w:color=\"AAAAAA\"/>
            </w:tblBorders>
            <w:tblCellMar>
                <w:top w:w=\"120\" w:type=\"dxa\"/>
                <w:left w:w=\"160\" w:type=\"dxa\"/>
                <w:bottom w:w=\"120\" w:type=\"dxa\"/>
                <w:right w:w=\"160\" w:type=\"dxa\"/>
            </w:tblCellMar>
        </w:tblPr>";

        $tableXml = "<w:tbl>{$tblPr}";

        // Header Row
        $tableXml .= "<w:tr><w:trPr><w:tblHeader/><w:cantSplit/></w:trPr>";
        foreach ($headers as $idx => $header) {
            $w = isset($colWidths[$idx]) ? "<w:tcW w:w=\"{$colWidths[$idx]}\" w:type=\"dxa\"/>" : "<w:tcW w:w=\"0\" w:type=\"auto\"/>";
            $tableXml .= "<w:tc>
                <w:tcPr>{$w}<w:shd w:val=\"clear\" w:color=\"auto\" w:fill=\"F0F0F0\"/><w:vAlign w:val=\"center\"/></w:tcPr>
                <w:p>
                    <w:pPr><w:jc w:val=\"center\"/><w:spacing w:before=\"60\" w:after=\"60\" w:line=\"240\" w:lineRule=\"auto\"/></w:pPr>
                    <w:r><w:rPr><w:rFonts w:ascii=\"{$this->font}\" w:hAnsi=\"{$this->font}\"/><w:b/><w:sz w:val=\"20\"/></w:rPr>
                    <w:t xml:space=\"preserve\">" . $this->escape($header) . "</w:t></w:r>
                </w:p>
            </w:tc>";
        }
        $tableXml .= "</w:tr>";

        // Body Rows
        foreach ($rows as $row) {
            $tableXml .= "<w:tr><w:trPr><w:cantSplit/></w:trPr>";
            foreach ($row as $idx => $cell) {
                $w = isset($colWidths[$idx]) ? "<w:tcW w:w=\"{$colWidths[$idx]}\" w:type=\"dxa\"/>" : "<w:tcW w:w=\"0\" w:type=\"auto\"/>";
                // Center short numbers or codes, otherwise justify/left
                $cellAlign = ($idx === 0 && count($row) >= 3 && strlen(trim($cell)) <= 4) ? 'center' : 'left';
                $tableXml .= "<w:tc>
                    <w:tcPr>{$w}<w:vAlign w:val=\"top\"/></w:tcPr>
                    <w:p>
                        <w:pPr><w:jc w:val=\"{$cellAlign}\"/><w:spacing w:before=\"40\" w:after=\"40\" w:line=\"260\" w:lineRule=\"auto\"/></w:pPr>
                        <w:r><w:rPr><w:rFonts w:ascii=\"{$this->font}\" w:hAnsi=\"{$this->font}\"/><w:sz w:val=\"20\"/></w:rPr>
                        <w:t xml:space=\"preserve\">" . $this->escape($cell) . "</w:t></w:r>
                    </w:p>
                </w:tc>";
            }
            $tableXml .= "</w:tr>";
        }

        $tableXml .= "</w:tbl>";
        $this->bodyXml .= $tableXml;
        $this->addParagraph('', ['before' => 40, 'after' => 40]);
    }

    public function addFigureBox(string $figureLabel, string $caption): void {
        $pPr = "<w:pPr><w:jc w:val=\"center\"/><w:spacing w:before=\"120\" w:after=\"40\"/></w:pPr>";
        $rPr = "<w:rPr><w:rFonts w:ascii=\"{$this->font}\" w:hAnsi=\"{$this->font}\"/><w:sz w:val=\"20\"/><w:color w:val=\"555555\"/></w:rPr>";
        
        $boxXml = "<w:tbl>
            <w:tblPr>
                <w:tblW w:w=\"8500\" w:type=\"dxa\"/>
                <w:jc w:val=\"center\"/>
                <w:tblBorders>
                    <w:top w:val=\"dashed\" w:sz=\"4\" w:space=\"0\" w:color=\"888888\"/>
                    <w:left w:val=\"dashed\" w:sz=\"4\" w:space=\"0\" w:color=\"888888\"/>
                    <w:bottom w:val=\"dashed\" w:sz=\"4\" w:space=\"0\" w:color=\"888888\"/>
                    <w:right w:val=\"dashed\" w:sz=\"4\" w:space=\"0\" w:color=\"888888\"/>
                </w:tblBorders>
                <w:tblCellMar>
                    <w:top w:w=\"180\" w:type=\"dxa\"/>
                    <w:left w:w=\"200\" w:type=\"dxa\"/>
                    <w:bottom w:w=\"180\" w:type=\"dxa\"/>
                    <w:right w:w=\"200\" w:type=\"dxa\"/>
                </w:tblCellMar>
            </w:tblPr>
            <w:tr>
                <w:tc>
                    <w:tcPr><w:shd w:val=\"clear\" w:color=\"auto\" w:fill=\"FAFAFA\"/><w:vAlign w:val=\"center\"/></w:tcPr>
                    <w:p>
                        <w:pPr><w:jc w:val=\"center\"/><w:spacing w:before=\"80\" w:after=\"40\"/></w:pPr>
                        <w:r><w:rPr><w:rFonts w:ascii=\"{$this->font}\" w:hAnsi=\"{$this->font}\"/><w:b/><w:sz w:val=\"22\"/></w:rPr>
                        <w:t xml:space=\"preserve\">[ " . $this->escape($figureLabel) . " ]</w:t></w:r>
                    </w:p>
                    <w:p>
                        <w:pPr><w:jc w:val=\"center\"/><w:spacing w:before=\"0\" w:after=\"80\"/></w:pPr>
                        <w:r><w:rPr><w:rFonts w:ascii=\"{$this->font}\" w:hAnsi=\"{$this->font}\"/><w:i/><w:sz w:val=\"18\"/><w:color w:val=\"666666\"/></w:rPr>
                        <w:t xml:space=\"preserve\">Tampilan tangkapan layar sistem / rancangan diagram terlampir</w:t></w:r>
                    </w:p>
                </w:tc>
            </w:tr>
        </w:tbl>";
        $this->bodyXml .= $boxXml;

        $this->addParagraph($caption, [
            'align' => 'center',
            'bold' => true,
            'italic' => true,
            'size' => 20, // 10pt
            'before' => 60,
            'after' => 160,
            'line' => 240
        ]);
    }

    public function save(string $outputPath): bool {
        $contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
  <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
  <Default Extension="xml" ContentType="application/xml"/>
  <Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>
  <Override PartName="/word/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.styles+xml"/>
  <Override PartName="/word/settings.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.settings+xml"/>
  <Override PartName="/word/footer1.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.footer+xml"/>
</Types>';

        $packageRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>
</Relationships>';

        $docRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rIdStyles" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>
  <Relationship Id="rIdSettings" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/settings" Target="settings.xml"/>
  <Relationship Id="rIdFooter" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/footer" Target="footer1.xml"/>
</Relationships>';

        $stylesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<w:styles xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">
  <w:docDefaults>
    <w:rPrDefault>
      <w:rPr>
        <w:rFonts w:ascii="' . $this->font . '" w:eastAsia="' . $this->font . '" w:hAnsi="' . $this->font . '" w:cs="' . $this->font . '"/>
        <w:sz w:val="24"/>
        <w:szCs w:val="24"/>
        <w:lang w:val="id-ID"/>
      </w:rPr>
    </w:rPrDefault>
  </w:docDefaults>
</w:styles>';

        $settingsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<w:settings xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">
  <w:defaultTabStop w:val="720"/>
  <w:characterSpacingControl w:val="doNotCompress"/>
</w:settings>';

        $footerXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<w:ftr xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">
  <w:p>
    <w:pPr>
      <w:jc w:val="right"/>
      <w:spacing w:before="0" w:after="0"/>
    </w:pPr>
    <w:r>
      <w:rPr>
        <w:rFonts w:ascii="' . $this->font . '" w:hAnsi="' . $this->font . '"/>
        <w:sz w:val="20"/>
      </w:rPr>
      <w:fldSimple w:instr="PAGE"/>
    </w:r>
  </w:p>
</w:ftr>';

        $documentXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"
            xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
  <w:body>' . $this->bodyXml . '
    <w:sectPr>
      <w:pgSz w:w="11906" w:h="16838"/>
      <w:pgMar w:top="1701" w:right="1701" w:bottom="1701" w:left="2268" w:header="708" w:footer="708" w:gutter="0"/>
      <w:footerReference w:type="default" r:id="rIdFooter"/>
    </w:sectPr>
  </w:body>
</w:document>';

        $zip = new ZipArchive();
        if ($zip->open($outputPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
            $zip->addFromString('[Content_Types].xml', $contentTypes);
            $zip->addFromString('_rels/.rels', $packageRels);
            $zip->addFromString('word/_rels/document.xml.rels', $docRels);
            $zip->addFromString('word/styles.xml', $stylesXml);
            $zip->addFromString('word/settings.xml', $settingsXml);
            $zip->addFromString('word/footer1.xml', $footerXml);
            $zip->addFromString('word/document.xml', $documentXml);
            $zip->close();
            return true;
        }
        return false;
    }
}
