@component('mail::message')


<div class="mail">

<p class="f18"> Запрос сброса пароля  </p>
<p> Вы получили это письмо потому мы получили запрос на сброс пароля для вашего аккаунта</p>
<p> Для сброса пароля нажмите на ссылку ниже  </p>
<p> Время действия ссылки {{$count}} минут.  </p>

<div style="text-align:center; margin-top:30px; margin-bottom:30px;">
<a  href="{{$verify}}" class="btn btn-form subscribebutton">СБРОСИТЬ ПАРОЛЬ</a>
</div>

<hr>
<p> Это письмо сформировано автоматически - не нужно отвечать на него.</p>
<p> Если у вас не получается нажать на ссылку вставьте ссылку в свой браузер: <span class="break-all"><a href={{$verify}}>{{$verify}}</a></span></p>
</div>

@endcomponent
