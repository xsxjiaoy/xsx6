<?php
header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 获取表单数据
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $studentGrade = trim($_POST['student-grade']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);
    
    // 简单验证
    $errors = [];
    
    if (empty($name)) {
        $errors[] = "请填写家长姓名";
    }
    
    if (empty($phone)) {
        $errors[] = "请填写联系电话";
    } elseif (!preg_match("/^1[3456789]\d{9}$/", $phone)) {
        $errors[] = "请填写正确的手机号码";
    }
    
    if (empty($studentGrade)) {
        $errors[] = "请选择学生年级";
    }
    
    if (empty($subject)) {
        $errors[] = "请选择辅导科目";
    }
    
    // 如果有错误，返回错误信息
    if (!empty($errors)) {
        echo json_encode([
            'status' => 'error',
            'message' => implode("<br>", $errors)
        ]);
        exit;
    }
    
    // 准备邮件内容
    $to = "contact@newidealedu.com"; // 替换为你的邮箱地址
    $subject_email = "新思想教育 - 家长咨询";
    
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: <contact@newidealedu.com>" . "\r\n"; // 替换为你的邮箱地址
    
    $gradeMap = [
        'primary-1' => '小学一年级',
        'primary-2' => '小学二年级',
        'primary-3' => '小学三年级',
        'primary-4' => '小学四年级',
        'primary-5' => '小学五年级',
        'primary-6' => '小学六年级',
        'middle-1' => '初中一年级',
        'middle-2' => '初中二年级',
        'middle-3' => '初中三年级',
        'high-1' => '高中一年级',
        'high-2' => '高中二年级',
        'high-3' => '高中三年级'
    ];
    
    $subjectMap = [
        'math' => '数学',
        'chinese' => '语文',
        'english' => '英语',
        'physics' => '物理',
        'chemistry' => '化学',
        'biology' => '生物',
        'history' => '历史',
        'geography' => '地理',
        'politics' => '政治'
    ];
    
    $gradeText = isset($gradeMap[$studentGrade]) ? $gradeMap[$studentGrade] : $studentGrade;
    $subjectText = isset($subjectMap[$subject]) ? $subjectMap[$subject] : $subject;
    
    $emailContent = "
    <html>
    <head>
    <title>新思想教育 - 家长咨询</title>
    </head>
    <body>
    <h2>新思想教育 - 家长咨询</h2>
    <table border='1' cellpadding='10' style='border-collapse: collapse; width: 100%;'>
        <tr>
            <th style='background-color: #f2f2f2; text-align: left;'>家长姓名</th>
            <td>$name</td>
        </tr>
        <tr>
            <th style='background-color: #f2f2f2; text-align: left;'>联系电话</th>
            <td>$phone</td>
        </tr>
        <tr>
            <th style='background-color: #f2f2f2; text-align: left;'>学生年级</th>
            <td>$gradeText</td>
        </tr>
        <tr>
            <th style='background-color: #f2f2f2; text-align: left;'>辅导科目</th>
            <td>$subjectText</td>
        </tr>
        <tr>
            <th style='background-color: #f2f2f2; text-align: left;'>留言内容</th>
            <td>$message</td>
        </tr>
    </table>
    </body>
    </html>
    ";
    
    // 发送邮件
    $mailSent = mail($to, $subject_email, $emailContent, $headers);
    
    // 同时保存到CSV文件
    $csvFile = 'contact_submissions.csv';
    $fileHandle = fopen($csvFile, 'a');
    
    if ($fileHandle) {
        // 如果文件是新创建的，添加表头
        if (filesize($csvFile) == 0) {
            fputcsv($fileHandle, ['提交时间', '家长姓名', '联系电话', '学生年级', '辅导科目', '留言内容']);
        }
        
        // 添加表单数据
        fputcsv($fileHandle, [
            date('Y-m-d H:i:s'),
            $name,
            $phone,
            $gradeText,
            $subjectText,
            $message
        ]);
        
        fclose($fileHandle);
    }
    
    // 返回结果
    $response = [
        'status' => $mailSent ? 'success' : 'error',
        'message' => $mailSent 
            ? '感谢您的咨询！我们的教育顾问将在24小时内与您联系。'
            : '提交失败，请稍后再试或直接拨打我们的咨询电话：400-123-4567',
        'data' => [
            'name' => $name,
            'phone' => $phone,
            'grade' => $gradeText,
            'subject' => $subjectText,
            'timestamp' => date('Y-m-d H:i:s')
        ]
    ];
    
    echo json_encode($response);
    
    exit;
}
?>
