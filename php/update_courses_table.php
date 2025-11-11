<?php
/**
 * Скрипт для обновления таблицы courses
 * Добавляет новые поля для управления типом курса, скидками и датами
 */

require_once 'db.php';

try {
    // Добавляем новые поля если их нет
    $alterQueries = [
        "ALTER TABLE courses ADD COLUMN IF NOT EXISTS type VARCHAR(50) DEFAULT 'pp' COMMENT 'Тип курса: pp - проф.переподготовка, pk - повышение квалификации'",
        "ALTER TABLE courses ADD COLUMN IF NOT EXISTS discount INT DEFAULT 0 COMMENT 'Процент скидки'",
        "ALTER TABLE courses ADD COLUMN IF NOT EXISTS old_price DECIMAL(10, 2) DEFAULT 0 COMMENT 'Старая цена до скидки'",
        "ALTER TABLE courses ADD COLUMN IF NOT EXISTS start_date DATE NULL COMMENT 'Дата начала обучения'",
        "ALTER TABLE courses ADD COLUMN IF NOT EXISTS certificate_type VARCHAR(255) DEFAULT 'Удостоверение о повышении квалификации' COMMENT 'Тип выдаваемого документа'",
        "ALTER TABLE courses ADD COLUMN IF NOT EXISTS is_featured TINYINT(1) DEFAULT 0 COMMENT 'Курс дня'",
    ];

    foreach ($alterQueries as $query) {
        try {
            $pdo->exec($query);
            echo "✓ Выполнено: " . substr($query, 0, 50) . "...\n";
        } catch (PDOException $e) {
            // Игнорируем ошибки если поле уже существует
            if (strpos($e->getMessage(), 'Duplicate column') === false) {
                echo "⚠ Ошибка: " . $e->getMessage() . "\n";
            }
        }
    }
    
    echo "\n✅ Таблица courses успешно обновлена!\n";
    echo "\nДобавленные поля:\n";
    echo "- type: Тип курса (pp/pk)\n";
    echo "- discount: Процент скидки\n";
    echo "- old_price: Старая цена\n";
    echo "- start_date: Дата начала обучения\n";
    echo "- certificate_type: Тип документа\n";
    echo "- is_featured: Курс дня\n";
    
} catch (PDOException $e) {
    echo "❌ Ошибка подключения: " . $e->getMessage() . "\n";
}
