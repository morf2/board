<?php
class Template {
    public static function view($templateName, $data = []) {
        $templateDir = __DIR__ . DIRECTORY_SEPARATOR;
        $layoutFile = $templateDir . 'layout.php';
        $contentFile = $templateDir . $templateName . '.php';

        if (!file_exists($contentFile)) {
            die("Шаблон не найден: " . htmlspecialchars($contentFile));
        }

        // Извлекаем данные (например, $arr) в локальные переменные
        extract($data, EXTR_SKIP);

        // Загружаем шаблон (теперь $arr доступен!)
        $templateVars = [];
        include $contentFile;

        // Передаём в layout
        foreach (['title', 'nav', 'header', 'content'] as $var) {
            if (!isset($$var)) {
                $$var = '';
            }
        }

        include $layoutFile;
    }
}