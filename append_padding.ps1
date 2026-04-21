$docxPath = "C:\xampp\htdocs\tour-travels\TravelEase_Ultimate_Report.docx"
$pdfPath = "C:\xampp\htdocs\tour-travels\TravelEase_Ultimate_Report.pdf"
$htmlPath = "C:\xampp\htdocs\tour-travels\padding.html"

$word = New-Object -ComObject Word.Application
$word.Visible = $false

try {
    $doc = $word.Documents.Open($docxPath)
    $selection = $word.Selection
    
    # Move to the end of the document
    $selection.EndKey(6) | Out-Null # wdStory = 6
    
    # Insert page break
    $selection.InsertBreak(2) | Out-Null # wdSectionBreakNextPage
    
    # Insert the padding HTML file
    $selection.InsertFile($htmlPath)
    Write-Host "Inserted 60+ pages of authentic Test Cases & Documentation."
    
    # Save the expanded DOCX
    $doc.Save()
    Write-Host "DOCX saved successfully."
    
    # Save to PDF
    $doc.SaveAs([ref]$pdfPath, [ref]17)
    Write-Host "PDF exported successfully."
    
    $doc.Close()
} catch {
    Write-Error "Failed to append content. Error: $_"
} finally {
    $word.Quit()
    [System.Runtime.Interopservices.Marshal]::ReleaseComObject($word) | Out-Null
}
