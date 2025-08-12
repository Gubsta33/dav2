<?php
// Script para renomear arquivos na pasta public/img removendo extensões duplicadas

$dir = __DIR__ . '/../../public/img';
$files = array_diff(scandir($dir), array('.', '..'));

foreach ($files as $file) {
    $fullPath = $dir . '/' . $file;
    // Verifica se é arquivo
    if (is_file($fullPath)) {
        // Remove extensão duplicada, ex: big_burger_new.jpg.jpg -> big_burger_new.jpg
        $parts = explode('.', $file);
        if (count($parts) > 2) {
            $newName = $parts[0] . '.' . $parts[1];
            $newPath = $dir . '/' . $newName;
            if (!file_exists($newPath)) {
                rename($fullPath, $newPath);
                echo "Renomeado: $file -> $newName<br>";
            } else {
                echo "Arquivo já existe: $newName<br>";
            }
        }
    }
}
?>
