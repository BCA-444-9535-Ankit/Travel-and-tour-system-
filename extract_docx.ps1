$docxPath = "C:\xampp\htdocs\tour-travels\Template_for_content_preparation_(Project_Report)-444-SSSAPTM.docx"
$txtPath = "C:\xampp\htdocs\tour-travels\template_content.txt"

try {
    $word = New-Object -ComObject Word.Application
    $word.Visible = $false
    $doc = $word.Documents.Open($docxPath)
    $doc.SaveAs([ref]$txtPath, [ref]2) # 2 = wdFormatText
    $doc.Close()
    $word.Quit()
    [System.Runtime.Interopservices.Marshal]::ReleaseComObject($word) | Out-Null
    Write-Host "Extraction successful"
} catch {
    Write-Error "Failed to extract. Error: $_"
}
