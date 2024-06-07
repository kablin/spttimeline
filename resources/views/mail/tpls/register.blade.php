@component('mail::message')

<div class="mail">
<p class="f18"> Добро пожаловать  </p>

<p> Вы только что оформили регистрацию на сайте {{config('app.name')}} </p>


<p> Для подтверждения своей почты нажмите на ссылку ниже  </p>



<div style="text-align:center; margin-top:30px; margin-bottom:30px;">
<a  href="{{$verify}}" class="btn btn-form subscribebutton">ПОДТВЕРДИТЬ ПОЧТУ</a>
</div>

<hr>
<p> Это письмо сформировано автоматически - не нужно отвечать на него.</p>
<p> Если у вас не получается нажать на ссылку вставьте ссылку в свой браузер: <span class="break-all"><a href={{$verify}}>{{$verify}}</a></span></p>
</div>

@endcomponent
