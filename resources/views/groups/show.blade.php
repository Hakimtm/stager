<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<div class="container">
        <h2>تفاصيل المجموعة</h2>

        <div class="form-group">
            <label for="name_child">اسم الطفل:</label>
            <p>{{ $group->name_child }}</p>
        </div>

        <div class="form-group">
            <label for="surname_child">اسم العائلة:</label>
            <p>{{ $group->surname_child }}</p>
        </div>

        <div class="form-group">
            <label for="group">المجموعة:</label>
            <p>{{ $group->group }}</p>
        </div>

        <div class="form-group">
            <label for="Educational_level">مستوى التعليم:</label>
            <p>{{ $group->Educational_level }}</p>
        </div>

        <div class="form-group">
            <label for="email_child">البريد الإلكتروني للطفل:</label>
            <p>{{ $group->email_child }}</p>
        </div>

        <a href="{{ route('groups.index') }}" class="btn btn-secondary">العودة إلى القائمة</a>
    </div>

</body>
</html>