<?php

$htmlContent = file_get_contents('index.html');

// Создание DOMDocument для парсинга HTML
$dom = new DOMDocument();
@$dom->loadHTML($htmlContent); // подавляем ошибки

// Получение всех мета-тегов
$metaTags = $dom->getElementsByTagName('meta');
//var_dump($metaTags) ;

// количества найденных мета-тегов
echo "Найдено мета-тегов: " . $metaTags->length . "<br><br>";

// Итерация по мета-тегам и удаляем те которые нам нужны (title description, keywords)
$tagsToRemove = [];
foreach ($metaTags as $tag) {
    $name = $tag->getAttribute('name');
    echo "Найден мета-тег с name: " . $name . "<br>";
    if ($name === 'description' || $name === 'keywords') {
        $tagsToRemove[] = $tag;
    }
}

// Удаление
foreach ($tagsToRemove as $tag) {
    echo "<br>Удаляем мета-тег с name: " . $tag->getAttribute('name') ;
    $tag->parentNode->removeChild($tag);
}

// Получение тега title и удаление
$titleTag = $dom->getElementsByTagName('title')->item(0);
if ($titleTag) {
    echo "<br><br>Найден тег title<br>";
    $titleTag->parentNode->removeChild($titleTag);
}

// итог
$cleanHtmlContent = $dom->saveHTML();

echo "<br>Итоговый HTML:<br>";
//echo htmlspecialchars($cleanHtmlContent);
echo $cleanHtmlContent;