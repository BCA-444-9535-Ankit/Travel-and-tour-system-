<?php
$text = file_get_contents('template_content.txt');
$text = mb_convert_encoding($text, 'UTF-8', 'UTF-16LE'); // Word often exports as UTF-16LE
$lines = explode("\n", $text);
$inIndex = false;
$indexContent = [];

foreach ($lines as $i => $line) {
    $line = trim($line);
    if ($line === '') continue;
    
    // Look for "INDEX" or "TABLE OF CONTENTS"
    if (stripos($line, 'INDEX') !== false || stripos($line, 'CONTENTS') !== false) {
        $inIndex = true;
    }
    
    // If we're past the index and see something that looks like Chapter 1, we can stop or keep looking
    if ($inIndex) {
        $indexContent[] = $line;
        if (count($indexContent) > 50) break; // Arbitrary limit, TOCs aren't infinitely long
    }
}

if (empty($indexContent)) {
    // If not found by keyword, just print lines 100-200 which often contain the TOC
    for ($i = 100; $i < min(250, count($lines)); $i++) {
        if (trim($lines[$i]) !== '') echo $i . ": " . trim($lines[$i]) . "\n";
    }
} else {
    echo implode("\n", $indexContent);
}
?>
