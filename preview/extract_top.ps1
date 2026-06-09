Add-Type -AssemblyName "System.IO.Compression.FileSystem"

$zip = [System.IO.Compression.ZipFile]::OpenRead("d:\AntiGravity-2026\Madura-RiceBlockchain\DOKUMEN PERANCANGAN SISTEM.docx")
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
$count = 0
foreach ($p in $paragraphs) {
    $runs = $p.SelectNodes(".//w:t", $ns)
    $line = ""
    foreach ($r in $runs) {
        $line += $r.InnerText
    }
    if ($line.Trim() -ne "") {
        Write-Host $line
        $count++
        if ($count -ge 60) { break }
    }
}
