@component('mail::message')

<div class="mail">
<p class="f18"> Доброго дня  </p>

<p> Поступило сообщение с главной страницы на сайте {{config('app.name')}} </p>

    <p> Email: {{ $data['email'] }} </p>
    <p> Имя:  {{ $data['name'] }} </p>
    <p> Телефон: {{ $data['phone'] }} </p>
    <p> Текст сообщения: {{ $data['text'] }} </p>
    <p> Согласие не обработку пресональных данных  {{ $data['accept'] }} </p>


<hr>
<p> Это письмо сформировано автоматически - не нужно отвечать на него.</p>

</div>

@endcomponent


