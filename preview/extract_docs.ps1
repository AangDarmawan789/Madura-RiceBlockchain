Add-Type -AssemblyName "System.IO.Compression.FileSystem"

function Extract-DocxText($path) {
    $zip = [System.IO.Compression.ZipFile]::OpenRead($path)
    $entry = $zip.Entries | Where-Object { $_.FullName -eq "word/document.xml" }
    $stream = $entry.Open()
    $reader = New-Object System.IO.StreamReader($stream)
    $xml = [xml]$reader.ReadToEnd()
    $reader.Close()
    $stream.Close()
    $zip.Dispose()
    
    $ns = New-Object System.Xml.XmlNamespaceManager($xml.NameTable)
    $ns.AddNamespace("w", "http://schemas.openxmlformats.org/wordprocessingml/2006/main")
    
    $paragraphs = $xml.SelectNodes("//w:p", $ns)
    $text = ""
    foreach ($p in $paragraphs) {
        $runs = $p.SelectNodes(".//w:t", $ns)
        $line = ""
        foreach ($r in $runs) {
            $line += $r.InnerText
        }
        if ($line.Trim() -ne "") {
            $text += $line + "`n"
        }
    }
    return $text
}

Write-Host "===== DOKUMEN ATURAN BISNIS ====="
$text1 = Extract-DocxText "d:\AntiGravity-2026\Madura-RiceBlockchain\DOKUMEN ATURAN BISNIS.docx"
Write-Host $text1

Write-Host "`n`n===== DOKUMEN PERANCANGAN SISTEM ====="
$text2 = Extract-DocxText "d:\AntiGravity-2026\Madura-RiceBlockchain\DOKUMEN PERANCANGAN SISTEM.docx"
Write-Host $text2
