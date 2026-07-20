<?php
header('Content-Type: application/json; charset=utf-8');

// اسم ملف تخزين البيانات على الخادم
$dataFile = 'database.json';

$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($action === 'get') {
    if (file_exists($dataFile)) {
        echo file_get_contents($dataFile);
    } else {
        // هيكل افتراضي أولي في حال عدم وجود الملف
        $initialData = [
            "tenants" => [],
            "settings" => [
                "marketName" => "سوق عبد المجيد محمود",
                "totalUnits" => 0
            ]
        ];
        echo json_encode($initialData, JSON_UNESCAPED_UNICODE);
    }
    exit;
}

if ($action === 'save') {
    $inputJSON = file_get_contents('php://input');
    $input = json_decode($inputJSON, true);
    
    if ($input !== null) {
        // حفظ البيانات بداخل ملف الـ JSON على السيرفر
        file_put_contents($dataFile, json_encode($input, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
        echo json_encode(["status" => "success", "message" => "تم الحفظ بنجاح"]);
    } else {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "بيانات غير صالحة"]);
    }
    exit;
}

http_response_code(404);
echo json_encode(["status" => "error", "message" => "مسار غير صالح"]);
?>