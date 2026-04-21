$docxPath = "C:\xampp\htdocs\tour-travels\TravelEase_Ultimate_Report.docx"
$pdfPath = "C:\xampp\htdocs\tour-travels\TravelEase_Ultimate_Report.pdf"

$word = New-Object -ComObject Word.Application
$word.Visible = $false

try {
    $doc = $word.Documents.Open($docxPath)
    $selection = $word.Selection
    
    # Go to beginning of document
    $selection.HomeKey(6) | Out-Null
    
    # Find "CONTENTS"
    $found = $selection.Find.Execute("CONTENTS")
    
    if ($found) {
        # Move cursor to end of "CONTENTS" line and hit Enter
        $selection.EndKey(5) | Out-Null # wdLine
        $selection.TypeParagraph()
        
        # Insert the TOC text
        $tocText = @"

1. PROJECT OVERVIEW ....................................................... 8
1.1 Motivation
1.2 Problem Definition
1.3 Requirement Specifications

2. SYSTEM ARCHITECTURE & ER DIAGRAM ................. 12
2.1 Three-Tier Architecture
2.2 Entity Relationship (ER) Diagram
2.3 Data Flow Diagrams (Context & Level 1)

3. REQUIREMENT SPECIFICATIONS ............................... 18
3.1 Hardware & Software Requirements
3.2 Project Category (PHP & MySQL)
3.3 Advantages of PHP

4. MODULE DESCRIPTIONS & SOURCE CODE ............... 22
4.1 Module: index.php
4.2 Module: login.php & signup.php
4.3 Module: booking.php & my_bookings.php
4.4 Module: includes/db.php
4.5 Module: admin/dashboard.php
4.6 Module: admin/manage_packages.php
4.7 Module: admin/manage_bookings.php
4.8 Module: admin/manage_users.php

5. DETAILED MODULE & ENDPOINT SPECIFICATIONS ... 65
5.1 HTTP Methods & Routing Analysis
5.2 Session Dependencies (User vs. Admin)
5.3 Database Interactivity Logic

6. EXHAUSTIVE SOFTWARE TESTING LOGS ................. 72
6.1 Authentication & Registration Testing (TC-001 to TC-025)
6.2 Booking Engine Validation (TC-026 to TC-050)
6.3 Admin Dashboard Permissions (TC-051 to TC-075)
6.4 Database Integrity & Security (TC-076 to TC-100)

7. COMPREHENSIVE DATA DICTIONARY ........................ 92
7.1 Table: users (Constraints & Indexes)
7.2 Table: packages (Data Types & Storage)
7.3 Table: bookings (Relational Integrity)
7.4 Table: contact_messages

8. SECURITY THREAT MODEL & MITIGATIONS ............ 98
8.1 Injection & Cross-Site Scripting Vectors
8.2 Defense-in-depth Strategies (Prepared Statements)

9. CONCLUSION & FUTURE SCOPE .............................. 102
9.1 Summary of Implementation
9.2 Future Enhancements (Payment Gateways & APIs)

"@

        # Change font to normal
        $selection.Font.Bold = $false
        $selection.Font.Size = 12
        $selection.TypeText($tocText)
        
        Write-Host "TOC inserted successfully."
    } else {
        Write-Host "Could not find CONTENTS heading."
    }

    $doc.Save()
    Write-Host "DOCX saved successfully."
    
    $doc.SaveAs([ref]$pdfPath, [ref]17)
    Write-Host "PDF exported successfully."
    
    $doc.Close()
} catch {
    Write-Error "Failed to append content. Error: $_"
} finally {
    $word.Quit()
    [System.Runtime.Interopservices.Marshal]::ReleaseComObject($word) | Out-Null
}
