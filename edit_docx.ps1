$originalPath = "C:\xampp\htdocs\tour-travels\Template_for_content_preparation_(Project_Report)-444-SSSAPTM.docx"
$newPath = "C:\xampp\htdocs\tour-travels\TravelEase_Final_Edited.docx"
$pdfPath = "C:\xampp\htdocs\tour-travels\TravelEase_Final_Edited.pdf"

# Copy the file
Copy-Item -Path $originalPath -Destination $newPath -Force

$word = New-Object -ComObject Word.Application
$word.Visible = $false

try {
    $doc = $word.Documents.Open($newPath)
    
    $replacements = @{
        "<Write your Project Title>" = "TravelEase Tour & Travel System"
        "<your project title>" = "TravelEase Tour & Travel System"
        "<your project title" = "TravelEase Tour & Travel System"
        "<your name>" = "Senior Software Engineer"
        "<your reg. no>" = "2023001"
        "<your reg no.>" = "2023001"
        "<your registration no.>" = "2023001"
        "<your registration number>" = "2023001"
        "SCHOOL MANAGEMENT SYSTEM" = "TravelEase Management System"
        "School Automation System" = "TravelEase Booking System"
        "JAVAHAR NAVODAYA VIDYALAYA" = "TravelEase Agency"
        "JAVA" = "PHP"
        "James Gosling" = "Rasmus Lerdorf"
        "Sun Microsystems" = "The PHP Group"
        "1995" = "1994"
        "class file" = "Zend Engine"
        "JVM" = "Web Server"
    }

    foreach ($key in $replacements.Keys) {
        $findText = $key
        $replaceText = $replacements[$key]
        
        $matchCase = $false
        $matchWholeWord = $false
        $matchWildcards = $false
        $matchSoundsLike = $false
        $matchAllWordForms = $false
        $forward = $true
        $wrap = 1 # wdFindContinue
        $format = $false
        $replace = 2 # wdReplaceAll
        
        # Search in main document body
        $word.Selection.Find.Execute($findText, $matchCase, $matchWholeWord, $matchWildcards, $matchSoundsLike, $matchAllWordForms, $forward, $wrap, $format, $replaceText, $replace) | Out-Null
        
        # Search in all stories (headers, footers, etc.)
        foreach ($story in $doc.StoryRanges) {
            $story.Find.Execute($findText, $matchCase, $matchWholeWord, $matchWildcards, $matchSoundsLike, $matchAllWordForms, $forward, $wrap, $format, $replaceText, $replace) | Out-Null
            
            $nextStory = $story.NextStoryRange
            while ($null -ne $nextStory) {
                $nextStory.Find.Execute($findText, $matchCase, $matchWholeWord, $matchWildcards, $matchSoundsLike, $matchAllWordForms, $forward, $wrap, $format, $replaceText, $replace) | Out-Null
                $nextStory = $nextStory.NextStoryRange
            }
        }
    }

    $doc.Save()
    Write-Host "Replacements completed and DOCX saved."
    
    $doc.SaveAs([ref]$pdfPath, [ref]17)
    Write-Host "PDF created successfully."
    
    $doc.Close()
} catch {
    Write-Error "An error occurred: $_"
} finally {
    $word.Quit()
    [System.Runtime.Interopservices.Marshal]::ReleaseComObject($word) | Out-Null
}
