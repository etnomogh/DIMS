<?php
$xml_file = "faq.xml";

if (file_exists($xml_file)) {
    $xml = simplexml_load_file($xml_file);
    echo "<h2>" . htmlspecialchars($xml->title) . "</h2>";
    echo "<ul>";
    foreach ($xml->item as $faq_item) {
        echo "<li>";
        echo "<strong>Q: " . htmlspecialchars($faq_item->question) . "</strong><br>";
        echo "A: " . htmlspecialchars($faq_item->answer);
        echo "</li><br>";
    }
    echo "</ul>";
} else {
    echo "FAQ file not found.";
}
?>