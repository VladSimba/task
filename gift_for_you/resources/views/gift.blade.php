
<!DOCTYPE html>
<html>
<head>
    <title>Подарок для вас!</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<h2>Подарок для вас!</h2>
<button id="gift-button">Получить подарок</button>

<div id="gift-result" style="margin-top: 20px;"></div>

<form id="gift-form" style="display:none; margin-top:10px;">
    <input type="email" name="email" placeholder="Введите ваш email" required>
    <button type="submit">Получить на email</button>
</form>

<script>
$.ajaxSetup({
    headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}
});

$('#gift-button').click(function(){
    $.post('/get-gift', {}, function(data){
        $('#gift-result').html('<p>Товар: ' + data.name + '<br>Цена: ' + data.price + '</p><img src="'+data.image+'" width="150">');
        $('#gift-form').show().data('product', data);
    });
});

$('#gift-form').submit(function(e){
    e.preventDefault();
    $.post('/send-email', $(this).serialize(), function(res){
        if(res.success){
            alert('Письмо отправлено!');
            $('#gift-form').hide();
        }
    });
});
</script>
</body>
</html>
