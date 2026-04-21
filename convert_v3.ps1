$htmlPath = "C:\xampp\htdocs\tour-travels\TravelEase_Final_Report_V3.html"
$pdfPath = "C:\xampp\htdocs\tour-travels\TravelEase_Final_Report_V3.pdf"
$docxPath = "C:\xampp\htdocs\tour-travels\TravelEase_Final_Report_V3.docx"

try {
    $word = New-Object -ComObject Word.Application
    $word.Visible = $false
    $doc = $word.Documents.Open($htmlPath)
    
    # Save as PDF (Format 17)
    $doc.SaveAs([ref]$pdfPath, [ref]17)
    Write-Host "Created PDF successfully."
    
    # Save as DOCX (Format 16)
    $doc.SaveAs([ref]$docxPath, [ref]16)
    Write-Host "Created DOCX successfully."
    
    $doc.Close()
    $word.Quit()
    [System.Runtime.Interopservices.Marshal]::ReleaseComObject($word) | Out-Null
} catch {
    Write-Error "Failed to convert using Word COM object. Error: $_"
}
